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
    $image_url = get_the_post_thumbnail_url($product_id, 'full') ?: wc_placeholder_img_src('full');
    $excerpt = $product->get_short_description() ?: get_the_excerpt();

    // Información del precio
    $is_variable = $product->is_type('variable');
    $currency_symbol = get_woocommerce_currency_symbol();
    $price_html = $product->get_price_html();
    $min_price = $is_variable ? $product->get_variation_price('min') : $product->get_price();

    // Campos ACF / Meta
    $ubicacion = function_exists('get_field') ? get_field('ubicacion_corta', $product_id) : '';
    if (empty($ubicacion)) {
        $terms = get_the_terms($product_id, 'product_cat');
        $ubicacion = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Pozuzo';
    }

    $duracion = function_exists('get_field') ? get_field('duracion_texto', $product_id) : '1 día';
    $capacidad = function_exists('get_field') ? get_field('capacidad_texto', $product_id) : '2 a 18 personas';
    $dificultad = function_exists('get_field') ? get_field('dificultad', $product_id) : 'Fácil';

    // Lo mejor del tour (ACF o fallback)
    $lo_mejor = function_exists('get_field') ? get_field('lo_mejor_del_tour', $product_id) : [];
    if (empty($lo_mejor)) {
        $lo_mejor = [
            ['item' => 'Puente colgante Emperador Guillermo I'],
            ['item' => 'Iglesia San José de Pozuzo'],
            ['item' => 'Museo Schafferer'],
            ['item' => 'Delicias colonas: strudel y embutidos'],
        ];
    }

    // Itinerario (ACF o fallback)
    $itinerario = function_exists('get_field') ? get_field('itinerario', $product_id) : [];
    if (empty($itinerario)) {
        $itinerario = [
            ['hora' => '05:30', 'titulo' => 'Salida', 'descripcion' => 'Partimos desde Oxapampa rumbo a Pozuzo.'],
            ['hora' => '09:00', 'titulo' => 'Puentes y mirador', 'descripcion' => 'Paradas fotográficas en la carretera del cañón.'],
            ['hora' => '11:00', 'titulo' => 'Pozuzo', 'descripcion' => 'Museo, iglesia y centro poblado.'],
            ['hora' => '17:00', 'titulo' => 'Retorno', 'descripcion' => 'Regreso a Oxapampa.'],
        ];
    }

    // Incluye / No incluye (ACF o fallback)
    $incluye = function_exists('get_field') ? get_field('lo_que_incluye', $product_id) : [];
    if (empty($incluye)) {
        $incluye = ['Movilidad turística', 'Guía oficial', 'Ingresos', 'Seguro de viaje'];
    }

    $no_incluye = function_exists('get_field') ? get_field('no_incluye', $product_id) : [];
    if (empty($no_incluye)) {
        $no_incluye = ['Almuerzo', 'Bebidas', 'Propinas'];
    }
?>

<main class="single-tour-page">
    <div class="single-tour__container">
        
        <!-- Botón de regreso -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="single-tour__back">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Volver a tours</span>
        </a>

        <div class="single-tour__layout">
            
            <!-- Columna Izquierda: Información Principal -->
            <div class="single-tour__main">
                <!-- Imagen Destacada -->
                <div class="single-tour__hero-img">
                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>">
                </div>

                <!-- Título -->
                <h1 class="single-tour__title"><?php echo esc_html($title); ?></h1>

                <!-- Badges de información -->
                <div class="single-tour__badges">
                    <span class="single-tour__badge">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M7 12.25C9.9 12.25 11.67 9.33 11.67 6.42C11.67 3.84 9.58 1.75 7 1.75C4.42 1.75 2.33 3.84 2.33 6.42C2.33 9.33 4.1 12.25 7 12.25Z"/><circle cx="7" cy="6.4" r="1.5"/></svg>
                        <?php echo esc_html($ubicacion); ?>
                    </span>
                    <span class="single-tour__badge">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="7" cy="7" r="5.83"/><polyline points="7 3.5 7 7 9.33 8.16"/></svg>
                        <?php echo esc_html($duracion); ?>
                    </span>
                    <span class="single-tour__badge">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M9.9 12.25V11.08C9.9 9.8 8.87 8.75 7.58 8.75H3.5C2.21 8.75 1.17 9.8 1.17 11.08V12.25"/><circle cx="5.54" cy="4.08" r="2.33"/></svg>
                        <?php echo esc_html($capacidad); ?>
                    </span>
                    <span class="single-tour__badge">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M1.17 12.25L7 1.75L12.83 12.25H1.17Z"/></svg>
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
                            $text = is_array($item) ? ($item['item'] ?? '') : $item;
                            if (empty($text)) continue;
                        ?>
                            <li class="single-tour__highlight-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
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
                                <?php foreach ($incluye as $inc) : ?>
                                    <li>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        <span><?php echo esc_html(is_array($inc) ? $inc['item'] : $inc); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- No incluye -->
                        <div class="single-tour__box single-tour__box--excludes">
                            <h3 class="single-tour__box-title">No incluye</h3>
                            <ul class="single-tour__box-list">
                                <?php foreach ($no_incluye as $no_inc) : ?>
                                    <li>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                        <span><?php echo esc_html(is_array($no_inc) ? $no_inc['item'] : $no_inc); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Columna Derecha: Tarjeta de Reserva y Precios (WooCommerce Integration) -->
            <div class="single-tour__sidebar">
                <div class="single-tour__card">
                    <div class="single-tour__price-header">
                        <span class="single-tour__price-label">PRECIO POR PERSONA</span>
                        <div class="single-tour__price-amount">
                            <?php echo $price_html; ?>
                        </div>
                        <span class="single-tour__price-meta"><?php echo esc_html($duracion . ' · ' . $ubicacion); ?></span>
                    </div>

                    <!-- Formulario de WooCommerce (Maneja Simple y Variable) -->
                    <div class="single-tour__booking-form">
                        <?php
                        if ($is_variable) {
                            // Formulario nativo de producto variable
                            woocommerce_variable_add_to_cart();
                        } else {
                            // Formulario nativo de producto simple
                            woocommerce_simple_add_to_cart();
                        }
                        ?>
                    </div>

                    <!-- Botón secundario de WhatsApp -->
                    <?php
                    $wa_msg = urlencode("¡Hola! Quisiera información y reservar el tour: " . $title);
                    $wa_url = "https://wa.me/51900000000?text=" . $wa_msg; // Reemplazar con el número real de la agencia
                    ?>
                    <a href="<?php echo esc_url($wa_url); ?>" target="_blank" class="single-tour__btn single-tour__btn--whatsapp">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                        </svg>
                        <span>Reservar por WhatsApp</span>
                    </a>

                    <!-- Botón de Solicitar Cotización -->
                    <a href="<?php echo esc_url($wa_url); ?>" target="_blank" class="single-tour__btn single-tour__btn--quote">
                        Solicitar cotización
                    </a>

                    <!-- Notas de Confianza -->
                    <div class="single-tour__trust-notes">
                        <div class="single-tour__trust-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#F26900" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                            <span>Reserva con el 30% de adelanto vía Yape, Plin, transferencia o Mercado Pago.</span>
                        </div>
                        <div class="single-tour__trust-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            <span>Reprogramación gratuita hasta 48 h antes de la salida.</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>

<?php
endwhile;

get_footer();
