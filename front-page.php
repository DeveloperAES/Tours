<?php
/*
    Template name: home
*/

get_header();

?>

<main class="main-home">
    <section class="hero">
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
                    <span class="hero__badge-text">SELVA CENTRAL DEL PERÚ</span>
                </div>

                <!-- Título Principal -->
                <h1 class="hero__title">
                    Vive la selva central como se debe: <span class="hero__title-highlight">bien guiado, sin apuros</span>
                </h1>

                <!-- Subtítulo / Descripción -->
                <p class="hero__subtitle">
                    Full days y paquetes a La Merced, Oxapampa, Pozuzo, Río Tigre y Villa Rica. Transporte, hotel y guía incluidos, con itinerarios claros y reserva en minutos por WhatsApp.
                </p>

                <!-- Botones de Acción -->
                <div class="hero__actions">
                    <a href="#" class="hero__btn hero__btn--primary">
                        <span class="hero__btn-text">Ver tours y precios</span>
                        <span class="hero__btn-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M3.33301 8H12.6663" stroke="#FFFBF4" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 3.33325L12.6667 7.99992L8 12.6666" stroke="#FFFBF4" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                    <a href="#" class="hero__btn hero__btn--secondary">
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
                        <span class="hero__btn-text">Hablar con un asesor</span>
                    </a>
                </div>

                <!-- Puntos de confianza / Features -->
                <ul class="hero__features">
                    <li class="hero__feature">
                        <span class="hero__feature-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M7.68324 1.53009C7.74284 1.40969 7.86556 1.3335 7.99991 1.3335C8.13426 1.3335 8.25698 1.40969 8.31658 1.53009L9.85658 4.64943C10.0625 5.06619 10.46 5.35525 10.9199 5.42276L14.3639 5.92676C14.497 5.94605 14.6077 6.03925 14.6493 6.16716C14.6909 6.29508 14.6562 6.43552 14.5599 6.52943L12.0692 8.95476C11.7358 9.27969 11.5835 9.74783 11.6619 10.2068L12.2499 13.6334C12.2734 13.7665 12.2189 13.9013 12.1096 13.9808C12.0003 14.0602 11.8552 14.0703 11.7359 14.0068L8.65724 12.3881C8.24546 12.1719 7.7537 12.1719 7.34191 12.3881L4.26391 14.0068C4.14467 14.0699 3.99989 14.0596 3.89077 13.9802C3.78166 13.9009 3.72726 13.7663 3.75058 13.6334L4.33791 10.2074C4.41667 9.74827 4.26433 9.27977 3.93058 8.95476L1.43991 6.53009C1.34278 6.43628 1.30762 6.29532 1.34929 6.16689C1.39097 6.03845 1.50221 5.945 1.63591 5.92609L5.07924 5.42276C5.53972 5.35577 5.9378 5.06661 6.14391 4.64943L7.68324 1.53009Z" fill="#FCCF28" />
                                <path d="M7.68324 1.53009C7.74284 1.40969 7.86556 1.3335 7.99991 1.3335C8.13426 1.3335 8.25698 1.40969 8.31658 1.53009L9.85658 4.64943C10.0625 5.06619 10.46 5.35525 10.9199 5.42276L14.3639 5.92676C14.497 5.94605 14.6077 6.03925 14.6493 6.16716C14.6909 6.29508 14.6562 6.43552 14.5599 6.52943L12.0692 8.95476C11.7358 9.27969 11.5835 9.74783 11.6619 10.2068L12.2499 13.6334C12.2734 13.7665 12.2189 13.9013 12.1096 13.9808C12.0003 14.0602 11.8552 14.0703 11.7359 14.0068L8.65724 12.3881C8.24546 12.1719 7.7537 12.1719 7.34191 12.3881L4.26391 14.0068C4.14467 14.0699 3.99989 14.0596 3.89077 13.9802C3.78166 13.9009 3.72726 13.7663 3.75058 13.6334L4.33791 10.2074C4.41667 9.74827 4.26433 9.27977 3.93058 8.95476L1.43991 6.53009C1.34278 6.43628 1.30762 6.29532 1.34929 6.16689C1.39097 6.03845 1.50221 5.945 1.63591 5.92609L5.07924 5.42276C5.53972 5.35577 5.9378 5.06661 6.14391 4.64943L7.68324 1.53009" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="hero__feature-text">+1,200 viajeros atendidos</span>
                    </li>
                    <li class="hero__feature">
                        <span class="hero__feature-icon">
                            <!-- Ícono sol aquí -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M5.33301 7.99992C5.33301 9.47169 6.5279 10.6666 7.99967 10.6666C9.47145 10.6666 10.6663 9.47169 10.6663 7.99992C10.6663 6.52815 9.47145 5.33325 7.99967 5.33325C6.5279 5.33325 5.33301 6.52815 5.33301 7.99992V7.99992" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 1.33325V2.66659" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M8 13.3333V14.6666" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M3.28711 3.28662L4.22711 4.22662" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M11.7734 11.7734L12.7134 12.7134" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M1.33301 8H2.66634" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M13.333 8H14.6663" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M4.22711 11.7734L3.28711 12.7134" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M12.7134 3.28662L11.7734 4.22662" stroke="#FCCF28" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="hero__feature-text">Salidas todo el año</span>
                    </li>
                    <li class="hero__feature">
                        <span class="hero__feature-icon">
                            <!-- Ícono escudo/check aquí -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M13.3337 8.66664C13.3337 12 11.0003 13.6666 8.22699 14.6333C8.08177 14.6825 7.92402 14.6802 7.78033 14.6266C5.00033 13.6666 2.66699 12 2.66699 8.66664V3.99997C2.66699 3.63203 2.96572 3.33331 3.33366 3.33331C4.66699 3.33331 6.33366 2.53331 7.49366 1.51997C7.78544 1.27069 8.21521 1.27069 8.50699 1.51997C9.67366 2.53997 11.3337 3.33331 12.667 3.33331C13.0349 3.33331 13.3337 3.63203 13.3337 3.99997V8.66664" stroke="#6CBD2E" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M6 8.00008L7.33333 9.33341L10 6.66675" stroke="#6CBD2E" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="hero__feature-text">Transporte y guías autorizados</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Sección Tours más pedidos -->
    <section class="tours-section">
        <div class="tours-section__container">
            <div class="tours-section__header">
                <div class="tours-section__titles">
                    <h2 class="tours-section__title">Tours más pedidos</h2>
                    <p class="tours-section__subtitle">Los favoritos de nuestros viajeros esta temporada.</p>
                </div>
                <?php
                $shop_page_url = function_exists('wc_get_page_id') && wc_get_page_id('shop') > 0 ? get_permalink(wc_get_page_id('shop')) : home_url('/tours');
                ?>
                <a href="<?php echo esc_url($shop_page_url); ?>" class="tours-section__link-all">Ver todos</a>
            </div>

            <div class="tours-section__grid">
                <?php
                $tours_query = new WP_Query([
                    'post_type'      => 'product',
                    'posts_per_page' => 4,
                    'post_status'    => 'publish',
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ]);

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
    </section>
</main>

<?php get_footer(); ?>