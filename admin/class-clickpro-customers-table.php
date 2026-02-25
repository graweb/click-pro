<?php
if (!defined('ABSPATH')) exit;

require_once plugin_dir_path(__FILE__) . 'class-clickpro-base-table.php';

class ClickPro_Customers_Table extends ClickPro_Base_Table {

    public function __construct() {
        global $wpdb;

        $this->table = $wpdb->prefix . 'clickpro_customers';

        parent::__construct([
            'singular' => 'customer',
            'plural'   => 'customers',
            'ajax'     => false
        ]);
    }

    /* =========================
       COLUNAS
    ========================== */

    public function get_columns() {
        return [
            'cb'        => '<input type="checkbox" />',
            'name'      => 'Nome',
            'email'     => 'Email',
            'cellphone' => 'Telefone',
            'is_active' => 'Status',
        ];
    }

    protected function get_sortable_columns() {
        return [
            'name'  => ['name', true],
            'email' => ['email', false],
            'id'    => ['id', false],
            'is_active' => ['is_active', false],
        ];
    }

    protected function column_cb($item) {
        return sprintf(
            '<input type="checkbox" name="customer[]" value="%s" />',
            esc_attr($item->id)
        );
    }

    protected function column_name($item) {

        $url = home_url($item->slug);

        $actions = [
            'edit' => sprintf(
                '<a href="#" class="edit-customer" data-id="%d">Editar</a>',
                $item->id
            ),
            sprintf(
                '<a href="%s" target="_blank">Ver Página</a>',
                esc_url($url)
            )
        ];
    
        return sprintf(
            '<strong>%s</strong> %s',
            esc_html($item->name),
            $this->row_actions($actions)
        );
    }

    protected function column_is_active($item) {
        return $item->is_active
            ? '<span style="color:green;font-weight:600;">Ativo</span>'
            : '<span style="color:#a00;font-weight:600;">Inativo</span>';
    }

    protected function column_default($item, $column_name) {
        return esc_html($item->$column_name ?? '');
    }

    /* =========================
       BULK ACTIONS
    ========================== */

    protected function get_bulk_actions() {
        return [
            'activate'   => 'Ativar',
            'deactivate' => 'Desativar'
        ];
    }

    public function process_bulk_action() {
        global $wpdb;

        if (empty($_POST['customer'])) return;

        $ids = array_map('intval', $_POST['customer']);
        $ids_list = implode(',', $ids);

        if ($this->current_action() === 'deactivate') {
            $wpdb->query(
                "UPDATE {$this->table}
                 SET is_active = 0
                 WHERE id IN ($ids_list)"
            );
        }

        if ($this->current_action() === 'activate') {
            $wpdb->query(
                "UPDATE {$this->table}
                 SET is_active = 1
                 WHERE id IN ($ids_list)"
            );
        }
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
                " AND (name LIKE %s OR email LIKE %s OR cellphone LIKE %s)",
                $like, $like, $like
            );
        }

        return $where;
    }
}