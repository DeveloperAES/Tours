<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
    <title><?php echo wp_get_document_title(); ?></title>
</head>

<body <?php body_class(); ?>>

    <header class="header">
        <div class="header__container">
            <!-- Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
                <?php
                $logo_veblen = get_field('logo_header', 'option');
                if (!empty($logo_veblen['url'])) : ?>
                    <img src="<?php echo esc_url($logo_veblen['url']); ?>" alt="<?php echo esc_attr($logo_veblen['alt'] ?? get_bloginfo('name')); ?>" class="header__logo-img w-100">
                <?php else : ?>
                    <span class="header__logo-text"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>

            <!-- Botón Hamburguesa Mobile / iPad (<= 1024px) -->
            <button type="button" class="header__toggle" id="header_toggle_btn" aria-label="Abrir menú de navegación">
                <span class="header__toggle-line"></span>
                <span class="header__toggle-line"></span>
                <span class="header__toggle-line"></span>
            </button>

            <!-- Overlay & Menú Drawer de Navegación -->
            <nav class="header__nav" id="header_nav" aria-label="Navegación principal">
                <!-- Cabecera del Drawer (Visible en Mobile/iPad) -->
                <div class="header__drawer-head">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
                        <?php if (!empty($logo_veblen['url'])) : ?>
                            <img src="<?php echo esc_url($logo_veblen['url']); ?>" alt="<?php echo esc_attr($logo_veblen['alt'] ?? get_bloginfo('name')); ?>" class="header__logo-img w-100">
                        <?php else : ?>
                            <span class="header__logo-text"><?php bloginfo('name'); ?></span>
                        <?php endif; ?>
                    </a>
                    <button type="button" class="header__drawer-close" id="header_close_btn" aria-label="Cerrar menú">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0B1538" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <?php
                $header_menu = wp_get_menu_array('header-menu');
                if (!empty($header_menu)) : ?>
                    <ul class="header__menu">
                        <?php
                        global $wp;
                        $current_req_url = home_url(add_query_arg([], $wp->request)) . '/';

                        foreach ($header_menu as $item) :
                            $is_active = (rtrim($item['url'], '/') === rtrim(home_url(add_query_arg([], $wp->request)), '/'));
                            $active_class = $is_active ? ' header__item--active' : '';
                            $has_children = !empty($item['children']);
                            $dropdown_class = $has_children ? ' header__item--has-children' : '';
                        ?>
                            <li class="header__item<?php echo esc_attr($active_class . $dropdown_class); ?>">
                                <a href="<?php echo esc_url($item['url']); ?>" class="header__link" <?php echo !empty($item['target']) ? 'target="' . esc_attr($item['target']) . '"' : ''; ?>>
                                    <?php echo esc_html($item['title']); ?>
                                </a>

                                <?php if ($has_children) : ?>
                                    <ul class="header__submenu">
                                        <?php foreach ($item['children'] as $child) : ?>
                                            <li class="header__submenu-item">
                                                <a href="<?php echo esc_url($child['url']); ?>" class="header__submenu-link" <?php echo !empty($child['target']) ? 'target="' . esc_attr($child['target']) . '"' : ''; ?>>
                                                    <?php echo esc_html($child['title']); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="header__actions">
                    <?php
                    $btn_reservar = get_field('btn_reservar', 'option');
                    $btn_url = !empty($btn_reservar['url']) ? $btn_reservar['url'] : 'https://wa.me/51992062921';
                    $btn_title = !empty($btn_reservar['title']) ? $btn_reservar['title'] : '+51 992 062 921';
                    ?>
                    <a href="<?php echo esc_url($btn_url); ?>" class="header__btn header__btn--cta" target="_blank" rel="noopener">
                        <svg class="header__btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <span class="header__btn-text"><?php echo esc_html($btn_title); ?></span>
                    </a>
                </div>
            </nav>

            <!-- Backdrop para cerrar menú drawer -->
            <div class="header__backdrop" id="header_backdrop"></div>
        </div>
    </header>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('header_toggle_btn');
            const closeBtn = document.getElementById('header_close_btn');
            const nav = document.getElementById('header_nav');
            const backdrop = document.getElementById('header_backdrop');

            function openNav() {
                if (nav) nav.classList.add('header__nav--open');
                if (backdrop) backdrop.classList.add('header__backdrop--active');
                document.body.classList.add('menu-open');
            }

            function closeNav() {
                if (nav) nav.classList.remove('header__nav--open');
                if (backdrop) backdrop.classList.remove('header__backdrop--active');
                document.body.classList.remove('menu-open');
            }

            if (toggleBtn) toggleBtn.addEventListener('click', openNav);
            if (closeBtn) closeBtn.addEventListener('click', closeNav);
            if (backdrop) backdrop.addEventListener('click', closeNav);
        });
    </script>