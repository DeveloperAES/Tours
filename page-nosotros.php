<?php
/*
    Template Name: Nosotros
*/

get_header();

// ACF Fields con fallbacks por defecto
$hero_title    = function_exists('get_field') && get_field('nosotros_hero_title') ? get_field('nosotros_hero_title') : 'Somos de la selva central y la mostramos como nadie';
$hero_subtitle = function_exists('get_field') && get_field('nosotros_hero_subtitle') ? get_field('nosotros_hero_subtitle') : 'Experiencias Arawak nace en La Merced con una idea simple: que viajar por Chanchamayo, Oxapampa y Pozuzo sea claro, seguro y memorable, sin letras chiquitas.';
$hero_bg       = function_exists('get_field') ? get_field('nosotros_hero_bg_image') : '';

$story_title = function_exists('get_field') && get_field('story_title') ? get_field('story_title') : 'Nuestra historia';
$story_p1    = function_exists('get_field') && get_field('story_p1') ? get_field('story_p1') : 'Empezamos guiando a amigos y familiares por las cataratas y ríos que conocemos desde niños. Hoy operamos salidas semanales para viajeros de todo el Perú, con transporte propio, guías oficiales y aliados locales en cada destino.';
$story_p2    = function_exists('get_field') && get_field('story_p2') ? get_field('story_p2') : 'Creemos que un buen tour se nota en los detalles: puntualidad, un itinerario que se cumple, un guía que responde preguntas y precios que se explican solos.';
$story_stats = function_exists('get_field') ? get_field('story_stats') : [];
$story_cards = function_exists('get_field') ? get_field('story_cards') : [];

$cta_title     = function_exists('get_field') && get_field('about_cta_title') ? get_field('about_cta_title') : '¿Listo para conocer la selva central?';
$cta_btn1_text = function_exists('get_field') && get_field('about_cta_btn1_text') ? get_field('about_cta_btn1_text') : 'Ver tours';
$cta_btn1_link = function_exists('get_field') && get_field('about_cta_btn1_link') ? get_field('about_cta_btn1_link') : home_url('/tours');
$cta_btn2_text = function_exists('get_field') && get_field('about_cta_btn2_text') ? get_field('about_cta_btn2_text') : 'WhatsApp';
$cta_btn2_link = function_exists('get_field') && get_field('about_cta_btn2_link') ? get_field('about_cta_btn2_link') : 'https://wa.me/51900000000';
?>

<main class="main-nosotros">
    <!-- 1. HERO NOSOTROS (REUTILIZABLE VIA @mixin page-hero) -->
    <section class="about-hero" <?php echo !empty($hero_bg) ? 'style="background-image: url(' . esc_url($hero_bg) . '); background-size: cover; background-position: center;"' : ''; ?>>
        <div class="about-hero__container">
            <div class="about-hero__content">
                <h1 class="about-hero__title"><?php echo esc_html($hero_title); ?></h1>
                <p class="about-hero__subtitle"><?php echo esc_html($hero_subtitle); ?></p>
            </div>
        </div>
    </section>

    <!-- 2. NUESTRA HISTORIA Y VALORES -->
    <section class="about-story">
        <div class="about-story__container">

            <!-- Columna Izquierda: Historia y Estadísticas -->
            <div class="about-story__content">
                <h2 class="about-story__title"><?php echo esc_html($story_title); ?></h2>
                <p class="about-story__text"><?php echo esc_html($story_p1); ?></p>
                <p class="about-story__text"><?php echo esc_html($story_p2); ?></p>

                <div class="about-story__stats">
                    <?php if (!empty($story_stats) && is_array($story_stats)) : ?>
                        <?php foreach ($story_stats as $st) : ?>
                            <div class="about-story__stat-card">
                                <span class="about-story__stat-number"><?php echo esc_html($st['number']); ?></span>
                                <span class="about-story__stat-label"><?php echo esc_html($st['label']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <!-- Estadísticas por defecto -->
                        <div class="about-story__stat-card">
                            <span class="about-story__stat-number">+1,200</span>
                            <span class="about-story__stat-label">VIAJEROS</span>
                        </div>
                        <div class="about-story__stat-card">
                            <span class="about-story__stat-number">6</span>
                            <span class="about-story__stat-label">DESTINOS</span>
                        </div>
                        <div class="about-story__stat-card">
                            <span class="about-story__stat-number">4.9★</span>
                            <span class="about-story__stat-label">VALORACIÓN</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Columna Derecha: Tarjetas de Valores (2x2) -->
            <div class="about-story__grid">
                <?php if (!empty($story_cards) && is_array($story_cards)) : ?>
                    <?php foreach ($story_cards as $card) : 
                        $icon_cls = !empty($card['icon']) ? 'icon--' . esc_attr($card['icon']) : 'icon--shield';
                    ?>
                        <div class="about-story__card">
                            <div class="about-story__card-icon">
                                <i class="icon <?php echo esc_attr($icon_cls); ?>" aria-hidden="true"></i>
                            </div>
                            <h3 class="about-story__card-title"><?php echo esc_html($card['title']); ?></h3>
                            <p class="about-story__card-text"><?php echo esc_html($card['text']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Tarjetas por defecto -->
                    <div class="about-story__card">
                        <div class="about-story__card-icon">
                            <i class="icon icon--leaf" aria-hidden="true"></i>
                        </div>
                        <h3 class="about-story__card-title">Turismo responsable</h3>
                        <p class="about-story__card-text">Trabajamos con hospedajes, restaurantes y transportistas de la zona.</p>
                    </div>

                    <div class="about-story__card">
                        <div class="about-story__card-icon">
                            <i class="icon icon--shield" aria-hidden="true"></i>
                        </div>
                        <h3 class="about-story__card-title">Seguridad primero</h3>
                        <p class="about-story__card-text">Unidades autorizadas, seguro de viaje y protocolos en cada actividad.</p>
                    </div>

                    <div class="about-story__card">
                        <div class="about-story__card-icon">
                            <i class="icon icon--users" aria-hidden="true"></i>
                        </div>
                        <h3 class="about-story__card-title">Grupos pequeños</h3>
                        <p class="about-story__card-text">Atención personalizada para que nadie se quede atrás en la ruta.</p>
                    </div>

                    <div class="about-story__card">
                        <div class="about-story__card-icon">
                            <i class="icon icon--heart" aria-hidden="true"></i>
                        </div>
                        <h3 class="about-story__card-title">Hecho con cariño</h3>
                        <p class="about-story__card-text">Diseñamos itinerarios que nosotros mismos disfrutaríamos en familia.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </section>

    <!-- 3. BANNER CTA BOTTOM NOSOTROS -->
    <section class="about-bottom-cta">
        <div class="about-bottom-cta__card">
            <h2 class="about-bottom-cta__title"><?php echo esc_html($cta_title); ?></h2>
            <div class="about-bottom-cta__actions">
                <a href="<?php echo esc_url($cta_btn1_link); ?>" class="about-bottom-cta__btn-primary">
                    <span><?php echo esc_html($cta_btn1_text); ?></span>
                </a>
                <a href="<?php echo esc_url($cta_btn2_link); ?>" class="about-bottom-cta__btn-secondary" target="_blank" rel="noopener">
                    <i class="icon icon--message" aria-hidden="true"></i>
                    <span><?php echo esc_html($cta_btn2_text); ?></span>
                </a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
