<?php

/**
 * Plantilla Personalizada de Producto (Single Product / Tour)
 * Sobrescribe la plantilla por defecto de WooCommerce
 *
 * @package WordPress
 * @subpackage Client_Theme
 */

get_header();

while (have_posts()) :
    the_post();

    global $product;
    if (!is_a($product, 'WC_Product')) {
        $product = wc_get_product(get_the_ID());
    }

    $product_id = get_the_ID();
    $title = get_the_title();
    $image_url = get_the_post_thumbnail_url($product_id, 'large') ?: wc_placeholder_img_src('large');
    $excerpt = $product->get_short_description() ?: get_the_excerpt();

    // Información de precio WooCommerce
    $is_variable = $product->is_type('variable');
    $currency_symbol = get_woocommerce_currency_symbol();
    $price_html = $product->get_price_html();
    $min_price = $is_variable ? $product->get_variation_price('min') : $product->get_price();

    // Campos ACF / Meta de Detalles del Tour
    $ubicacion = function_exists('get_field') ? get_field('ubicacion_corta', $product_id) : '';
    if (empty($ubicacion)) {
        $terms = get_the_terms($product_id, 'product_cat');
        $ubicacion = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Oxapampa';
    }

    $duracion   = function_exists('get_field') && get_field('duracion_texto', $product_id) ? get_field('duracion_texto', $product_id) : '1 día';
    $capacidad  = function_exists('get_field') && get_field('capacidad_texto', $product_id) ? get_field('capacidad_texto', $product_id) : '2 a 18 personas';
    $dificultad = function_exists('get_field') && get_field('dificultad_texto', $product_id) ? get_field('dificultad_texto', $product_id) : 'Fácil';

    // Lo mejor del tour (ACF o fallback)
    $lo_mejor = function_exists('get_field') ? get_field('lo_mejor_del_tour', $product_id) : [];
    if (empty($lo_mejor) || !is_array($lo_mejor)) {
        $lo_mejor = [
            ['item_text' => 'Plaza y catedral de madera de Oxapampa'],
            ['item_text' => 'Campiña de Chontabamba y granjas locales'],
            ['item_text' => 'Mirador panorámico del valle'],
            ['item_text' => 'Degustación de productos colonos'],
        ];
    }

    // Itinerario (ACF o fallback)
    $itinerario = function_exists('get_field') ? get_field('itinerario', $product_id) : [];
    if (empty($itinerario) || !is_array($itinerario)) {
        $itinerario = [
            ['hora' => '06:00', 'titulo' => 'Recojo', 'descripcion' => 'Recojo en su hospedaje en La Merced u Oxapampa.'],
            ['hora' => '09:00', 'titulo' => 'City tour', 'descripcion' => 'Plaza de armas, catedral de madera y museo colono.'],
            ['hora' => '12:00', 'titulo' => 'Chontabamba', 'descripcion' => 'Visita a la campiña, granja y degustación.'],
            ['hora' => '16:00', 'titulo' => 'Retorno', 'descripcion' => 'Regreso al punto de partida.'],
        ];
    }

    // Lo que incluye / No incluye (ACF o fallback)
    $incluye = function_exists('get_field') ? get_field('lo_que_incluye', $product_id) : [];
    if (empty($incluye) || !is_array($incluye)) {
        $incluye = [
            ['item_text' => 'Movilidad turística'],
            ['item_text' => 'Guía oficial'],
            ['item_text' => 'Ingresos a los atractivos'],
            ['item_text' => 'Botiquín y seguro'],
        ];
    }

    $no_incluye = function_exists('get_field') ? get_field('no_incluye', $product_id) : [];
    if (empty($no_incluye) || !is_array($no_incluye)) {
        $no_incluye = [
            ['item_text' => 'Almuerzo'],
            ['item_text' => 'Gastos personales'],
            ['item_text' => 'Propinas'],
        ];
    }

    $shop_url = function_exists('wc_get_page_id') && wc_get_page_id('shop') > 0 ? get_permalink(wc_get_page_id('shop')) : home_url('/tours');
?>

    <main class="single-tour-page">

        <section class="single-tour">

            <div class="single-tour__container">

                <!-- Botón de regreso -->
                <a href="<?php echo esc_url($shop_url); ?>" class="single-tour__back">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M8.00016 12.6667L3.3335 8.00004L8.00016 3.33337" stroke="#535B6C" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.6668 8H3.3335" stroke="#535B6C" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Volver a tours</span>
                </a>

                <div class="single-tour__layout">

                    <!-- Columna Izquierda: Información Principal -->
                    <div class="single-tour__main">
                        <!-- Imagen Destacada -->
                        <div class="single-tour__hero-img">
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="lazy">
                        </div>

                        <!-- Título del Tour -->
                        <h1 class="single-tour__title"><?php echo esc_html($title); ?></h1>

                        <!-- Badges de información -->
                        <div class="single-tour__badges">
                            <span class="single-tour__badge">
                                <i class="icon icon--location" aria-hidden="true"></i>
                                <?php echo esc_html($ubicacion); ?>
                            </span>
                            <span class="single-tour__badge">
                                <i class="icon icon--clock" aria-hidden="true"></i>
                                <?php echo esc_html($duracion); ?>
                            </span>
                            <span class="single-tour__badge">
                                <i class="icon icon--users" aria-hidden="true"></i>
                                <?php echo esc_html($capacidad); ?>
                            </span>
                            <span class="single-tour__badge">
                                <i class="icon icon--level" aria-hidden="true"></i>
                                Dificultad: <?php echo esc_html($dificultad); ?>
                            </span>
                        </div>

                        <!-- Descripción Corta -->
                        <?php if (!empty($excerpt)) : ?>
                            <p class="single-tour__description"><?php echo esc_html($excerpt); ?></p>
                        <?php endif; ?>

                        <!-- Lo mejor de este tour -->
                        <div class="single-tour__section">
                            <h2 class="single-tour__section-title">Lo mejor de este tour</h2>
                            <ul class="single-tour__highlights">
                                <?php foreach ($lo_mejor as $item) :
                                    $text = is_array($item) ? ($item['item_text'] ?? $item['item'] ?? '') : $item;
                                    if (empty($text)) continue;
                                ?>
                                    <li class="single-tour__highlight-item">
                                        <svg class="single-tour__check-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none">
                                            <path d="M13.3335 4L6.00016 11.3333L2.66683 8" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                        <span><?php echo esc_html($text); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Itinerario -->
                        <div class="single-tour__section">
                            <h2 class="single-tour__section-title">Itinerario</h2>
                            <div class="single-tour__timeline">
                                <?php foreach ($itinerario as $step) : ?>
                                    <div class="single-tour__timeline-item">
                                        <div class="single-tour__timeline-dot"></div>
                                        <div class="single-tour__timeline-content">
                                            <span class="single-tour__timeline-time"><?php echo esc_html($step['hora']); ?></span>
                                            <h3 class="single-tour__timeline-title"><?php echo esc_html($step['titulo']); ?></h3>
                                            <p class="single-tour__timeline-desc"><?php echo esc_html($step['descripcion']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Incluye / No incluye -->
                        <div class="single-tour__section">
                            <div class="single-tour__inclusions-grid">
                                <!-- Incluye -->
                                <div class="single-tour__box single-tour__box--includes">
                                    <h3 class="single-tour__box-title">Incluye</h3>
                                    <ul class="single-tour__box-list">
                                        <?php foreach ($incluye as $inc) :
                                            $inc_text = is_array($inc) ? ($inc['item_text'] ?? $inc['item'] ?? '') : $inc;
                                            if (empty($inc_text)) continue;
                                        ?>
                                            <li>
                                                <svg class="single-tour__icon-check" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none">
                                                    <path d="M13.3335 4L6.00016 11.3333L2.66683 8" stroke="#22C55E" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span><?php echo esc_html($inc_text); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <!-- No incluye -->
                                <div class="single-tour__box single-tour__box--excludes">
                                    <h3 class="single-tour__box-title">No incluye</h3>
                                    <ul class="single-tour__box-list">
                                        <?php foreach ($no_incluye as $no_inc) :
                                            $no_inc_text = is_array($no_inc) ? ($no_inc['item_text'] ?? $no_inc['item'] ?? '') : $no_inc;
                                            if (empty($no_inc_text)) continue;
                                        ?>
                                            <li>
                                                <svg class="single-tour__icon-cross" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none">
                                                    <path d="M12 4L4 12M4 4L12 12" stroke="#EF4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <span><?php echo esc_html($no_inc_text); ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Columna Derecha: Tarjeta de Reserva y Precios (Sticky Sidebar) -->
                    <div class="single-tour__sidebar">
                        <div class="single-tour__card">
                            <div class="single-tour__price-header">
                                <span class="single-tour__price-label">PRECIO POR PERSONA</span>
                                <div class="single-tour__price-amount">
                                    <?php echo $price_html; ?>
                                </div>
                                <span class="single-tour__price-meta"><?php echo esc_html($duracion . ' · ' . $ubicacion); ?></span>
                            </div>

                            <!-- Botón Reservar Online (WooCommerce / Acción Directa) -->
                            <div class="single-tour__actions">
                                <div class="single-tour__booking-form">
                                    <?php
                                    if ($is_variable) {
                                        woocommerce_variable_add_to_cart();
                                    } else {
                                        woocommerce_simple_add_to_cart();
                                    }
                                    ?>
                                </div>

                                <!-- Botón Reservar por WhatsApp -->
                                <?php
                                $wa_msg = urlencode("¡Hola! Quisiera información y reservar el tour: " . $title);
                                $wa_url = "https://wa.me/51992062921?text=" . $wa_msg;
                                ?>
                                <a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener" class="single-tour__btn single-tour__btn--whatsapp">
                                    <i class="icon icon--message-white" aria-hidden="true"></i>
                                    <span>Reservar por WhatsApp</span>
                                </a>

                                <!-- Botón Solicitar Cotización -->
                                <a href="<?php echo esc_url($wa_url); ?>" target="_blank" rel="noopener" class="single-tour__btn single-tour__btn--quote">
                                    Solicitar cotización
                                </a>
                            </div>

                            <!-- Notas de Confianza -->
                            <div class="single-tour__trust-notes">
                                <div class="single-tour__trust-item">
                                    <i class="icon icon--credit-card-orange" aria-hidden="true"></i>
                                    <span>Reserva con el 30% de adelanto vía Yape, Plin, transferencia o Mercado Pago.</span>
                                </div>
                                <div class="single-tour__trust-item">
                                    <i class="icon icon--shield-green" aria-hidden="true"></i>
                                    <span>Reprogramación gratuita hasta 48 h antes de la salida.</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Sección También te puede interesar (Tours Relacionados) -->
                <div class="single-tour__related">
                    <h2 class="single-tour__related-title">También te puede interesar</h2>
                    <div class="single-tour__related-grid">
                        <?php
                        $related_query = new WP_Query([
                            'post_type'      => 'product',
                            'posts_per_page' => 3,
                            'post_status'    => 'publish',
                            'post__not_in'   => [$product_id],
                            'orderby'        => 'rand',
                        ]);

                        if ($related_query->have_posts()) :
                            while ($related_query->have_posts()) : $related_query->the_post();
                                render_tour_card();
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

            </div>

        </section>
    </main>

<?php
endwhile;

get_footer();
