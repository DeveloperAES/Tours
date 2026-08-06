<?php
/*
    Template Name: Contacto
*/

get_header();

// ACF Fields con fallbacks por defecto
$hero_title    = function_exists('get_field') && get_field('contacto_hero_title') ? get_field('contacto_hero_title') : 'Reserva tu experiencia';
$hero_subtitle = function_exists('get_field') && get_field('contacto_hero_subtitle') ? get_field('contacto_hero_subtitle') : 'Completa tus datos y te llevamos directo al chat con un asesor, con toda tu solicitud ya escrita. Atendemos de lunes a domingo.';
$hero_bg       = function_exists('get_field') ? get_field('contacto_hero_bg_image') : '';

$form_shortcode = function_exists('get_field') ? get_field('contacto_form_shortcode') : '';

$wa_phone     = function_exists('get_field') && get_field('contacto_whatsapp') ? get_field('contacto_whatsapp') : '+51 992 062 921';
$email        = function_exists('get_field') && get_field('contacto_email') ? get_field('contacto_email') : 'reservas@experienciasarawak.com';
$address      = function_exists('get_field') && get_field('contacto_address') ? get_field('contacto_address') : 'La Merced, Chanchamayo – Junín';
$hours        = function_exists('get_field') && get_field('contacto_hours') ? get_field('contacto_hours') : 'Lunes a domingo, 8:00 – 20:00';
$payment_text = function_exists('get_field') && get_field('contacto_payment_text') ? get_field('contacto_payment_text') : 'Yape, Plin, transferencia bancaria, Mercado Pago y efectivo en oficina. Tu reserva se confirma con el 30% de adelanto y recibes tu voucher digital.';
?>

<main class="main-contacto">
    <!-- 1. HERO CONTACTO (REUTILIZABLE VIA @mixin page-hero) -->
    <section class="contact-hero" <?php echo !empty($hero_bg) ? 'style="background-image: url(' . esc_url($hero_bg) . '); background-size: cover; background-position: center;"' : ''; ?>>
        <div class="contact-hero__container">
            <div class="contact-hero__content">
                <h1 class="contact-hero__title"><?php echo esc_html($hero_title); ?></h1>
                <p class="contact-hero__subtitle"><?php echo esc_html($hero_subtitle); ?></p>
            </div>
        </div>
    </section>

    <!-- 2. SECCIÓN DE FORMULARIO Y CANALES DIRECTOS -->
    <section class="contact-main">
        <div class="contact-main__container">

            <!-- Columna Izquierda: Formulario (Estructura lista para Plugin o WhatsApp Directo) -->
            <div class="contact-form-box">
                <?php if (!empty($form_shortcode)) : ?>
                    <?php echo do_shortcode($form_shortcode); ?>
                <?php else : ?>
                    <!-- Formulario visual preparado a la espera del plugin definitivo -->
                    <form action="#" method="post" onsubmit="event.preventDefault();">
                        <div class="contact-form-box__group">
                            <label class="contact-form-box__label">Nombre completo</label>
                            <input type="text" class="contact-form-box__input" placeholder="Ej. Ana Torres">
                        </div>

                        <div class="contact-form-box__group">
                            <label class="contact-form-box__label">Tour de interés</label>
                            <select class="contact-form-box__select">
                                <option value="">Selecciona un tour</option>
                                <option value="full-day-oxapampa" selected>Full Day Oxapampa</option>
                                <option value="full-day-pozuzo">Full Day Pozuzo</option>
                                <option value="rio-tigre">Río Tigre</option>
                                <option value="paquete-2d1n">Paquete 2D / 1N</option>
                            </select>
                        </div>

                        <div class="contact-form-box__group contact-form-box__group--row">
                            <div>
                                <label class="contact-form-box__label">Fecha estimada</label>
                                <input type="date" class="contact-form-box__input">
                            </div>
                            <div>
                                <label class="contact-form-box__label">N° de personas</label>
                                <input type="number" class="contact-form-box__input" value="2" min="1">
                            </div>
                        </div>

                        <div class="contact-form-box__group">
                            <label class="contact-form-box__label">Comentario (opcional)</label>
                            <textarea class="contact-form-box__textarea" placeholder="¿Vienen con niños? ¿Necesitan hospedaje? Cuéntanos."></textarea>
                        </div>

                        <button type="submit" class="contact-form-box__submit">
                            <i class="icon icon--message" aria-hidden="true"></i>
                            <span>Enviar por WhatsApp</span>
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Columna Derecha: Canales Directos y Formas de Pago -->
            <div class="contact-sidebar">

                <!-- Tarjeta 1: Canales directos -->
                <div class="contact-card">
                    <h3 class="contact-card__title">Canales directos</h3>
                    <ul class="contact-card__list">
                        <li class="contact-card__item">
                            <div class="contact-card__icon">
                                <i class="icon icon--message" aria-hidden="true"></i>
                            </div>
                            <div class="contact-card__info">
                                <span class="contact-card__label">WhatsApp</span>
                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $wa_phone); ?>" class="contact-card__value" target="_blank" rel="noopener">
                                    <?php echo esc_html($wa_phone); ?>
                                </a>
                            </div>
                        </li>

                        <li class="contact-card__item">
                            <div class="contact-card__icon">
                                <i class="icon icon--message" aria-hidden="true"></i>
                            </div>
                            <div class="contact-card__info">
                                <span class="contact-card__label">Correo</span>
                                <a href="mailto:<?php echo esc_attr($email); ?>" class="contact-card__value">
                                    <?php echo esc_html($email); ?>
                                </a>
                            </div>
                        </li>

                        <li class="contact-card__item">
                            <div class="contact-card__icon">
                                <i class="icon icon--location" aria-hidden="true"></i>
                            </div>
                            <div class="contact-card__info">
                                <span class="contact-card__label">Oficina</span>
                                <span class="contact-card__value"><?php echo esc_html($address); ?></span>
                            </div>
                        </li>

                        <li class="contact-card__item">
                            <div class="contact-card__icon">
                                <i class="icon icon--clock" aria-hidden="true"></i>
                            </div>
                            <div class="contact-card__info">
                                <span class="contact-card__label">Horario</span>
                                <span class="contact-card__value"><?php echo esc_html($hours); ?></span>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Tarjeta 2: Formas de pago -->
                <div class="contact-card contact-card--payment">
                    <h3 class="contact-card__title">Formas de pago</h3>
                    <p class="contact-card__text"><?php echo esc_html($payment_text); ?></p>
                </div>

            </div>

        </div>
    </section>
</main>

<?php get_footer(); ?>
