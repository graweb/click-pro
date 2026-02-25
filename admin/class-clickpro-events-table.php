<?php
if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'class-clickpro-base-table.php';

class ClickPro_Events_Table extends ClickPro_Base_Table {

    public function __construct() {
        global $wpdb;

        $this->table = $wpdb->prefix . 'clickpro_events';

        parent::__construct([
            'singular' => 'event',
            'plural'   => 'events',
            'ajax'     => false
        ]);
    }

    protected function get_from_clause() {
        global $wpdb;
    
        $customers = $wpdb->prefix . 'clickpro_customers';
    
        return "
            FROM {$this->table} e
            LEFT JOIN {$customers} c ON e.customer_id = c.id
        ";
    }

    protected function get_select_fields() {
        return "
            e.*,
            c.name AS customer_name
        ";
    }

    /* =========================
       COLUNAS
    ========================== */

    public function get_columns() {
        return [
            'cb'            => '<input type="checkbox" />',
            'title'         => 'Tipo de Evento',
            'customer_name' => 'Cliente',
            'event_date'    => 'Data',
            'status'        => 'Status',
        ];
    }

    protected function get_sortable_columns() {
        return [
            'title'         => ['title', true],
            'customer_name' => ['customer_name', false],
            'event_date'    => ['event_date', false],
            'id'            => ['id', false],
            'status'        => ['status', false],
        ];
    }

    protected function column_cb($item) {
        return sprintf(
            '<input type="checkbox" name="event[]" value="%s" />',
            esc_attr($item->id)
        );
    }

    protected function column_title($item) {

        $event_types = ClickPro_Events::get_event_types();
        $label = $event_types[$item->title] ?? $item->title;

        $actions = [
            'edit' => sprintf(
                '<a href="#" class="edit-event" data-id="%d">Editar</a>',
                $item->id
            )
        ];

        if ($item->status === 'concluido') {
            $actions['files'] = sprintf(
                '<a href="#" class="clickpro-open-media" data-event="%d">
                    Arquivos do evento
                </a>',
                $item->id
            );
        }
    
        return sprintf(
            '<strong>%s</strong> %s',
            esc_html($label),
            $this->row_actions($actions)
        );
    }

    protected function column_event_date($item) {
        return date_i18n('d/m/Y H:i', strtotime($item->event_date)) . "hs";
    }

    protected function column_status($item) {

        $statuses = ClickPro_Events::get_statuses();
        $label = $statuses[$item->status] ?? $item->status;
    
        $colors = [
            'em_andamento' => 'orange',
            'cancelado'    => '#a00',
            'remarcado'    => '#d4a017',
            'concluido'    => 'green',
            'expirado'     => '#555',
        ];
    
        $color = $colors[$item->status] ?? '#000';
    
        return '<span style="color:'.$color.';font-weight:600;">'.$label.'</span>';
    }

    protected function column_default($item, $column_name) {
        return esc_html($item->$column_name ?? '');
    }

    /* =========================
       BULK ACTIONS
    ========================== */
    protected function get_bulk_actions() {

        $actions = [];
    
        $statuses = ClickPro_Events::get_statuses();
    
        foreach ($statuses as $key => $label) {
            $actions['set_status_' . $key] = 'Definir como ' . $label;
        }
    
        return $actions;
    }

    public function process_bulk_action() {
        global $wpdb;
    
        if (empty($_POST['event'])) {
            return;
        }
    
        $action = $this->current_action();
    
        if (!$action || strpos($action, 'set_status_') !== 0) {
            return;
        }
    
        $status = str_replace('set_status_', '', $action);
    
        $allowed_status = array_keys(ClickPro_Events::get_statuses());
    
        if (!in_array($status, $allowed_status)) {
            return;
        }
    
        $ids = array_map('intval', $_POST['event']);
        $ids_list = implode(',', $ids);
    
        $wpdb->query(
            "UPDATE {$this->table}
             SET status = '" . esc_sql($status) . "'
             WHERE id IN ($ids_list)"
        );
    }

    /* =========================
       BUSCA
    ========================== */

    protected function get_where_clause() {
        global $wpdb;
    
        $search = $_REQUEST['s'] ?? '';
        $where = "WHERE 1=1";
    
        if (!empty($search)) {
            $like = '%' . $wpdb->esc_like($search) . '%';
    
            $where .= $wpdb->prepare(
                " AND (
                    e.title LIKE %s
                    OR e.event_date LIKE %s
                    OR c.name LIKE %s
                )",
                $like,
                $like,
                $like
            );
        }
    
        return $where;
    }
}