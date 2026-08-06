<?php
/**
 * Plantilla genérica para Páginas de WordPress (incluyendo Checkout, Carrito, etc.)
 *
 * @package WordPress
 * @subpackage Client_Theme
 */

get_header();

while (have_posts()) :
    the_post();
    ?>
    <main class="main-page">
        <?php 
        if (function_exists('is_checkout') && is_checkout()) {
            // Fuerza la ejecución del shortcode clásico para que WooCommerce cargue form-checkout.php del tema
            echo do_shortcode('[woocommerce_checkout]');
        } else {
            the_content();
        }
        ?>
    </main>
    <?php
endwhile;

get_footer();
