<div class="wrap">

    <h1 class="wp-heading-inline">Eventos</h1>

    <a href="#TB_inline?width=600&height=350&inlineId=event-modal"
       class="page-title-action thickbox"
       id="add-event-btn">
       Adicionar Novo
    </a>

    <hr class="wp-header-end">

    <form method="post">
        <?php
            $table->search_box('Buscar Evento', 'event');
            $table->display();
        ?>
    </form>
</div>

<!-- MODAL ÚNICO -->
<div id="event-modal" style="display:none;">
    <h2 id="event-modal-title">Adicionar Evento</h2>

    <form id="event-form">
        <input type="hidden" name="id" id="event-id">
        <input type="hidden" name="action" value="clickpro_save_event">
        <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('clickpro_nonce'); ?>">

        <table class="form-table">
            <tr>
                <th>Tipo de Evento</th>
                <td>
                    <select name="title" id="event-title" required class="regular-text">
                        <option value="">Selecione</option>
                        <?php
                        $types = ClickPro_Events::get_event_types();
                        foreach ($types as $key => $label) {
                            echo '<option value="'.esc_attr($key).'">'.esc_html($label).'</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr>
                <th>Cliente</th>
                <td>
                    <select name="customer_id" id="event-customer" required class="regular-text">
                        <option value="">Selecione</option>
                        <?php
                        global $wpdb;
                        $customers = $wpdb->get_results("SELECT id, name FROM {$wpdb->prefix}clickpro_customers WHERE is_active = 1");

                        foreach ($customers as $customer) {
                            echo '<option value="'.esc_attr($customer->id).'">'.esc_html($customer->name).'</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>

            <tr>
                <th>Data</th>
                <td>
                    <input type="datetime-local" name="event_date" id="event-date" required class="regular-text">
                </td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    <select name="status" id="event-status" class="regular-text">
                        <?php
                        $statuses = ClickPro_Events::get_statuses();
                        foreach ($statuses as $key => $label) {
                            echo '<option value="'.esc_attr($key).'">'.esc_html($label).'</option>';
                        }
                        ?>
                    </select>
                </td>
            </tr>
        </table>

        <p>
            <button type="submit" class="button button-primary">Salvar</button>
        </p>
    </form>
</div>

<?php add_action('admin_footer', function () { ?>
<script>
jQuery(document).ready(function($){

    // ADD
    $('#add-event-btn').on('click', function(){

        $('#event-modal-title').text('Adicionar Evento');
        $('#event-form')[0].reset();
        $('#event-id').val('');
        $('#event-status').val('em_andamento');
    });

    // EDIT
    $(document).on('click', '.edit-event', function(e){

        e.preventDefault();

        let id = $(this).data('id');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'clickpro_get_event',
                nonce: '<?php echo wp_create_nonce('clickpro_nonce'); ?>',
                id: id
            },
            success: function(response){

                if(response.success){

                    let e = response.data;

                    $('#event-modal-title').text('Editar Evento');
                    $('#event-id').val(e.id);
                    $('#event-title').val(e.title);
                    $('#event-date').val(e.event_date.replace(' ', 'T'));
                    $('#event-customer').val(e.customer_id);
                    $('#event-status').val(e.status);

                    tb_show(
                        'Editar Evento',
                        '#TB_inline?width=600&height=350&inlineId=event-modal'
                    );

                } else {
                    alert('Evento não encontrado.');
                }
            },
            error: function(){
                alert('Erro ao carregar evento.');
            }
        });

    });

    // SAVE
    $('#event-form').on('submit', function(e){
        e.preventDefault();

        $.post(ajaxurl, $(this).serialize(), function(response){

            if(response.success){
                tb_remove();
                location.reload();
            }

        }, 'json');
    });

    // MODAL DE ARQUIVOS
    let currentEventId = null;
    let mediaFrame;

    $(document).on('click', '.clickpro-open-media', function(e){
        e.preventDefault();

        currentEventId = $(this).data('event');

        if (!mediaFrame) {

            mediaFrame = wp.media({
                title: 'Selecionar imagens do evento',
                button: { text: 'Usar imagens' },
                multiple: true,
                library: { type: 'image' }
            });

            mediaFrame.on('select', function(){

                let attachments = mediaFrame.state().get('selection').toJSON();
                let ids = attachments.map(item => item.id);

                $.post(ajaxurl, {
                    action: 'clickpro_save_event_files',
                    event_id: currentEventId,
                    attachment_ids: ids,
                    nonce: '<?php echo wp_create_nonce('clickpro_nonce'); ?>'
                }, function(response){

                    if(response.success){
                        alert('Imagens vinculadas com sucesso!');
                    } else {
                        alert(response.data); // agora mostra erro real
                    }

                }, 'json');

            });

        }

        mediaFrame.open();
    });

});
</script>
<?php }); ?>