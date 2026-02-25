<?php
if (!defined('ABSPATH')) exit;

class ClickPro_Dashboard {
    public static function render_dashboard() {

        global $wpdb;
    
        $customers_table = $wpdb->prefix . 'clickpro_customers';
        $events_table    = $wpdb->prefix . 'clickpro_events';
    
        // Clientes
        $customers_active   = $wpdb->get_var("SELECT COUNT(*) FROM $customers_table WHERE is_active = 1");
        $customers_inactive = $wpdb->get_var("SELECT COUNT(*) FROM $customers_table WHERE is_active = 0");
    
        // Eventos por status
        $event_status_counts = $wpdb->get_results("
            SELECT status, COUNT(*) as total
            FROM $events_table
            GROUP BY status
        ", OBJECT_K);
    
        // Datas para calendário
        $events_calendar = $wpdb->get_results("
            SELECT e.id, e.event_date, e.title, c.name as customer_name
            FROM $events_table e
            LEFT JOIN $customers_table c ON c.id = e.customer_id
            WHERE e.status IN ('em_andamento', 'remarcado')
        ");

        $next_event = $wpdb->get_row("
            SELECT e.*, c.name as customer_name
            FROM {$wpdb->prefix}clickpro_events e
            LEFT JOIN {$wpdb->prefix}clickpro_customers c ON c.id = e.customer_id
            WHERE e.event_date >= NOW()
            ORDER BY e.event_date ASC
            LIMIT 1
        ");
    
        include plugin_dir_path(__FILE__) . '../templates/dashboard.php';
    }
}