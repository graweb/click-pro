<?php if (!defined('ABSPATH')) exit; ?>

<table class="form-table">

    <tr>
        <th scope="row">Nome da Empresa</th>
        <td>
            <input type="text"
                   name="clickpro_company_name"
                   value="<?php echo esc_attr(get_option('clickpro_company_name')); ?>"
                   class="regular-text">
        </td>
    </tr>

    <tr>
        <th scope="row">Logo</th>
        <td>
            <input type="text"
                   name="clickpro_company_logo"
                   value="<?php echo esc_attr(get_option('clickpro_company_logo')); ?>"
                   class="regular-text">
        </td>
    </tr>

</table>