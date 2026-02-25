<div class="wrap">

    <h1 class="wp-heading-inline">Clientes</h1>

    <a href="#TB_inline?width=600&height=350&inlineId=customer-modal"
       class="page-title-action thickbox"
       id="add-customer-btn">
       Adicionar Novo
    </a>

    <hr class="wp-header-end">

    <form method="post">
        <?php
            $table->search_box('Buscar Cliente', 'customer');
            $table->display();
        ?>
    </form>
</div>

<!-- MODAL ÚNICO -->
<div id="customer-modal" style="display:none;">
    <h2 id="customer-modal-title">Adicionar Cliente</h2>

    <form id="customer-form">
        <input type="hidden" name="id" id="customer-id">
        <input type="hidden" name="action" value="clickpro_save_customer">
        <input type="hidden" name="nonce" value="<?php echo wp_create_nonce('clickpro_nonce'); ?>">

        <table class="form-table">
            <tr>
                <th>Nome</th>
                <td><input type="text" name="name" id="customer-name" required class="regular-text"></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><input type="email" name="email" id="customer-email" required class="regular-text"></td>
            </tr>

            <tr>
                <th>Telefone</th>
                <td><input type="text" name="cellphone" id="customer-cellphone" class="regular-text"></td>
            </tr>

            <tr>
                <th>Status</th>
                <td>
                    <label>
                        <input type="checkbox" name="is_active" id="customer-active" value="1" checked>
                        Ativo
                    </label>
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
    $('#add-customer-btn').on('click', function(){

        $('#customer-modal-title').text('Adicionar Cliente');
        $('#customer-form')[0].reset();
        $('#customer-id').val('');
        $('#customer-active').prop('checked', true);
    });

    // EDIT
    $(document).on('click', '.edit-customer', function(e){

        e.preventDefault(); // impede o Thickbox automático

        let id = $(this).data('id');

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'clickpro_get_customer',
                nonce: '<?php echo wp_create_nonce('clickpro_nonce'); ?>',
                id: id
            },
            success: function(response){

                if(response.success){

                    let c = response.data;

                    $('#customer-modal-title').text('Editar Cliente');
                    $('#customer-id').val(c.id);
                    $('#customer-name').val(c.name);
                    $('#customer-email').val(c.email);
                    $('#customer-cellphone').val(c.cellphone);
                    $('#customer-active').prop('checked', parseInt(c.is_active) === 1);

                    // agora abre o modal manualmente
                    tb_show(
                        'Editar Cliente',
                        '#TB_inline?width=600&height=350&inlineId=customer-modal'
                    );

                } else {
                    alert('Cliente não encontrado.');
                }
            },
            error: function(){
                alert('Erro ao carregar cliente.');
            }
        });

    });

    // SAVE
    $('#customer-form').on('submit', function(e){
        e.preventDefault();

        $.post(ajaxurl, $(this).serialize(), function(response){

            if(response.success){
                tb_remove();
                location.reload();
            }

        }, 'json');
    });

});
</script>
<?php }); ?>