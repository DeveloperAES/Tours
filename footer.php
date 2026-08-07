<?php
$wa_phone = function_exists('get_field') && get_field('whatsapp_phone', 'option') ? get_field('whatsapp_phone', 'option') : '+51992062921';
$wa_msg   = function_exists('get_field') && get_field('whatsapp_message', 'option') ? get_field('whatsapp_message', 'option') : 'Hola, quisiera información sobre los tours';
$wa_url   = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $wa_phone) . '?text=' . urlencode($wa_msg);
$logo_footer = function_exists('get_field') ? get_field('logo_header', 'option') : null;
?>

<!-- Botón Flotante Global de WhatsApp -->
<a href="<?php echo esc_url($wa_url); ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer" aria-label="Reservar por WhatsApp">
    <i class="icon icon--message" aria-hidden="true"></i>
    <span class="whatsapp-float__text">Reservar por WhatsApp</span>
</a>

<footer class="footer">
    <div class="footer__container">
        
        <!-- Bloque Principal de 3 Columnas -->
        <div class="footer__grid">
            
            <!-- Columna 1: Marca, Descripción y Redes Sociales -->
            <div class="footer__brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo">
                    <?php if (!empty($logo_footer['url'])) : ?>
                        <img src="<?php echo esc_url($logo_footer['url']); ?>" alt="<?php echo esc_attr($logo_footer['alt'] ?? get_bloginfo('name')); ?>" class="footer__logo-img">
                    <?php else : ?>
                        <span class="footer__logo-text"><?php bloginfo('name'); ?></span>
                    <?php endif; ?>
                </a>

                <p class="footer__description">
                    Operamos tours y paquetes en La Merced, Chanchamayo, Oxapampa, Pozuzo, Villa Rica y toda la selva central del Perú. Grupos privados y salidas grupales todo el año.
                </p>

                <div class="footer__socials">
                    <a href="https://tiktok.com" class="footer__social-btn" aria-label="TikTok" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 1 1-5.2-1.74 2.89 2.89 0 0 1 2.31-2.83V7.65a6.34 6.34 0 1 0 6.34 6.34V9.6a8.27 8.27 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.03z"/></svg>
                    </a>
                    <a href="https://instagram.com" class="footer__social-btn" aria-label="Instagram" target="_blank" rel="noopener">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Columna 2: Categorías -->
            <div class="footer__col">
                <h4 class="footer__title">CATEGORÍAS</h4>
                <ul class="footer__menu">
                    <li><a href="<?php echo esc_url(home_url('/tours/full-day/')); ?>" class="footer__link">Full Day</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tours/paquetes/')); ?>" class="footer__link">Paquetes 2D / 3D</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tours/aventura/')); ?>" class="footer__link">Aventura</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tours/familiar/')); ?>" class="footer__link">Familiar</a></li>
                    <li><a href="<?php echo esc_url(home_url('/tours/')); ?>" class="footer__link">Todos los tours</a></li>
                </ul>
            </div>

            <!-- Columna 3: Contacto & Enlaces Legales -->
            <div class="footer__col">
                <h4 class="footer__title">CONTACTO</h4>
                
                <ul class="footer__info">
                    <li>
                        <svg class="footer__info-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                        <span>La Merced, Chanchamayo – Junín, Perú</span>
                    </li>
                    <li>
                        <svg class="footer__info-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        <a href="tel:+51992062921">+51 992 062 921</a>
                    </li>
                    <li>
                        <svg class="footer__info-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        <a href="mailto:reservas@experienciasarawak.com">reservas@experienciasarawak.com</a>
                    </li>
                </ul>

                <div class="footer__legal">
                    <a href="<?php echo esc_url(home_url('/terminos-y-condiciones/')); ?>" class="footer__link">Términos y condiciones</a>
                    <a href="<?php echo esc_url(home_url('/politica-de-privacidad/')); ?>" class="footer__link">Política de privacidad</a>
                    <a href="<?php echo esc_url(home_url('/reservas-y-reembolsos/')); ?>" class="footer__link">Reservas y reembolsos</a>
                </div>
            </div>

        </div>

        <!-- Sub-footer (Copyright) -->
        <div class="footer__bottom">
            <p class="footer__copyright">
                © <?php echo date('Y'); ?> Experiencias Arawak. Todos los derechos reservados.
            </p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>