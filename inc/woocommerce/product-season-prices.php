<?php
/**
 * Precios por Rango de Fechas / Temporadas por Producto (WooCommerce Tour Metabox)
 * @package Client_Theme
 */

if (!defined('ABSPATH')) exit;

/**
 * Añadir Metabox en la pantalla de Editar Producto de WooCommerce
 */
add_action('add_meta_boxes', 'client_add_tour_season_prices_metabox');

function client_add_tour_season_prices_metabox() {
    add_meta_box(
        'tour_season_prices_box',
        'Precios por Rango de Fechas (Temporadas de este Tour)',
        'client_render_tour_season_prices_metabox',
        'product',
        'normal',
        'high'
    );
}

/**
 * Renderizar la interfaz dentro de Editar Producto
 */
function client_render_tour_season_prices_metabox($post) {
    wp_nonce_field('save_tour_season_prices', 'tour_season_prices_nonce');
    $season_rules = get_post_meta($post->ID, '_tour_season_prices_rules', true);
    if (!is_array($season_rules)) $season_rules = [];
    ?>
    <div class="tour-seasons-metabox">
        <p>Define los rangos de fechas específicos para este tour y asigna un precio especial para esas fechas:</p>
        <table class="widefat fixed striped" id="tour-seasons-table" style="margin-top: 10px;">
            <thead>
                <tr>
                    <th style="width: 30%;">Nombre de la Temporada / Evento</th>
                    <th style="width: 25%;">Fecha Inicio</th>
                    <th style="width: 25%;">Fecha Fin</th>
                    <th style="width: 20%;">Precio por Persona (S/)</th>
                    <th style="width: 50px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($season_rules)) : ?>
                    <?php foreach ($season_rules as $i => $rule) : ?>
                        <tr>
                            <td><input type="text" name="tour_seasons[<?php echo $i; ?>][nombre]" value="<?php echo esc_attr($rule['nombre'] ?? ''); ?>" placeholder="ej. Fiestas Patrias" class="widefat"></td>
                            <td><input type="date" name="tour_seasons[<?php echo $i; ?>][start_date]" value="<?php echo esc_attr($rule['start_date'] ?? ''); ?>" class="widefat"></td>
                            <td><input type="date" name="tour_seasons[<?php echo $i; ?>][end_date]" value="<?php echo esc_attr($rule['end_date'] ?? ''); ?>" class="widefat"></td>
                            <td><input type="number" step="0.01" name="tour_seasons[<?php echo $i; ?>][precio]" value="<?php echo esc_attr($rule['precio'] ?? ''); ?>" placeholder="160.00" class="widefat"></td>
                            <td><button type="button" class="button remove-season-row" style="color: #ef4444;">×</button></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        <p style="margin-top: 15px;">
            <button type="button" class="button button-secondary" id="add-season-row">+ Añadir Rango de Fechas</button>
        </p>
    </div>

    <script type="text/javascript">
    jQuery(document).ready(function($) {
        let count = <?php echo count($season_rules); ?>;
        $('#add-season-row').on('click', function() {
            let row = `<tr>
                <td><input type="text" name="tour_seasons[${count}][nombre]" placeholder="ej. Fiestas Patrias" class="widefat"></td>
                <td><input type="date" name="tour_seasons[${count}][start_date]" class="widefat"></td>
                <td><input type="date" name="tour_seasons[${count}][end_date]" class="widefat"></td>
                <td><input type="number" step="0.01" name="tour_seasons[${count}][precio]" placeholder="160.00" class="widefat"></td>
                <td><button type="button" class="button remove-season-row" style="color: #ef4444;">×</button></td>
            </tr>`;
            $('#tour-seasons-table tbody').append(row);
            count++;
        });

        $(document).on('click', '.remove-season-row', function() {
            $(this).closest('tr').remove();
        });
    });
    </script>
    <?php
}

/**
 * Guardar los precios por rango de fechas cuando se edita/guarda el Producto
 */
add_action('save_post_product', 'client_save_tour_season_prices');

function client_save_tour_season_prices($post_id) {
    if (!isset($_POST['tour_season_prices_nonce']) || !wp_verify_nonce($_POST['tour_season_prices_nonce'], 'save_tour_season_prices')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $clean_rules = [];
    if (isset($_POST['tour_seasons']) && is_array($_POST['tour_seasons'])) {
        foreach ($_POST['tour_seasons'] as $rule) {
            if (!empty($rule['start_date']) && !empty($rule['end_date']) && !empty($rule['precio'])) {
                $clean_rules[] = [
                    'nombre'     => sanitize_text_field($rule['nombre'] ?? ''),
                    'start_date' => sanitize_text_field($rule['start_date']),
                    'end_date'   => sanitize_text_field($rule['end_date']),
                    'precio'     => floatval($rule['precio']),
                ];
            }
        }
    }

    update_post_meta($post_id, '_tour_season_prices_rules', $clean_rules);
}

/**
 * Función helper para verificar si una fecha cae en una temporada del producto y obtener su precio ajustado
 */
function get_product_season_price_for_date($product_id, $travel_date_str) {
    if (empty($travel_date_str)) return null;

    $rules = get_post_meta($product_id, '_tour_season_prices_rules', true);
    if (empty($rules) || !is_array($rules)) return null;

    $travel_ts = strtotime($travel_date_str);
    if (!$travel_ts) return null;

    foreach ($rules as $rule) {
        $start_ts = strtotime($rule['start_date']);
        $end_ts   = strtotime($rule['end_date']);

        if ($travel_ts >= $start_ts && $travel_ts <= $end_ts) {
            return $rule;
        }
    }

    return null;
}
