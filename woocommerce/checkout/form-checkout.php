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
$tour_capacity = '2 a 18 personas';

if (!empty($cart_items)) {
    $first_cart_item = reset($cart_items);
    $c_product_id = $first_cart_item['product_id'];
    if (function_exists('get_field')) {
        if (get_field('capacidad_texto', $c_product_id)) {
            $tour_capacity = get_field('capacidad_texto', $c_product_id);
        }
    }
}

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
            'descripcion_extra' => 'Menú de la selva en cada día de tour (juane, cecina o trucha).'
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

<!-- Flatpickr CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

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

                    <div class="checkout-page__head">
                        <h2 class="checkout-page__head-title">
                            <?php
                            if (!empty($cart_items)) {
                                $last_item = end($cart_items);
                                $product_id = $last_item['product_id'];
                                $product = $last_item['data'];
                                $product_name = $product->get_name();

                                echo 'Reservar: ' . esc_html($product_name);
                            }
                            ?>
                        </h2>
                        <p class="checkout-page__head-information">
                            Elige tu fecha, cuántos viajan y qué quieres incluir. El precio se calcula al instante, con recargo solo si tu fecha cae en temporada alta.
                        </p>
                    </div>

                    <!-- PASO 1: Fecha de salida con Calendario Inline -->
                    <div class="checkout-step">
                        <div class="checkout-step__header">
                            <span class="checkout-step__number">1</span>
                            <h2 class="checkout-step__title">Elige la fecha de salida</h2>
                        </div>
                        <div class="checkout-step__content checkout-step__content--flex">

                            <!-- Contenedor del Calendario Inline Flatpickr -->
                            <div class="checkout-calendar-wrap">
                                <input type="hidden" name="tour_travel_date" id="tour_travel_date" required>
                                <div id="tour_calendar_inline"></div>
                            </div>

                            <!-- Leyenda Informativa de Fecha Seleccionada y Recargos -->
                            <div class="checkout-seasons-box">
                                <div class="checkout-seasons-box__selected">
                                    <span class="checkout-seasons-box__icon icon icon--calendar-orange"></span>
                                    <span id="selected_date_display" class="checkout-seasons-box__date-text">Sin fecha seleccionada</span>
                                </div>

                                <?php
                                $current_product_id = null;
                                foreach (WC()->cart->get_cart() as $c_item) {
                                    $current_product_id = $c_item['product_id'];
                                    break;
                                }
                                $product_seasons = $current_product_id ? get_post_meta($current_product_id, '_tour_season_prices_rules', true) : [];
                                if (!empty($product_seasons) && is_array($product_seasons)) : ?>
                                    <div class="checkout-seasons-box__divider"></div>
                                    <span class="checkout-seasons-box__title">Fechas con recargo / precio especial:</span>
                                    <ul class="checkout-seasons-box__list">
                                        <?php foreach ($product_seasons as $ps_item) : ?>
                                            <li>
                                                <span><?php echo esc_html($ps_item['nombre']); ?> (<?php echo date('d/m', strtotime($ps_item['start_date'])); ?> - <?php echo date('d/m', strtotime($ps_item['end_date'])); ?>)</span>
                                                <strong>S/ <?php echo esc_html($ps_item['precio']); ?></strong>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>

                    <!-- PASO 2: Pasajeros (Figma Layout con Stepper Incremental) -->
                    <div class="checkout-step">
                        <div class="checkout-step__header">
                            <span class="checkout-step__number">2</span>
                            <h2 class="checkout-step__title">¿Cuántos viajan?</h2>
                        </div>
                        <div class="checkout-step__content">
                            <div class="checkout-passengers-box">
                                <div class="checkout-passengers-box__row">
                                    <div class="checkout-passengers-box__info">
                                        <span class="checkout-passengers-box__label">Personas</span>
                                        <span class="checkout-passengers-box__sublabel">Número de viajeros</span>
                                    </div>
                                    <div class="checkout-stepper">
                                        <button type="button" class="checkout-stepper__btn checkout-stepper__btn--minus" id="passengers_minus" aria-label="Disminuir personas">
                                            <svg width="12" height="2" viewBox="0 0 12 2" fill="none"><path d="M1 1H11" stroke="#0B1538" stroke-width="1.5" stroke-linecap="round"/></svg>
                                        </button>
                                        <input type="number" name="tour_passengers" id="tour_passengers" class="checkout-stepper__input" value="1" min="1" max="30" readonly required>
                                        <button type="button" class="checkout-stepper__btn checkout-stepper__btn--plus" id="passengers_plus" aria-label="Aumentar personas">
                                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M6 1V11M1 6H11" stroke="#0B1538" stroke-width="1.5" stroke-linecap="round"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="checkout-passengers-box__capacity">
                                    <i class="icon icon--users" aria-hidden="true"></i>
                                    <span>Capacidad de este tour: <?php echo esc_html($tour_capacity); ?>.</span>
                                </div>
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

<!-- Script de Inicialización de Flatpickr Inline y Stepper -->
<script type="text/javascript">
    jQuery(document).ready(function($) {
        const spanishLocale = {
            firstDayOfWeek: 1,
            weekdays: {
                shorthand: ['do', 'lu', 'ma', 'mi', 'ju', 'vi', 'sá'],
                longhand: ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'],
            },
            months: {
                shorthand: ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'],
                longhand: ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'],
            },
        };

        if (typeof flatpickr !== 'undefined') {
            flatpickr("#tour_calendar_inline", {
                inline: true,
                minDate: "today",
                locale: spanishLocale,
                dateFormat: "Y-m-d",
                onChange: function(selectedDates, dateStr, instance) {
                    $("#tour_travel_date").val(dateStr);

                    if (selectedDates.length > 0) {
                        const dateObj = selectedDates[0];
                        const options = {
                            weekday: 'long',
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        };
                        const formattedDisplay = dateObj.toLocaleDateString('es-ES', options);
                        $("#selected_date_display").text(formattedDisplay).css({
                            "color": "#0B1538",
                            "font-weight": "700"
                        });
                    }

                    // Actualizar WooCommerce Checkout vía AJAX
                    $(document.body).trigger('update_checkout');
                }
            });
        }

        // Stepper para Cantidad de Personas
        $(document).on('click', '#passengers_minus', function(e) {
            e.preventDefault();
            let $input = $('#tour_passengers');
            let val = parseInt($input.val()) || 1;
            if (val > 1) {
                $input.val(val - 1).trigger('change');
            }
        });

        $(document).on('click', '#passengers_plus', function(e) {
            e.preventDefault();
            let $input = $('#tour_passengers');
            let val = parseInt($input.val()) || 1;
            $input.val(val + 1).trigger('change');
        });

        $(document).on('change', 'input[name="tour_extras[]"]', function() {
            $(this).closest('.checkout-extra-card').toggleClass('checkout-extra-card--selected', this.checked);
        });

        $(document).on('change input', '#tour_passengers, input[name="tour_extras[]"]', function() {
            $(document.body).trigger('update_checkout');
        });
    });
</script>