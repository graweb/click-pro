<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap">

    <h1 class="wp-heading-inline">Configurações</h1>
    <hr class="wp-header-end">

    <h2 class="nav-tab-wrapper">
        <a href="?page=click-pro-settings&tab=information"
           class="nav-tab <?php echo $active_tab == 'information' ? 'nav-tab-active' : ''; ?>">
            Informações
        </a>

        <a href="?page=click-pro-settings&tab=themes"
           class="nav-tab <?php echo $active_tab == 'themes' ? 'nav-tab-active' : ''; ?>">
            Temas
        </a>

        <a href="?page=click-pro-settings&tab=integracoes"
           class="nav-tab <?php echo $active_tab == 'integracoes' ? 'nav-tab-active' : ''; ?>">
            Integrações
        </a>
    </h2>

    <div class="clickpro-tab-content">

        <?php
        switch ($active_tab) {

            case 'themes':
                include plugin_dir_path(__DIR__) . 'templates/settings/themes.php';
                break;

            case 'integracoes':
                ?>
                <form method="post" action="options.php">
                    <?php settings_fields('clickpro_settings_group'); ?>

                    <?php
                        include plugin_dir_path(__DIR__) . 'templates/settings/integrations.php';
                    ?>

                    <?php submit_button(); ?>
                </form>
                <?php
                break;

            default:
                ?>

                <form method="post" action="options.php">
                    <?php settings_fields('clickpro_settings_group'); ?>

                    <?php
                        include plugin_dir_path(__DIR__) . 'templates/settings/information.php';
                    ?>

                    <?php submit_button(); ?>
                </form>

                <?php
        }
        ?>

    </div>

</div>