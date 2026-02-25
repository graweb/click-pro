<?php
if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'class-clickpro-dashboard.php';
require_once plugin_dir_path(__FILE__) . 'class-clickpro-customers.php';
require_once plugin_dir_path(__FILE__) . 'class-clickpro-events.php';
require_once plugin_dir_path(__FILE__) . 'class-clickpro-settings.php';

class ClickPro {

    public function run() {

        add_action('admin_menu', array($this, 'add_admin_menus'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));

        // AJAX Customer
        add_action('wp_ajax_clickpro_get_customer', ['ClickPro_Customers', 'ajax_get_customer']);
        add_action('wp_ajax_clickpro_save_customer', ['ClickPro_Customers', 'ajax_save_customer']);

        // AJAX Event
        add_action('wp_ajax_clickpro_get_event', ['ClickPro_Events', 'ajax_get_event']);
        add_action('wp_ajax_clickpro_save_event', ['ClickPro_Events', 'ajax_save_event']);

        // Cria a página do ciente conforme o template do plugin
        add_action('init', [$this, 'add_rewrite_rules']);
        add_filter('query_vars', [$this, 'add_query_vars']);
        add_action('template_redirect', [$this, 'load_customer_template']);

        // Upload de arquivos
        add_action('wp_ajax_clickpro_save_event_files', ['ClickPro_Events', 'ajax_save_event_files']);
    }

    public function add_admin_menus() {

        add_menu_page(
            'Click Pro Dashboard',
            'Click Pro',
            'manage_options',
            'click-pro-dashboard',
            array('ClickPro_Dashboard', 'render_dashboard'),
            'dashicons-camera',
            2
        );

        ClickPro_Customers::add_admin_menu();
        ClickPro_Events::add_admin_menu();
        ClickPro_Settings::add_admin_menu();
    }

    public function enqueue_admin_assets($hook) {

        if (strpos($hook, 'click-pro') === false) {
            return;
        }

        add_thickbox();
        wp_enqueue_media();
    }

    // Cria a url para o cliente de acordo com o slug do cliente
    public function add_rewrite_rules() {

        add_rewrite_rule(
            '^([^/]+)/?$',
            'index.php?clickpro_customer_slug=$matches[1]',
            'top'
        );
    }

    public function add_query_vars($vars) {
        $vars[] = 'clickpro_customer_slug';
        return $vars;
    }

    // Carrega o template do cliente
    public function load_customer_template() {

        $slug = get_query_var('clickpro_customer_slug');
    
        if (!$slug) {
            return;
        }
    
        global $wpdb;
    
        $customers_table = $wpdb->prefix . 'clickpro_customers';
        $events_table    = $wpdb->prefix . 'clickpro_events';
    
        $customer = $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM $customers_table 
                 WHERE slug = %s AND is_active = 1",
                $slug
            )
        );
    
        if (!$customer) {
            return;
        }
    
        // Status permitidos na URL
        $allowed_status = ['em_andamento', 'remarcado', 'concluido'];
        $placeholders = implode(',', array_fill(0, count($allowed_status), '%s'));
    
        // Busca o evento mais próximo permitido
        $query = $wpdb->prepare(
            "SELECT * FROM $events_table
             WHERE customer_id = %d
             AND status IN ($placeholders)
             ORDER BY event_date ASC
             LIMIT 1",
            array_merge([$customer->id], $allowed_status)
        );
    
        $event = $wpdb->get_row($query);
    
        if (!$event) {
            wp_die(
                '<h1>Página indisponível</h1><p>Este cliente não possui eventos ativos no momento.</p>',
                'Evento indisponível',
                ['response' => 403]
            );
        }
    
        // Disponibiliza variáveis
        set_query_var('clickpro_customer', $customer);
        set_query_var('clickpro_event', $event);
    
        // REGRA NOVA
        if ($event->status === 'concluido') {
    
            include plugin_dir_path(__FILE__) . '../templates/public-customer-event-completed.php';
            exit;
    
        } else {
    
            include plugin_dir_path(__FILE__) . '../templates/public-customer.php';
            exit;
        }
    }

    // UPLOAD DE ARQUIVOS
    public static function ajax_save_event_files(){

        global $wpdb;
    
        check_ajax_referer('clickpro_nonce', 'nonce');
    
        $event_id = intval($_POST['event_id']);
        $attachment_ids = $_POST['attachment_ids'];
    
        if(empty($attachment_ids)){
            wp_send_json_error('Sem anexos');
        }
    
        foreach($attachment_ids as $attachment_id){

            $inserted = $wpdb->insert(
                $wpdb->prefix . 'clickpro_event_files',
                [
                    'event_id'      => $event_id,
                    'attachment_id' => intval($attachment_id),
                    'created_at'    => current_time('mysql')
                ],
                [
                    '%d',
                    '%d',
                    '%s'
                ]
            );
    
            if(!$inserted){
                wp_send_json_error($wpdb->last_error);
            }
        }
    
        wp_send_json_success('Salvo com sucesso');
    }
}