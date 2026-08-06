<?php
/**
 * Plantilla de Página para Checkout / Finalizar Compra
 * Fuerza el uso de nuestro template override woocommerce/checkout/form-checkout.php
 *
 * @package Client_Theme
 */

get_header();

while (have_posts()) :
    the_post();
    ?>
    <main class="main-checkout-page">
        <?php echo do_shortcode('[woocommerce_checkout]'); ?>
    </main>
    <?php
endwhile;

get_footer();
