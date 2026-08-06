<?php
/**
 * Checkout Form Template Override (WooCommerce Multi-Step Tour Booking)
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package Client_Theme
 */

if (!defined('ABSPATH')) exit;

do_action('woocommerce_before_checkout_form', $checkout);

if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
    echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('Debes iniciar sesión para finalizar la compra.', 'woocommerce')));
    return;
}

// Obtener extras dinámicos desde ACF para los productos que están en el carrito
$cart_items = WC()->cart->get_cart();
$dynamic_extras = [];

foreach ($cart_items as $cart_item) {
    $product_id = $cart_item['product_id'];
    if (function_exists('get_field')) {
        $acf_extras = get_field('extras_tour', $product_id);
        if (!empty($acf_extras) && is_array($acf_extras)) {
            $dynamic_extras = array_merge($dynamic_extras, $acf_extras);
        }
    }
}

// Fallback por defecto si la agencia aún no ha configurado extras específicos en ACF
if (empty($dynamic_extras)) {
    $dynamic_extras = [
        [
            'nombre_extra'      => 'Almuerzos típicos',
            'precio_extra'      => 35,
            'descripcion_extra' => 'Menú de la selva en cada día de tour (Juane, cecina o trucha).'
        ],
        [
            'nombre_extra'      => 'Pack de fotos y dron',
            'precio_extra'      => 45,
            'descripcion_extra' => 'Sesión con dron y galería digital al día siguiente.'
        ],
        [
            'nombre_extra'      => 'Seguro de viaje plus',
            'precio_extra'      => 25,
            'descripcion_extra' => 'Cobertura médica ampliada y cancelación flexible.'
        ],
    ];
}
?>

<div class="checkout-page">
    <div class="checkout-page__container">

        <!-- Volver -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="checkout-page__back">
            ← Volver a tours
        </a>

        <!-- Formulario principal de WooCommerce Checkout -->
        <form name="checkout" method="post" class="checkout woocommerce-checkout checkout-page__form" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

            <div class="checkout-page__layout">
                
                <!-- Columna Izquierda: Los Pasos de Reserva -->
                <div class="checkout-page__steps">

                    <!-- PASO 1: Fecha de salida -->
                    <div class="checkout-step">
                        <div class="checkout-step__header">
                            <span class="checkout-step__number">1</span>
                            <h2 class="checkout-step__title">Elige la fecha de salida</h2>
                        </div>
                        <div class="checkout-step__content checkout-step__content--flex">
                            <div class="checkout-step__field" style="flex: 1;">
                                <label for="tour_travel_date">Fecha de viaje *</label>
                                <input type="date" name="tour_travel_date" id="tour_travel_date" class="checkout-step__input" min="<?php echo date('Y-m-d'); ?>" required>
                            </div>

                            <!-- Leyenda de Fechas con Recargo (Configurables en WordPress Admin -> Recargos Tour) -->
                            <?php 
                            $seasons_legend = function_exists('get_tour_season_surcharges') ? get_tour_season_surcharges() : [];
                            if (!empty($seasons_legend)) : ?>
                                <div class="checkout-seasons-box">
                                    <span class="checkout-seasons-box__title">📅 Fechas con recargo por temporada:</span>
                                    <ul class="checkout-seasons-box__list">
                                        <?php foreach ($seasons_legend as $s_item) : ?>
                                            <li>
                                                <span><?php echo esc_html($s_item['nombre']); ?></span>
                                                <strong>+<?php echo esc_html($s_item['porcentaje']); ?>%</strong>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- PASO 2: Pasajeros -->
                    <div class="checkout-step">
                        <div class="checkout-step__header">
                            <span class="checkout-step__number">2</span>
                            <h2 class="checkout-step__title">¿Cuántos viajan?</h2>
                        </div>
                        <div class="checkout-step__content">
                            <div class="checkout-step__field">
                                <label for="tour_passengers">Cantidad de personas *</label>
                                <input type="number" name="tour_passengers" id="tour_passengers" class="checkout-step__input" value="1" min="1" max="30" required>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 3: Hospedaje y extras personalizables -->
                    <div class="checkout-step">
                        <div class="checkout-step__header">
                            <span class="checkout-step__number">3</span>
                            <h2 class="checkout-step__title">Hospedaje y extras</h2>
                        </div>
                        <div class="checkout-step__content checkout-step__content--grid">
                            <?php foreach ($dynamic_extras as $extra) : 
                                $nombre = $extra['nombre_extra'] ?? '';
                                $precio = $extra['precio_extra'] ?? 0;
                                $desc = $extra['descripcion_extra'] ?? '';
                                
                                if (empty($nombre)) continue;
                                
                                // Codificar los datos del extra para el cálculo del fee dinámico
                                $extra_value = base64_encode(json_encode([
                                    'nombre' => $nombre,
                                    'precio' => $precio
                                ]));
                            ?>
                                <label class="checkout-extra-card">
                                    <input type="checkbox" name="tour_extras[]" value="<?php echo esc_attr($extra_value); ?>" class="checkout-extra-card__checkbox">
                                    <div class="checkout-extra-card__body">
                                        <div class="checkout-extra-card__title-wrap">
                                            <span class="checkout-extra-card__title"><?php echo esc_html($nombre); ?></span>
                                            <span class="checkout-extra-card__price">+ S/ <?php echo esc_html($precio); ?></span>
                                        </div>
                                        <?php if (!empty($desc)) : ?>
                                            <p class="checkout-extra-card__desc"><?php echo esc_html($desc); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- PASO 4: Tus datos -->
                    <div class="checkout-step">
                        <div class="checkout-step__header">
                            <span class="checkout-step__number">4</span>
                            <h2 class="checkout-step__title">Tus datos</h2>
                        </div>
                        <div class="checkout-step__content">
                            <div class="checkout-step__grid">
                                <div class="checkout-step__field">
                                    <label for="billing_first_name">Nombre y apellido *</label>
                                    <input type="text" name="billing_first_name" id="billing_first_name" class="checkout-step__input" placeholder="Tu nombre completo" required>
                                </div>
                                <div class="checkout-step__field">
                                    <label for="billing_phone">WhatsApp / Celular *</label>
                                    <input type="tel" name="billing_phone" id="billing_phone" class="checkout-step__input" placeholder="+51 987 654 321" required>
                                </div>
                            </div>
                            <div class="checkout-step__field" style="margin-top: 1rem;">
                                <label for="billing_email">Correo electrónico *</label>
                                <input type="email" name="billing_email" id="billing_email" class="checkout-step__input" placeholder="correo@ejemplo.com" required>
                            </div>
                            <div class="checkout-step__field" style="margin-top: 1rem;">
                                <label for="tour_pickup_point">Punto de recojo, alergias o pedidos especiales</label>
                                <textarea name="tour_pickup_point" id="tour_pickup_point" class="checkout-step__textarea" rows="3" placeholder="Hotel céntrico en Oxapampa, alergias alimentarias, etc."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- PASO 5: Método de pago -->
                    <div class="checkout-step">
                        <div class="checkout-step__header">
                            <span class="checkout-step__number">5</span>
                            <h2 class="checkout-step__title">Método de pago</h2>
                        </div>
                        <div class="checkout-step__content">
                            <?php if (WC()->cart->needs_payment()) : ?>
                                <div id="payment" class="woocommerce-checkout-payment checkout-step__payment">
                                    <?php woocommerce_checkout_payment(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

                <!-- Columna Derecha: Resumen de Reserva -->
                <div class="checkout-page__sidebar">
                    <div class="checkout-summary">
                        <h3 class="checkout-summary__title">Resumen de tu reserva</h3>
                        
                        <div id="order_review" class="woocommerce-checkout-review-order">
                            <?php do_action('woocommerce_checkout_order_review'); ?>
                        </div>
                    </div>
                </div>

            </div>

        </form>

    </div>
</div>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>

<script type="text/javascript">
jQuery(document).ready(function($) {
    $(document).on('change input', '#tour_passengers, input[name="tour_extras[]"], #tour_travel_date', function() {
        $(document.body).trigger('update_checkout');
    });
});
</script>
