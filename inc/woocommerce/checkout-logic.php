<?php
/**
 * WooCommerce Custom Checkout Calculation, Dynamic Extras & Season Prices Logic
 * @package Client_Theme
 */

if (!defined('ABSPATH')) exit;

/**
 * Actualizar la cantidad de personas (items en el carrito) dinámicamente desde el Checkout
 */
add_action('woocommerce_before_calculate_totals', 'client_update_cart_quantity_from_checkout', 10, 1);

function client_update_cart_quantity_from_checkout($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    if (isset($_POST['post_data'])) {
        parse_str($_POST['post_data'], $post_data);
    } else {
        $post_data = $_POST;
    }

    if (isset($post_data['tour_passengers']) && intval($post_data['tour_passengers']) > 0) {
        $new_qty = intval($post_data['tour_passengers']);
        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            if ($cart_item['quantity'] !== $new_qty) {
                $cart->set_quantity($cart_item_key, $new_qty, false);
            }
        }
    }
}

/**
 * Aplicar Precio Especial por Rango de Fechas (Temporadas del Producto)
 */
add_action('woocommerce_before_calculate_totals', 'client_apply_product_season_price_to_cart', 20, 1);

function client_apply_product_season_price_to_cart($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    if (isset($_POST['post_data'])) {
        parse_str($_POST['post_data'], $post_data);
    } else {
        $post_data = $_POST;
    }

    if (isset($post_data['tour_travel_date']) && !empty($post_data['tour_travel_date'])) {
        $travel_date = sanitize_text_field($post_data['tour_travel_date']);

        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            $product_id = $cart_item['product_id'];
            if (function_exists('get_product_season_price_for_date')) {
                $season_rule = get_product_season_price_for_date($product_id, $travel_date);
                if ($season_rule && !empty($season_rule['precio'])) {
                    // Cambiar el precio unitario del tour según la temporada elegida
                    $cart_item['data']->set_price(floatval($season_rule['precio']));
                }
            }
        }
    }
}

/**
 * Añadir recargos o adicionales dinámicos al carrito según los extras seleccionados por el cliente
 */
add_action('woocommerce_cart_calculate_fees', 'client_add_tour_extras_fee');

function client_add_tour_extras_fee($cart) {
    if (is_admin() && !defined('DOING_AJAX')) return;

    if (isset($_POST['post_data'])) {
        parse_str($_POST['post_data'], $post_data);
    } else {
        $post_data = $_POST;
    }

    // Recargos por Extras Opcionales (Almuerzos, Fotos/Dron, Seguro)
    if (isset($post_data['tour_extras']) && is_array($post_data['tour_extras'])) {
        $cart_item_count = $cart->get_cart_contents_count();

        foreach ($post_data['tour_extras'] as $extra_json) {
            $extra_data = json_decode(base64_decode($extra_json), true);
            if ($extra_data && isset($extra_data['nombre']) && isset($extra_data['precio'])) {
                $nombre = sanitize_text_field($extra_data['nombre']);
                $precio = floatval($extra_data['precio']);
                
                $cart->add_fee($nombre, $precio * $cart_item_count, false);
            }
        }
    }
}
