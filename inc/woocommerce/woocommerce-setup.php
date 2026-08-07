<?php
/**
 * WooCommerce Main Setup & Module Includer
 * @package Client_Theme
 */

if (!defined('ABSPATH')) exit;

// Cargar submódulos de WooCommerce
require_once get_template_directory() . '/inc/woocommerce/product-season-prices.php';
require_once get_template_directory() . '/inc/woocommerce/checkout-fields.php';
require_once get_template_directory() . '/inc/woocommerce/checkout-logic.php';

/**
 * Limpiar tours anteriores del carrito al presionar "Reservar online"
 * Permite que el Checkout se enfoque 100% en el tour actual con sus fechas y extras
 */
add_filter('woocommerce_add_to_cart_validation', function($passed, $product_id, $quantity) {
    if (!WC()->cart->is_empty()) {
        WC()->cart->empty_cart();
    }
    return $passed;
}, 10, 3);

/**
 * Forzar la redirección directa al Checkout al añadir un tour al carrito
 */
add_filter('woocommerce_add_to_cart_redirect', function() {
    return wc_get_checkout_url();
});

/**
 * Personalizar el texto del botón de compra en la página de producto
 */
add_filter('woocommerce_product_single_add_to_cart_text', function() {
    return 'Reservar online';
});

/**
 * Encolar scripts o estilos adicionales si son necesarios para WooCommerce
 */
add_action('wp_enqueue_scripts', function() {
    if (is_checkout()) {
        wp_enqueue_script('wc-checkout');
    }
});
