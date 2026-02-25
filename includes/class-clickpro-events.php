<?php
if (!defined('ABSPATH')) exit;

class ClickPro_Events {

    public static function add_admin_menu() {
        add_submenu_page(
            'click-pro-dashboard',
            'Eventos',
            'Eventos',
            'manage_options',
            'click-pro-events',
            array(__CLASS__, 'render_events')
        );
    }

    public static function get_event_types() {

        return [
            'casamento'    => 'Casamento',
            '15_anos'      => '15 anos',
            'formatura'    => 'Formatura',
            'aniversario'  => 'Aniversário',
            'empresarial'  => 'Empresarial',
            'ensaio'       => 'Ensaio',
        ];
    }

    public static function get_statuses() {
        return [
            'em_andamento' => 'Em andamento',
            'cancelado'    => 'Cancelado',
            'remarcado'    => 'Remarcado',
            'concluido'    => 'Concluído',
            'expirado'     => 'Expirado',
        ];
    }

    public static function render_events() {

        require_once plugin_dir_path(__DIR__) . 'admin/class-clickpro-base-table.php';
        require_once plugin_dir_path(__DIR__) . 'admin/class-clickpro-events-table.php';
    
        $table = new ClickPro_Events_Table();
    
        $table->process_bulk_action();
        $table->prepare_items();
    
        include plugin_dir_path(__DIR__) . 'templates/events.php';
    }

    // --------------------------
    // AJAX: BUSCAR EVENTO
    // --------------------------
    public static function ajax_get_event() {
        global $wpdb;

        check_ajax_referer('clickpro_nonce', 'nonce');

        $id = intval($_POST['id']);
        $table = $wpdb->prefix . 'clickpro_events';

        $event = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id)
        );

        if (!$event) {
            wp_send_json_error('Evento não encontrado');
        }

        wp_send_json_success($event);
    }

    // --------------------------
    // AJAX: SALVAR EVENTO
    // --------------------------
    public static function ajax_save_event() {
        global $wpdb;
    
        check_ajax_referer('clickpro_nonce', 'nonce');
    
        $table = $wpdb->prefix . 'clickpro_events';
    
        $id          = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $title       = sanitize_text_field($_POST['title']);
        $event_date  = sanitize_text_field($_POST['event_date']);
        $customer_id = intval($_POST['customer_id']);
        $status      = sanitize_text_field($_POST['status']);
    
        $allowed_status = array_keys(self::get_statuses());
    
        if (!in_array($status, $allowed_status)) {
            $status = 'em_andamento';
        }
    
        $data = [
            'title'       => $title,
            'event_date'  => $event_date,
            'customer_id' => $customer_id,
            'status'      => $status,
        ];
    
        if ($id) {
            $wpdb->update($table, $data, ['id' => $id]);
        } else {
            $wpdb->insert($table, $data);
            $id = $wpdb->insert_id;
        }
    
        $event = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id)
        );
    
        wp_send_json_success($event);
    }
}