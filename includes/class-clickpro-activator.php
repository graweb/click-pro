<?php
if (!defined('ABSPATH')) exit;

class ClickPro_Activator {

    public static function activate() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

        // CUSTOMERS
        $table_customers = $wpdb->prefix . 'clickpro_customers';
        $sql_customers = "CREATE TABLE $table_customers (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(100) NOT NULL,
            cellphone VARCHAR(20),
            slug VARCHAR(100) NOT NULL,
            is_active TINYINT(1) DEFAULT 1 NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY slug (slug),
            UNIQUE KEY email (email)
        ) ENGINE=InnoDB $charset_collate;";

        dbDelta($sql_customers);

        // EVENTS
        $table_events = $wpdb->prefix . 'clickpro_events';
        $sql_events = "CREATE TABLE $table_events (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            customer_id BIGINT(20) UNSIGNED NOT NULL,
            title VARCHAR(255) NOT NULL,
            event_date DATETIME NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'em_andamento',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            KEY customer_id (customer_id)
        ) ENGINE=InnoDB $charset_collate;";

        dbDelta($sql_events);

        // EVENTS FILES
        $table_event_files = $wpdb->prefix . 'clickpro_event_files';
        $sql_event_files = "CREATE TABLE $table_event_files (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            event_id BIGINT(20) UNSIGNED NOT NULL,
            attachment_id BIGINT(20) UNSIGNED NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            KEY event_id (event_id),
            KEY attachment_id (attachment_id)
        ) ENGINE=InnoDB $charset_collate;";

        dbDelta($sql_event_files);

        // FOREIGN KEYS
        // Remove FK se já existir (evita erro ao reativar plugin)
        $wpdb->query("ALTER TABLE $table_events DROP FOREIGN KEY fk_events_customer");
        $wpdb->query("ALTER TABLE $table_event_files DROP FOREIGN KEY fk_event_files_event");

        // FK events -> customers
        $wpdb->query("
            ALTER TABLE $table_events
            ADD CONSTRAINT fk_events_customer
            FOREIGN KEY (customer_id)
            REFERENCES $table_customers(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        ");

        // FK event_files -> events
        $wpdb->query("
            ALTER TABLE $table_event_files
            ADD CONSTRAINT fk_event_files_event
            FOREIGN KEY (event_id)
            REFERENCES $table_events(id)
            ON DELETE CASCADE
            ON UPDATE CASCADE
        ");

        // FK event_files -> posts
        $wpdb->query("
            ALTER TABLE $table_event_files
            ADD CONSTRAINT fk_event_files_post
            FOREIGN KEY (attachment_id)
            REFERENCES {$wpdb->prefix}posts(ID)
            ON DELETE CASCADE
        ");
    }

    // Se tiver algum nova coluna ou tabela o skstema cria 
    // sem mexer nos dados que já existem
    public static function maybe_update() {

        $installed_version = get_option('clickpro_db_version');
    
        if ($installed_version === CLICKPRO_DB_VERSION) {
            return;
        }
    
        self::activate();
    
        update_option('clickpro_db_version', CLICKPRO_DB_VERSION);
    }
}