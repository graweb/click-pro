<?php if (!defined('ABSPATH')) exit; ?>

<div class="wrap">
    <div class="theme-browser rendered">
        <div class="themes">

        <?php
        $themes = ClickPro_Settings::get_available_themes();

        foreach ($themes as $theme):

            $installed = wp_get_theme($theme['slug'])->exists();
            $active    = get_stylesheet() === $theme['slug'];
        ?>

            <div class="theme <?php echo $active ? 'active' : ''; ?>" tabindex="0">

                <div class="theme-screenshot">
                    <img src="<?php echo esc_url($theme['screenshot']); ?>" alt="">
                </div>

                <span class="more-details"
                      data-theme='<?php echo esc_attr(json_encode($theme)); ?>'>
                    Detalhes
                </span>

                <div class="theme-author">
                    <?php echo ($theme['type'] === 'premium') ? 'Premium' : 'Gratuito'; ?>
                </div>

                <h2 class="theme-name">
                    <?php echo esc_html($theme['name']); ?>
                </h2>
            </div>

        <?php endforeach; ?>

        </div>
    </div>
</div>

<!-- MODAL -->
<div id="clickpro-theme-modal" style="display:none;">
    <div class="clickpro-modal-content">

        <div class="clickpro-modal-left">
            <img id="clickpro-modal-screenshot" src="" />
        </div>

        <div class="clickpro-modal-right">
            <h2 id="clickpro-modal-name"></h2>

            <p><strong>Versão:</strong> <span id="clickpro-modal-version"></span></p>
            <p><strong>Total:</strong> <span id="clickpro-modal-total"></span></p>
            <p id="clickpro-modal-description"></p>

            <button class="button-primary">
                Comprar
            </button>
            <button class="button clickpro-close-modal">
                Fechar
            </button>
        </div>

    </div>
</div>

<style>
#clickpro-theme-modal{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.6);
    z-index:99999;
}

.clickpro-modal-content{
    background:#fff;
    max-width:900px;
    margin:50px auto;
    display:flex;
    gap:30px;
    padding:30px;
}

.clickpro-modal-left img{
    max-width:400px;
    border:1px solid #ddd;
}

.clickpro-modal-right{
    flex:1;
}

.clickpro-close-modal{
    margin-top:20px;
}
</style>

<script>
jQuery(document).ready(function($){

    $('.more-details').on('click', function(){

        let theme = $(this).data('theme');

        $('#clickpro-modal-name').text(theme.name);
        $('#clickpro-modal-version').text(theme.version);
        $('#clickpro-modal-total').text(theme.total);
        $('#clickpro-modal-description').text(theme.description);
        $('#clickpro-modal-screenshot').attr('src', theme.screenshot);

        $('#clickpro-theme-modal').fadeIn();
    });

    $('.clickpro-close-modal, #clickpro-theme-modal').on('click', function(e){
        if(e.target !== this) return;
        $('#clickpro-theme-modal').fadeOut();
    });
});
</script>