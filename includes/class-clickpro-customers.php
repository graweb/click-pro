<?php
if (!defined('ABSPATH')) exit;

class ClickPro_Customers {

    public static function add_admin_menu() {
        add_submenu_page(
            'click-pro-dashboard',
            'Clientes',
            'Clientes',
            'manage_options',
            'click-pro-customers',
            array(__CLASS__, 'render_customers')
        );
    }

    public static function render_customers() {

        require_once plugin_dir_path(__DIR__) . 'admin/class-clickpro-base-table.php';
        require_once plugin_dir_path(__DIR__) . 'admin/class-clickpro-customers-table.php';

        $table = new ClickPro_Customers_Table();

        $table->process_bulk_action();
        $table->prepare_items();

        include plugin_dir_path(__DIR__) . 'templates/customers.php';
    }

    // --------------------------
    // AJAX: BUSCAR CLIENTE
    // --------------------------
    public static function ajax_get_customer() {
        global $wpdb;
    
        check_ajax_referer('clickpro_nonce', 'nonce');
    
        $id = intval($_POST['id']);
        $table = $wpdb->prefix . 'clickpro_customers';
    
        $customer = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id)
        );
    
        if (!$customer) {
            wp_send_json_error('Cliente não encontrado');
        }
    
        wp_send_json_success($customer);
    }

    // --------------------------
    // AJAX: SALVAR CLIENTE
    // --------------------------
    public static function ajax_save_customer() {
        global $wpdb;
    
        check_ajax_referer('clickpro_nonce', 'nonce');
    
        $table = $wpdb->prefix . 'clickpro_customers';
    
        $id        = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $name      = sanitize_text_field($_POST['name']);
        $email     = sanitize_email($_POST['email']);
        $cellphone = sanitize_text_field($_POST['cellphone']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
    
        // GERAR SLUG AUTOMATICAMENTE
        $slug = sanitize_title($name);
    
        // GARANTIR QUE SEJA ÚNICO
        $original_slug = $slug;
        $counter = 1;
    
        while (true) {
            $existing = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT id FROM $table WHERE slug = %s AND id != %d",
                    $slug,
                    $id
                )
            );
    
            if (!$existing) {
                break;
            }
    
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
    
        $data = [
            'name'      => $name,
            'email'     => $email,
            'cellphone' => $cellphone,
            'is_active' => $is_active,
            'slug'      => $slug,
        ];
    
        if ($id) {
            $wpdb->update($table, $data, ['id' => $id]);
        } else {
            $wpdb->insert($table, $data);
            $id = $wpdb->insert_id;
        }
    
        $customer = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table WHERE id = %d", $id)
        );
    
        wp_send_json_success($customer);
    }
}