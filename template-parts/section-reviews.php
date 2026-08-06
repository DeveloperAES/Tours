<?php
/**
 * Template Part: Sección de Reseñas Verificadas (Cargado desde Opciones Globales del Sitio)
 */

$eyebrow  = function_exists('get_field') && get_field('reviews_eyebrow', 'option') ? get_field('reviews_eyebrow', 'option') : 'RESEÑAS VERIFICADAS';
$title    = function_exists('get_field') && get_field('reviews_title', 'option') ? get_field('reviews_title', 'option') : 'Lo que dicen nuestros viajeros';
$subtitle = function_exists('get_field') && get_field('reviews_subtitle', 'option') ? get_field('reviews_subtitle', 'option') : '4.9 / 5 de calificación promedio en más de 1,200 viajeros atendidos.';
$reviews  = function_exists('get_field') ? get_field('reviews_items', 'option') : [];
?>
<section class="reviews-section">
    <div class="reviews-section__container">
        <div class="reviews-section__header">
            <span class="reviews-section__eyebrow"><?php echo esc_html($eyebrow); ?></span>
            <h2 class="reviews-section__title"><?php echo esc_html($title); ?></h2>
            <p class="reviews-section__subtitle"><?php echo esc_html($subtitle); ?></p>
        </div>

        <div class="reviews-section__slider splide" id="reviews-splide" aria-label="Reseñas de viajeros">
            <div class="splide__track">
                <ul class="splide__list">

                    <?php if (!empty($reviews) && is_array($reviews)) : ?>
                        <?php foreach ($reviews as $rev) : 
                            $stars       = isset($rev['stars']) ? intval($rev['stars']) : 5;
                            $star_string = str_repeat('★', max(1, min(5, $stars)));
                            $quote       = !empty($rev['quote']) ? $rev['quote'] : '';
                            $name        = !empty($rev['name']) ? $rev['name'] : 'Viajero';
                            $avatar_text = !empty($rev['avatar_text']) ? $rev['avatar_text'] : mb_substr($name, 0, 2);
                            $location    = !empty($rev['location']) ? $rev['location'] : '';
                        ?>
                            <li class="splide__slide">
                                <div class="reviews-section__card">
                                    <div class="reviews-section__stars" aria-label="<?php echo esc_attr($stars); ?> estrellas">
                                        <?php echo esc_html($star_string); ?>
                                    </div>
                                    <p class="reviews-section__quote"><?php echo esc_html($quote); ?></p>
                                    <div class="reviews-section__author">
                                        <div class="reviews-section__avatar"><?php echo esc_html($avatar_text); ?></div>
                                        <div class="reviews-section__info">
                                            <h4 class="reviews-section__name"><?php echo esc_html($name); ?></h4>
                                            <?php if ($location) : ?>
                                                <span class="reviews-section__location"><?php echo esc_html($location); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <!-- Reseñas por defecto si aún no se han configurado en Opciones del Sitio -->
                        <li class="splide__slide">
                            <div class="reviews-section__card">
                                <div class="reviews-section__stars" aria-label="5 estrellas">★★★★★</div>
                                <p class="reviews-section__quote">"Todo puntual y muy bien organizado. Oxapampa y Pozuzo en un fin de semana, sin estrés."</p>
                                <div class="reviews-section__author">
                                    <div class="reviews-section__avatar">KR</div>
                                    <div class="reviews-section__info">
                                        <h4 class="reviews-section__name">Karla Ramírez</h4>
                                        <span class="reviews-section__location">Lima &middot; Paquete 2D/1N</span>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="splide__slide">
                            <div class="reviews-section__card">
                                <div class="reviews-section__stars" aria-label="5 estrellas">★★★★★</div>
                                <p class="reviews-section__quote">"El Río Tigre fue lo mejor del viaje. El guía nos cuidó todo el tiempo, ideal con niños."</p>
                                <div class="reviews-section__author">
                                    <div class="reviews-section__avatar">DB</div>
                                    <div class="reviews-section__info">
                                        <h4 class="reviews-section__name">Diego Bustamante</h4>
                                        <span class="reviews-section__location">Huancayo &middot; Río Tigre</span>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="splide__slide">
                            <div class="reviews-section__card">
                                <div class="reviews-section__stars" aria-label="5 estrellas">★★★★★</div>
                                <p class="reviews-section__quote">"Reservé por WhatsApp en 5 minutos y me mandaron el itinerario completo. Recomendadísimos."</p>
                                <div class="reviews-section__author">
                                    <div class="reviews-section__avatar">AT</div>
                                    <div class="reviews-section__info">
                                        <h4 class="reviews-section__name">Ana Torres</h4>
                                        <span class="reviews-section__location">Trujillo &middot; Full Day Pozuzo</span>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>

            <!-- Botones de Navegación del Slider -->
            <div class="splide__arrows reviews-section__arrows">
                <button class="splide__arrow splide__arrow--prev reviews-section__arrow" type="button" aria-label="Anterior">
                    <i class="icon icon--arrow-right" style="transform: rotate(180deg);" aria-hidden="true"></i>
                </button>
                <button class="splide__arrow splide__arrow--next reviews-section__arrow" type="button" aria-label="Siguiente">
                    <i class="icon icon--arrow-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</section>
