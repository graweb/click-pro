<?php
if (!defined('ABSPATH')) exit;

class ClickPro_Settings {

    public static function add_admin_menu() {
        add_submenu_page(
            'click-pro-dashboard',
            'Configurações',
            'Configurações',
            'manage_options',
            'click-pro-settings',
            array(__CLASS__, 'render_settings')
        );
    }

    public static function get_available_themes(){
        return [
            [
                'name'        => 'ClickPro Classic',
                'slug'        => 'clickpro-classic',
                'version'     => '1.0.0',
                'description' => 'Tema ideal para fotógrafos de casamento.',
                'download_url'=> 'URL_DO_ZIP',
                'screenshot'  => 'https://picsum.photos/800/600?random=1',
                'total'       => 'R$ 250,00'
            ],
            [
                'name'        => 'ClickPro Modern',
                'slug'        => 'clickpro-modern',
                'version'     => '1.0.0',
                'description' => 'Tema ideal para fotógrafos de casamento.',
                'download_url'=> 'URL_DO_ZIP',
                'screenshot'  => 'https://picsum.photos/800/600?random=2',
                'total'       => 'R$ 350,00'
            ],
            [
                'name'        => 'ClickPro Premium',
                'slug'        => 'clickpro-premium',
                'version'     => '1.0.0',
                'description' => 'Tema ideal para fotógrafos de casamento.',
                'download_url'=> 'URL_DO_ZIP',
                'screenshot'  => 'https://picsum.photos/800/600?random=3',
                'total'       => 'R$ 500,00'
            ],
        ];
    }

    public static function render_settings() {

        $active_tab = isset($_GET['tab']) ? sanitize_key($_GET['tab']) : 'information';

        include plugin_dir_path(__DIR__) . 'templates/settings.php';
    }
}