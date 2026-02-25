<?php
/**
 * Plugin Name: Click Pro
 * Description: Gestão de profissionais de Fotografia. Clientes, eventos e dashboard.
 * Version: 1.0.0
 * Author: Graweb Tecnologia
 * Text Domain: click-pro
 */

if (!defined('ABSPATH')) exit;

// Versão do banco de dados
define('CLICKPRO_DB_VERSION', '1.0.0');

require_once plugin_dir_path(__FILE__) . 'includes/class-clickpro-activator.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-clickpro-deactivator.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-clickpro.php';

register_activation_hook(__FILE__, function() {
    ClickPro_Activator::activate();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function() {
    flush_rewrite_rules();
});

// Função para fazer o migration automático ao mudar de versão do plugin
add_action('plugins_loaded', function() {
    ClickPro_Activator::maybe_update();
});

function run_click_pro() {
    $plugin = new ClickPro();
    $plugin->run();
}
run_click_pro();