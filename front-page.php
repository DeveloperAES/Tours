<?php
/*
    Template name: home
*/

get_header();

// ACF Fields para la Home con fallbacks por defecto
$hero_badge          = function_exists('get_field') && get_field('hero_badge_text') ? get_field('hero_badge_text') : 'SELVA CENTRAL DEL PERÚ';
$hero_title          = function_exists('get_field') && get_field('hero_title') ? get_field('hero_title') : 'Vive la selva central como se debe: <span class="hero__title-highlight">bien guiado, sin apuros</span>';
$hero_subtitle       = function_exists('get_field') && get_field('hero_subtitle') ? get_field('hero_subtitle') : 'Full days y paquetes a La Merced, Oxapampa, Pozuzo, Río Tigre y Villa Rica. Transporte, hotel y guía incluidos, con itinerarios claros y reserva en minutos por WhatsApp.';
$hero_bg_image       = function_exists('get_field') ? get_field('hero_bg_image') : '';
$hero_video_url      = function_exists('get_field') ? get_field('hero_video_url') : '';
$hero_btn_prim_text  = function_exists('get_field') && get_field('hero_btn_primary_text') ? get_field('hero_btn_primary_text') : 'Ver tours y precios';
$hero_btn_prim_link  = function_exists('get_field') && get_field('hero_btn_primary_link') ? get_field('hero_btn_primary_link') : '#tours';
$hero_btn_sec_text   = function_exists('get_field') && get_field('hero_btn_secondary_text') ? get_field('hero_btn_secondary_text') : 'Hablar con un asesor';
$hero_btn_sec_link   = function_exists('get_field') && get_field('hero_btn_secondary_link') ? get_field('hero_btn_secondary_link') : 'https://wa.me/51900000000';
$hero_features       = function_exists('get_field') ? get_field('hero_features') : [];

// Sección Trust (Por qué viajar con nosotros)
$trust_eyebrow  = function_exists('get_field') && get_field('trust_eyebrow') ? get_field('trust_eyebrow') : 'POR QUÉ VIAJAR CON NOSOTROS';
$trust_title    = function_exists('get_field') && get_field('trust_title') ? get_field('trust_title') : 'Una agencia local en la que puedes confiar';
$trust_subtitle = function_exists('get_field') && get_field('trust_subtitle') ? get_field('trust_subtitle') : 'Operamos con permisos, guías oficiales y precios transparentes de principio a fin.';
$trust_cards    = function_exists('get_field') ? get_field('trust_cards') : [];

// Sección Categorías
$cat_sec_title    = function_exists('get_field') && get_field('categories_title') ? get_field('categories_title') : 'Elige por tipo de viaje';
$cat_sec_subtitle = function_exists('get_field') && get_field('categories_subtitle') ? get_field('categories_subtitle') : 'Categorizamos todo para que encuentres tu tour en segundos.';

// Sección Tours Destacados
$feat_tours_title    = function_exists('get_field') && get_field('featured_tours_title') ? get_field('featured_tours_title') : 'Tours más pedidos';
$feat_tours_subtitle = function_exists('get_field') && get_field('featured_tours_subtitle') ? get_field('featured_tours_subtitle') : 'Los favoritos de nuestros viajeros esta temporada.';
$feat_tours_link     = function_exists('get_field') && get_field('featured_tours_link_text') ? get_field('featured_tours_link_text') : 'Ver todos';
$feat_tours_custom   = function_exists('get_field') ? get_field('featured_tours_custom') : [];

// Sección Pasos (Reservar es simple)
$steps_eyebrow  = function_exists('get_field') && get_field('steps_eyebrow') ? get_field('steps_eyebrow') : 'ASÍ DE FÁCIL';
$steps_title    = function_exists('get_field') && get_field('steps_title') ? get_field('steps_title') : 'Reservar es simple';
$steps_subtitle = function_exists('get_field') && get_field('steps_subtitle') ? get_field('steps_subtitle') : 'Tres pasos, sin formularios eternos ni esperas: en minutos tienes tu cupo confirmado.';
$steps_cards    = function_exists('get_field') ? get_field('steps_cards') : [];
$steps_btn_text = function_exists('get_field') && get_field('steps_btn_text') ? get_field('steps_btn_text') : 'Empezar mi reserva';
$steps_btn_link = function_exists('get_field') && get_field('steps_btn_link') ? get_field('steps_btn_link') : '#';
?>

<main class="main-home">
    <section class="hero" <?php echo !empty($hero_bg_image) ? 'style="background-image: url(' . esc_url($hero_bg_image) . '); background-size: cover; background-position: center;"' : ''; ?>>
        <?php if (!empty($hero_video_url)) : ?>
            <video class="hero__video-bg" autoplay loop muted playsinline style="position: absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:0;">
                <source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
            </video>
        <?php endif; ?>
        <span class="linear-gradient"></span>
        <div class="hero__container">
            <div class="hero__content">
                <!-- Badge superior -->
                <div class="hero__badge">
                    <span class="hero__badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                            <path d="M6.41621 11.6667C4.29244 11.6732 2.5183 10.0506 2.33564 7.93464C2.15297 5.81874 3.62276 3.91606 5.71621 3.55841C9.04121 2.91675 9.91621 2.61341 11.0829 1.16675C11.6662 2.33341 12.2495 3.60508 12.2495 5.83341C12.2495 9.04175 9.46121 11.6667 6.41621 11.6667V11.6667" stroke="#FBF8F1" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M1.16699 12.25C1.16699 10.5 2.24616 9.12333 4.13033 8.75C5.54199 8.47 7.00033 7.58333 7.58366 7" stroke="#FBF8F1" stroke-width="1.16667" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    <span class="hero__badge-text"><?php echo esc_html($hero_badge); ?></span>
                </div>

                <!-- Título Principal -->
                <h1 class="hero__title">
                    <?php echo wp_kses_post($hero_title); ?>
                </h1>

                <!-- Subtítulo / Descripción -->
                <p class="hero__subtitle">
                    <?php echo esc_html($hero_subtitle); ?>
                </p>

                <!-- Botones de Acción -->
                <div class="hero__actions">
                    <a href="<?php echo esc_url($hero_btn_prim_link); ?>" class="hero__btn hero__btn--primary">
                        <span class="hero__btn-text"><?php echo esc_html($hero_btn_prim_text); ?></span>
                        <span class="hero__btn-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M3.33301 8H12.6663" stroke="#FFFBF4" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 3.33325L12.6667 7.99992L8 12.6666" stroke="#FFFBF4" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                    <a href="<?php echo esc_url($hero_btn_sec_link); ?>" class="hero__btn hero__btn--secondary" target="_blank" rel="noopener">
                        <span class="hero__btn-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <g clip-path="url(#clip0_10_27)">
                                    <path d="M1.99474 10.8947C2.09277 11.142 2.11459 11.4129 2.05741 11.6727L1.34741 13.866C1.30089 14.0922 1.37471 14.3263 1.54252 14.4849C1.71033 14.6435 1.94825 14.7039 2.17141 14.6447L4.44674 13.9794C4.69188 13.9307 4.94576 13.952 5.17941 14.0407C8.11841 15.4132 11.6187 14.4712 13.4719 11.8089C15.325 9.14672 14.9931 5.53708 12.6855 3.25749C10.3778 0.977908 6.76442 0.690071 4.12504 2.57559C1.48565 4.46111 0.586433 7.97268 1.99474 10.8947" stroke="#FBF8F1" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_10_27">
                                        <rect width="16" height="16" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </span>
                        <span class="hero__btn-text"><?php echo esc_html($hero_btn_sec_text); ?></span>
                    </a>
                </div>

                <!-- Puntos de confianza / Features -->
                <ul class="hero__features">
                    <?php if (!empty($hero_features) && is_array($hero_features)) : ?>
                        <?php foreach ($hero_features as $feat) : ?>
                            <li class="hero__feature">
                                <span class="hero__feature-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M7.68324 1.53009C7.74284 1.40969 7.86556 1.3335 7.99991 1.3335C8.13426 1.3335 8.25698 1.40969 8.31658 1.53009L9.85658 4.64943C10.0625 5.06619 10.46 5.35525 10.9199 5.42276L14.3639 5.92676C14.497 5.94605 14.6077 6.03925 14.6493 6.16716C14.6909 6.29508 14.6562 6.43552 14.5599 6.52943L12.0692 8.95476C11.7358 9.27969 11.5835 9.74783 11.6619 10.2068L12.2499 13.6334C12.2734 13.7665 12.2189 13.9013 12.1096 13.9808C12.0003 14.0602 11.8552 14.0703 11.7359 14.0068L8.65724 12.3881C8.24546 12.1719 7.7537 12.1719 7.34191 12.3881L4.26391 14.0068C4.14467 14.0699 3.99989 14.0596 3.89077 13.9802C3.78166 13.9009 3.72726 13.7663 3.75058 13.6334L4.33791 10.2074C4.41667 9.74827 4.26433 9.27977 3.93058 8.95476L1.43991 6.53009C1.34278 6.43628 1.30762 6.29532 1.34929 6.16689C1.39097 6.03845 1.50221 5.945 1.63591 5.92609L5.07924 5.42276C5.53972 5.35577 5.9378 5.06661 6.14391 4.64943L7.68324 1.53009Z" fill="#FCCF28" /></svg>
                                </span>
                                <span class="hero__feature-text"><?php echo esc_html($feat['text']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <li class="hero__feature">
                            <span class="hero__feature-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M7.68324 1.53009C7.74284 1.40969 7.86556 1.3335 7.99991 1.3335C8.13426 1.3335 8.25698 1.40969 8.31658 1.53009L9.85658 4.64943C10.0625 5.06619 10.46 5.35525 10.9199 5.42276L14.3639 5.92676C14.497 5.94605 14.6077 6.03925 14.6493 6.16716C14.6909 6.29508 14.6562 6.43552 14.5599 6.52943L12.0692 8.95476C11.7358 9.27969 11.5835 9.74783 11.6619 10.2068L12.2499 13.6334C12.2734 13.7665 12.2189 13.9013 12.1096 13.9808C12.0003 14.0602 11.8552 14.0703 11.7359 14.0068L8.65724 12.3881C8.24546 12.1719 7.7537 12.1719 7.34191 12.3881L4.26391 14.0068C4.14467 14.0699 3.99989 14.0596 3.89077 13.9802C3.78166 13.9009 3.72726 13.7663 3.75058 13.6334L4.33791 10.2074C4.41667 9.74827 4.26433 9.27977 3.93058 8.95476L1.43991 6.53009C1.34278 6.43628 1.30762 6.29532 1.34929 6.16689C1.39097 6.03845 1.50221 5.945 1.63591 5.92609L5.07924 5.42276C5.53972 5.35577 5.9378 5.06661 6.14391 4.64943L7.68324 1.53009Z" fill="#FCCF28" /></svg></span>
                            <span class="hero__feature-text">+1,200 viajeros atendidos</span>
                        </li>
                        <li class="hero__feature">
                            <span class="hero__feature-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M5.33301 7.99992C5.33301 9.47169 6.5279 10.6666 7.99967 10.6666C9.47145 10.6666 10.6663 9.47169 10.6663 7.99992C10.6663 6.52815 9.47145 5.33325 7.99967 5.33325C6.5279 5.33325 5.33301 6.52815 5.33301 7.99992V7.99992" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                            <span class="hero__feature-text">Salidas todo el año</span>
                        </li>
                        <li class="hero__feature">
                            <span class="hero__feature-icon"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M13.3337 8.66664C13.3337 12 11.0003 13.6666 8.22699 14.6333C8.08177 14.6825 7.92402 14.6802 7.78033 14.6266C5.00033 13.6666 2.66699 12 2.66699 8.66664V3.99997C2.66699 3.63203 2.96572 3.33331 3.33366 3.33331C4.66699 3.33331 6.33366 2.53331 7.49366 1.51997C7.78544 1.27069 8.21521 1.27069 8.50699 1.51997C9.67366 2.53997 11.3337 3.33331 12.667 3.33331C13.0349 3.33331 13.3337 3.63203 13.3337 3.99997V8.66664" stroke="#6CBD2E" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" /></svg></span>
                            <span class="hero__feature-text">Transporte y guías autorizados</span>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- Sección Tours Completa (Confianza, Tipos de Viaje y Tours más Pedidos) -->
    <section class="tours-section">
        <div class="tours-section__container">

            <!-- 1. Bloque: Por qué viajar con nosotros (Confianza) -->
            <div class="tours-section__trust">
                <div class="tours-section__trust-header">
                    <span class="tours-section__trust-eyebrow"><?php echo esc_html($trust_eyebrow); ?></span>
                    <h2 class="tours-section__trust-title"><?php echo esc_html($trust_title); ?></h2>
                    <p class="tours-section__trust-subtitle"><?php echo esc_html($trust_subtitle); ?></p>
                </div>

                <div class="tours-section__trust-grid">
                    <?php if (!empty($trust_cards) && is_array($trust_cards)) : ?>
                        <?php foreach ($trust_cards as $card) : 
                            $icon_class = !empty($card['icon']) ? 'icon--' . esc_attr($card['icon']) : 'icon--shield';
                        ?>
                            <div class="tours-section__trust-card">
                                <div class="tours-section__trust-icon-box">
                                    <i class="icon <?php echo esc_attr($icon_class); ?>" aria-hidden="true"></i>
                                </div>
                                <h3 class="tours-section__trust-card-title"><?php echo esc_html($card['title']); ?></h3>
                                <p class="tours-section__trust-card-text"><?php echo esc_html($card['text']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <!-- Tarjetas de confianza por defecto -->
                        <div class="tours-section__trust-card">
                            <div class="tours-section__trust-icon-box"><i class="icon icon--shield" aria-hidden="true"></i></div>
                            <h3 class="tours-section__trust-card-title">Agencia formal</h3>
                            <p class="tours-section__trust-card-text">Movilidad autorizada, guías oficiales y seguro de viaje en todos los tours.</p>
                        </div>
                        <div class="tours-section__trust-card">
                            <div class="tours-section__trust-icon-box"><i class="icon icon--credit-card" aria-hidden="true"></i></div>
                            <h3 class="tours-section__trust-card-title">Precios claros</h3>
                            <p class="tours-section__trust-card-text">Ves qué incluye y qué no antes de reservar. Sin costos escondidos.</p>
                        </div>
                        <div class="tours-section__trust-card">
                            <div class="tours-section__trust-icon-box"><i class="icon icon--message" aria-hidden="true"></i></div>
                            <h3 class="tours-section__trust-card-title">Atención directa</h3>
                            <p class="tours-section__trust-card-text">Hablas con un asesor real por WhatsApp, no con un formulario.</p>
                        </div>
                        <div class="tours-section__trust-card">
                            <div class="tours-section__trust-icon-box"><i class="icon icon--compass" aria-hidden="true"></i></div>
                            <h3 class="tours-section__trust-card-title">Guías locales</h3>
                            <p class="tours-section__trust-card-text">Nacidos en la selva central: conocen las rutas, la gente y los mejores tiempos.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 2. Bloque: Elige por tipo de viaje (Categorías) -->
            <div class="tours-section__categories">
                <div class="tours-section__categories-header">
                    <h2 class="tours-section__categories-title"><?php echo esc_html($cat_sec_title); ?></h2>
                    <p class="tours-section__categories-subtitle"><?php echo esc_html($cat_sec_subtitle); ?></p>
                </div>

                <div class="tours-section__categories-slider splide" id="categories-splide" aria-label="Categorías de viaje">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <?php
                            $default_cat_id = get_option('default_product_cat');
                            $all_categories = get_terms([
                                'taxonomy'   => 'product_cat',
                                'hide_empty' => false,
                                'exclude'    => [$default_cat_id],
                            ]);

                            $categories = [];
                            if (!empty($all_categories) && !is_wp_error($all_categories)) {
                                foreach ($all_categories as $cat_item) {
                                    if (!in_array(strtolower($cat_item->slug), ['uncategorized', 'sin-categorizar'])) {
                                        $categories[] = $cat_item;
                                    }
                                }
                            }

                            if (!empty($categories)) :
                                foreach ($categories as $cat) :
                                    $term_id   = $cat->term_id;
                                    $cat_name  = $cat->name;
                                    $cat_link  = get_term_link($cat);
                                    $cat_desc  = !empty($cat->description) ? $cat->description : 'Rutas y experiencias únicas en ' . $cat_name . '.';
                                    
                                    $bg_image = function_exists('get_field') ? get_field('imagen_fondo_categoria', 'product_cat_' . $term_id) : '';
                                    if (empty($bg_image)) {
                                        $thumbnail_id = get_term_meta($term_id, 'thumbnail_id', true);
                                        if ($thumbnail_id) {
                                            $bg_image = wp_get_attachment_url($thumbnail_id);
                                        }
                                    }
                                    if (empty($bg_image)) {
                                        $bg_image = get_template_directory_uri() . '/images/categories/full-day.jpg';
                                    }
                                    ?>
                                    <li class="splide__slide">
                                        <a href="<?php echo esc_url($cat_link); ?>" class="tours-section__category-card">
                                            <img src="<?php echo esc_url($bg_image); ?>" alt="<?php echo esc_attr($cat_name); ?>" class="tours-section__category-bg" loading="lazy">
                                            <div class="tours-section__category-overlay"></div>
                                            <div class="tours-section__category-content">
                                                <h3 class="tours-section__category-card-title"><?php echo esc_html($cat_name); ?></h3>
                                                <p class="tours-section__category-card-desc"><?php echo esc_html($cat_desc); ?></p>
                                                <span class="tours-section__category-card-link">
                                                    Ver tours
                                                    <i class="icon icon--arrow-right" aria-hidden="true"></i>
                                                </span>
                                            </div>
                                        </a>
                                    </li>
                                <?php endforeach;
                            else : ?>
                                <li class="splide__slide">
                                    <a href="#" class="tours-section__category-card">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/categories/full-day.jpg" alt="Full Day" class="tours-section__category-bg" loading="lazy">
                                        <div class="tours-section__category-overlay"></div>
                                        <div class="tours-section__category-content">
                                            <h3 class="tours-section__category-card-title">Full Day</h3>
                                            <p class="tours-section__category-card-desc">Salidas de un solo día, ideales para fin de semana.</p>
                                            <span class="tours-section__category-card-link">Ver tours <i class="icon icon--arrow-right"></i></span>
                                        </div>
                                    </a>
                                </li>
                                <li class="splide__slide">
                                    <a href="#" class="tours-section__category-card">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/categories/paquetes.jpg" alt="Paquetes 2D / 3D" class="tours-section__category-bg" loading="lazy">
                                        <div class="tours-section__category-overlay"></div>
                                        <div class="tours-section__category-content">
                                            <h3 class="tours-section__category-card-title">Paquetes 2D / 3D</h3>
                                            <p class="tours-section__category-card-desc">Varios días con transporte, hotel y comidas incluidas.</p>
                                            <span class="tours-section__category-card-link">Ver tours <i class="icon icon--arrow-right"></i></span>
                                        </div>
                                    </a>
                                </li>
                                <li class="splide__slide">
                                    <a href="#" class="tours-section__category-card">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/categories/aventura.jpg" alt="Aventura" class="tours-section__category-bg" loading="lazy">
                                        <div class="tours-section__category-overlay"></div>
                                        <div class="tours-section__category-content">
                                            <h3 class="tours-section__category-card-title">Aventura</h3>
                                            <p class="tours-section__category-card-desc">Cataratas, canotaje, tirolesa y caminatas de selva.</p>
                                            <span class="tours-section__category-card-link">Ver tours <i class="icon icon--arrow-right"></i></span>
                                        </div>
                                    </a>
                                </li>
                                <li class="splide__slide">
                                    <a href="#" class="tours-section__category-card">
                                        <img src="<?php echo get_template_directory_uri(); ?>/images/categories/familiar.jpg" alt="Familiar" class="tours-section__category-bg" loading="lazy">
                                        <div class="tours-section__category-overlay"></div>
                                        <div class="tours-section__category-content">
                                            <h3 class="tours-section__category-card-title">Familiar</h3>
                                            <p class="tours-section__category-card-desc">Rutas tranquilas y seguras para ir con niños.</p>
                                            <span class="tours-section__category-card-link">Ver tours <i class="icon icon--arrow-right"></i></span>
                                        </div>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 3. Bloque: Tours más pedidos -->
            <div class="tours-section__featured">
                <div class="tours-section__header">
                    <div class="tours-section__titles">
                        <h2 class="tours-section__title"><?php echo esc_html($feat_tours_title); ?></h2>
                        <p class="tours-section__subtitle"><?php echo esc_html($feat_tours_subtitle); ?></p>
                    </div>
                    <?php
                    $shop_page_url = function_exists('wc_get_page_id') && wc_get_page_id('shop') > 0 ? get_permalink(wc_get_page_id('shop')) : home_url('/tours');
                    ?>
                    <a href="<?php echo esc_url($shop_page_url); ?>" class="tours-section__link-all"><?php echo esc_html($feat_tours_link); ?></a>
                </div>

                <div class="tours-section__grid">
                    <?php
                    $args = [
                        'post_type'   => 'product',
                        'post_status' => 'publish',
                    ];

                    if (!empty($feat_tours_custom)) {
                        $args['post__in'] = $feat_tours_custom;
                        $args['orderby']  = 'post__in';
                    } else {
                        $args['posts_per_page'] = 4;
                        $args['orderby']        = 'date';
                        $args['order']          = 'DESC';
                    }

                    $tours_query = new WP_Query($args);

                    if ($tours_query->have_posts()) :
                        while ($tours_query->have_posts()) : $tours_query->the_post();
                            render_tour_card();
                        endwhile;
                        wp_reset_postdata();
                    else : ?>
                        <p class="tours-section__empty">No hay tours disponibles en este momento.</p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

    <!-- Sección Pasos de Reserva (Reservar es simple) -->
    <section class="steps-section">
        <div class="steps-section__container">
            <div class="steps-section__header">
                <span class="steps-section__eyebrow"><?php echo esc_html($steps_eyebrow); ?></span>
                <h2 class="steps-section__title"><?php echo esc_html($steps_title); ?></h2>
                <p class="steps-section__subtitle"><?php echo esc_html($steps_subtitle); ?></p>
            </div>

            <div class="steps-section__grid">
                <?php if (!empty($steps_cards) && is_array($steps_cards)) : ?>
                    <?php foreach ($steps_cards as $stp) : 
                        $icon_cls = !empty($stp['icon']) ? 'icon--' . esc_attr($stp['icon']) : 'icon--compass';
                    ?>
                        <div class="steps-section__card">
                            <div class="steps-section__icon-box">
                                <i class="icon <?php echo esc_attr($icon_cls); ?>" aria-hidden="true"></i>
                            </div>
                            <span class="steps-section__step-tag"><?php echo esc_html($stp['step_tag']); ?></span>
                            <h3 class="steps-section__card-title"><?php echo esc_html($stp['title']); ?></h3>
                            <p class="steps-section__card-text"><?php echo esc_html($stp['text']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Pasos por defecto -->
                    <div class="steps-section__card">
                        <div class="steps-section__icon-box"><i class="icon icon--compass" aria-hidden="true"></i></div>
                        <span class="steps-section__step-tag">PASO 01</span>
                        <h3 class="steps-section__card-title">Elige tu tour y fecha</h3>
                        <p class="steps-section__card-text">Compara precios, duración y qué incluye. El calendario te muestra la disponibilidad.</p>
                    </div>
                    <div class="steps-section__card">
                        <div class="steps-section__icon-box"><i class="icon icon--message" aria-hidden="true"></i></div>
                        <span class="steps-section__step-tag">PASO 02</span>
                        <h3 class="steps-section__card-title">Confirma tus datos</h3>
                        <p class="steps-section__card-text">Nos escribes por WhatsApp o completas la reserva online: cupos y recojo al instante.</p>
                    </div>
                    <div class="steps-section__card">
                        <div class="steps-section__icon-box"><i class="icon icon--credit-card" aria-hidden="true"></i></div>
                        <span class="steps-section__step-tag">PASO 03</span>
                        <h3 class="steps-section__card-title">Paga el 30% y viaja</h3>
                        <p class="steps-section__card-text">Adelanto por Mercado Pago, Yape o transferencia. Recibes tu voucher al toque.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="steps-section__action">
                <a href="<?php echo esc_url($steps_btn_link); ?>" class="steps-section__btn">
                    <span><?php echo esc_html($steps_btn_text); ?></span>
                    <i class="icon icon--arrow-right-white" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Sección de Reseñas Verificadas (Template Part desde Opciones del Sitio) -->
    <?php get_template_part('template-parts/section', 'reviews'); ?>

    <!-- Sección Banner CTA (Template Part desde Opciones del Sitio) -->
    <?php get_template_part('template-parts/section', 'cta'); ?>
</main>

<?php get_footer(); ?>