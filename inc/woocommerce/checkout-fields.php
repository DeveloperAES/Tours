<?php
/**
 * WooCommerce Custom Checkout Fields & Meta Data
 * @package Client_Theme
 */

if (!defined('ABSPATH')) exit;

/**
 * Guardar campos personalizados en los metadatos de la orden de WooCommerce
 */
add_action('woocommerce_checkout_create_order', 'client_save_custom_checkout_fields', 10, 2);

function client_save_custom_checkout_fields($order, $data) {
    if (isset($_POST['tour_travel_date']) && !empty($_POST['tour_travel_date'])) {
        $order->update_meta_data('_tour_travel_date', sanitize_text_field($_POST['tour_travel_date']));
    }

    if (isset($_POST['tour_passengers']) && !empty($_POST['tour_passengers'])) {
        $order->update_meta_data('_tour_passengers', intval($_POST['tour_passengers']));
    }

    if (isset($_POST['tour_extras']) && is_array($_POST['tour_extras'])) {
        $extras_clean = array_map('sanitize_text_field', $_POST['tour_extras']);
        $order->update_meta_data('_tour_extras', implode(', ', $extras_clean));
    }

    if (isset($_POST['tour_pickup_point']) && !empty($_POST['tour_pickup_point'])) {
        $order->update_meta_data('_tour_pickup_point', sanitize_textarea_field($_POST['tour_pickup_point']));
    }

    if (isset($_POST['billing_phone']) && !empty($_POST['billing_phone'])) {
        $order->update_meta_data('_tour_whatsapp', sanitize_text_field($_POST['billing_phone']));
    }
}

/**
 * Mostrar los datos del tour en los detalles del pedido en el Admin de WordPress
 */
add_action('woocommerce_admin_order_data_after_billing_address', 'client_display_tour_fields_in_admin_order', 10, 1);

function client_display_tour_fields_in_admin_order($order) {
    $travel_date = $order->get_meta('_tour_travel_date');
    $passengers  = $order->get_meta('_tour_passengers');
    $extras      = $order->get_meta('_tour_extras');
    $pickup      = $order->get_meta('_tour_pickup_point');

    echo '<div class="order_data_column" style="width: 100%; margin-top: 15px; border-top: 1px solid #ccc; padding-top: 10px;">';
    echo '<h3><strong>Detalles de la Reserva del Tour</strong></h3>';
    if ($travel_date) echo '<p><strong>Fecha de Viaje:</strong> ' . esc_html($travel_date) . '</p>';
    if ($passengers) echo '<p><strong>Cantidad de Personas:</strong> ' . esc_html($passengers) . '</p>';
    if ($extras) echo '<p><strong>Extras Seleccionados:</strong> ' . esc_html($extras) . '</p>';
    if ($pickup) echo '<p><strong>Punto de Recojo / Notas:</strong> ' . esc_html($pickup) . '</p>';
    echo '</div>';
}
