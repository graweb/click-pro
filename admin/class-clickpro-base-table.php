<?php
if (!defined('ABSPATH')) exit;

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

abstract class ClickPro_Base_Table extends WP_List_Table {

    protected $table;
    protected $per_page = 10;

    /* =========================
       QUERY PARTS (Override nas filhas)
    ========================== */

    protected function get_select_fields() {
        return '*';
    }

    protected function get_from_clause() {
        return "FROM {$this->table}";
    }

    protected function get_where_clause() {
        return "WHERE 1=1";
    }

    protected function get_group_by_clause() {
        return '';
    }

    protected function get_order_by_clause() {

        $sortable = $this->get_sortable_columns();
        $orderby  = $_GET['orderby'] ?? 'id';
        $order    = $_GET['order'] ?? 'DESC';

        $allowed_columns = array_keys($sortable);

        if (!in_array($orderby, $allowed_columns)) {
            $orderby = 'id';
        }

        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        return "ORDER BY {$orderby} {$order}";
    }

    protected function get_limit_clause($offset) {
        return "LIMIT {$this->per_page} OFFSET {$offset}";
    }

    /* =========================
       MAIN PREPARE
    ========================== */

    public function prepare_items() {
        global $wpdb;

        $current_page = $this->get_pagenum();
        $offset = ($current_page - 1) * $this->per_page;

        $select   = $this->get_select_fields();
        $from     = $this->get_from_clause();
        $where    = $this->get_where_clause();
        $group_by = $this->get_group_by_clause();
        $order_by = $this->get_order_by_clause();
        $limit    = $this->get_limit_clause($offset);

        /* ===== TOTAL COUNT (importante para JOIN) ===== */

        $count_query = "
            SELECT COUNT(*) 
            {$from}
            {$where}
        ";

        $total_items = (int) $wpdb->get_var($count_query);

        /* ===== DATA QUERY ===== */

        $data_query = "
            SELECT {$select}
            {$from}
            {$where}
            {$group_by}
            {$order_by}
            {$limit}
        ";

        $this->items = $wpdb->get_results($data_query);

        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $this->per_page,
            'total_pages' => ceil($total_items / $this->per_page)
        ]);

        $columns  = $this->get_columns();
        $hidden   = [];
        $sortable = $this->get_sortable_columns();

        $this->_column_headers = [$columns, $hidden, $sortable];
    }
}