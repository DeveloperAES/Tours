<?php
/**
 * Template Part: Banner CTA (Cotización de grupos, colegios o empresas)
 * Cargado desde las Opciones Globales del Sitio en ACF
 */

$cta_title    = function_exists('get_field') && get_field('cta_title', 'option') ? get_field('cta_title', 'option') : '¿Viajas en grupo, colegio o empresa?';
$cta_subtitle = function_exists('get_field') && get_field('cta_subtitle', 'option') ? get_field('cta_subtitle', 'option') : 'Armamos itinerarios a medida con transporte, hospedaje y alimentación según tu presupuesto. Cotización el mismo día.';
$cta_btn_text = function_exists('get_field') && get_field('cta_btn_text', 'option') ? get_field('cta_btn_text', 'option') : 'Cotizar por WhatsApp';
$cta_btn_link = function_exists('get_field') && get_field('cta_btn_link', 'option') ? get_field('cta_btn_link', 'option') : 'https://wa.me/51900000000?text=Hola,%20quisiera%20cotizar%20un%20viaje%20en%20grupo';
?>
<section class="cta-section">
    <div class="cta-section__container">
        <div class="cta-banner">
            <h2 class="cta-banner__title"><?php echo esc_html($cta_title); ?></h2>
            <p class="cta-banner__subtitle"><?php echo esc_html($cta_subtitle); ?></p>
            <div class="cta-banner__action">
                <a href="<?php echo esc_url($cta_btn_link); ?>" class="cta-banner__btn" target="_blank" rel="noopener noreferrer">
                    <span><?php echo esc_html($cta_btn_text); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>
