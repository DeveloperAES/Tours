<?php
/**
 * Módulo de Recargos por Temporada / Feriados (100% Gratuito y Personalizado)
 * @package Client_Theme
 */

if (!defined('ABSPATH')) exit;

/**
 * Obtener la lista de temporadas y recargos configurados
 */
function get_tour_season_surcharges() {
    $seasons = get_option('tour_season_surcharges_data');
    if (empty($seasons) || !is_array($seasons)) {
        $seasons = [
            [
                'nombre'     => 'Fiestas Patrias',
                'start_date' => date('Y') . '-07-26',
                'end_date'   => date('Y') . '-07-31',
                'porcentaje' => 25,
            ],
            [
                'nombre'     => 'Vacaciones de julio',
                'start_date' => date('Y') . '-07-15',
                'end_date'   => date('Y') . '-07-25',
                'porcentaje' => 12,
            ],
            [
                'nombre'     => 'Semana Santa',
                'start_date' => date('Y') . '-04-02',
                'end_date'   => date('Y') . '-04-06',
                'porcentaje' => 20,
            ],
            [
                'nombre'     => 'Navidad y Año Nuevo',
                'start_date' => date('Y') . '-12-23',
                'end_date'   => (date('Y') + 1) . '-01-02',
                'porcentaje' => 30,
            ],
            [
                'nombre'     => 'Carnavales de Oxapampa',
                'start_date' => date('Y') . '-02-20',
                'end_date'   => date('Y') . '-02-25',
                'porcentaje' => 15,
            ],
        ];
    }
    return $seasons;
}

/**
 * Verificar si una fecha elegida cae en alguna temporada alta y retornar la información del recargo
 */
function check_tour_date_surcharge($travel_date_str) {
    if (empty($travel_date_str)) return null;

    $travel_timestamp = strtotime($travel_date_str);
    if (!$travel_timestamp) return null;

    $seasons = get_tour_season_surcharges();

    foreach ($seasons as $season) {
        $start_ts = strtotime($season['start_date']);
        $end_ts   = strtotime($season['end_date']);

        if ($travel_timestamp >= $start_ts && $travel_timestamp <= $end_ts) {
            return $season;
        }
    }

    return null;
}

/**
 * Añadir menú en el Admin de WordPress para gestionar las Fechas con Recargo
 */
add_action('admin_menu', 'register_tour_seasons_admin_menu');

function register_tour_seasons_admin_menu() {
    add_menu_page(
        'Temporadas & Recargos',
        'Recargos Tour',
        'manage_options',
        'tour-seasons',
        'render_tour_seasons_admin_page',
        'dashicons-calendar-alt',
        56
    );
}

function render_tour_seasons_admin_page() {
    if (isset($_POST['save_tour_seasons']) && check_admin_referer('save_tour_seasons_nonce')) {
        $posted_seasons = [];
        if (isset($_POST['seasons']) && is_array($_POST['seasons'])) {
            foreach ($_POST['seasons'] as $item) {
                if (!empty($item['nombre']) && !empty($item['start_date']) && !empty($item['end_date'])) {
                    $posted_seasons[] = [
                        'nombre'     => sanitize_text_field($item['nombre']),
                        'start_date' => sanitize_text_field($item['start_date']),
                        'end_date'   => sanitize_text_field($item['end_date']),
                        'porcentaje' => floatval($item['porcentaje']),
                    ];
                }
            }
        }
        update_option('tour_season_surcharges_data', $posted_seasons);
        echo '<div class="notice notice-success is-dismissible"><p>¡Fechas de temporada y recargos guardados correctamente!</p></div>';
    }

    $seasons = get_tour_season_surcharges();
    ?>
    <div class="wrap">
        <h1>Gestión de Fechas con Recargo (Temporadas y Feriados)</h1>
        <p>Configura las fechas especiales del año donde se aplica un recargo porcentual automático al total del tour.</p>

        <form method="post" action="">
            <?php wp_nonce_field('save_tour_seasons_nonce'); ?>
            <table class="widefat fixed striped" style="max-width: 900px; margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Nombre Temporada / Feriado</th>
                        <th>Fecha Inicio</th>
                        <th>Fecha Fin</th>
                        <th>Recargo (%)</th>
                    </tr>
                </thead>
                <tbody id="seasons-rows">
                    <?php foreach ($seasons as $index => $season) : ?>
                        <tr>
                            <td><input type="text" name="seasons[<?php echo $index; ?>][nombre]" value="<?php echo esc_attr($season['nombre']); ?>" class="widefat" required></td>
                            <td><input type="date" name="seasons[<?php echo $index; ?>][start_date]" value="<?php echo esc_attr($season['start_date']); ?>" class="widefat" required></td>
                            <td><input type="date" name="seasons[<?php echo $index; ?>][end_date]" value="<?php echo esc_attr($season['end_date']); ?>" class="widefat" required></td>
                            <td><input type="number" step="0.1" name="seasons[<?php echo $index; ?>][porcentaje]" value="<?php echo esc_attr($season['porcentaje']); ?>" class="widefat" required></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <p style="margin-top: 20px;">
                <input type="submit" name="save_tour_seasons" class="button button-primary" value="Guardar Cambios">
            </p>
        </form>
    </div>
    <?php
}
