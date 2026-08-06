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
            <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logo">
                <?php
                $logo_veblen = get_field('logo_header', 'option');
                if (!empty($logo_veblen['url'])) : ?>
                    <img src="<?php echo esc_url($logo_veblen['url']); ?>" alt="<?php echo esc_attr($logo_veblen['alt'] ?? get_bloginfo('name')); ?>" class="header__logo-img w-100">
                <?php else : ?>
                    <span class="header__logo-text"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            </a>

            <!-- Menú Principal de Navegación -->
            <nav class="header__nav" aria-label="Navegación principal">
                <?php
                $header_menu = wp_get_menu_array('header-menu');
                if (!empty($header_menu)) : ?>
                    <ul class="header__menu">
                        <?php
                        global $wp;
                        $current_url = home_url(add_query_arg([], $wp->request)) . '/';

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
                    $btn_url = !empty($btn_reservar['url']) ? $btn_reservar['url'] : '#';
                    $btn_title = !empty($btn_reservar['title']) ? $btn_reservar['title'] : 'Reservar';
                    ?>
                    <a href="<?php echo esc_url($btn_url); ?>" class="header__btn header__btn--cta">
                        <svg class="header__btn-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <span class="header__btn-text"><?php echo esc_html($btn_title); ?></span>
                    </a>
                </div>
            </nav>


        </div>
    </header>