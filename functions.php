<?php

/**
 * Client Theme Functions
 * @package WordPress
 * @subpackage Client
 * @since 1.0.0
 * @version 1.0.0
 */

// === Constants ===
define('URL', get_stylesheet_directory_uri());
define('IMG', URL . '/images');
define('JS', URL . '/libraries/js');
define('CSS', URL . '/libraries/css');

// === Enqueue Styles and Scripts ===
function general_scripts()
{
    // CSS
    wp_enqueue_style('style', get_stylesheet_uri(), [], '1.0.0', 'all');
    wp_enqueue_style('main-css', get_template_directory_uri() . '/public/css/app.min.css', [], '1.0.0', 'all');

    wp_enqueue_style('accordion-css', CSS . '/accordion.css', [], '1.0.0', 'all');

    // JavaScript
    wp_enqueue_script('main-js', get_template_directory_uri() . '/public/js/main.min.js', [], '1.0.0', true);

    wp_enqueue_script('accordion-js', JS . '/accordion.min.js', [], '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'general_scripts');

// === Theme Support ===
function client_theme_support()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
}
add_action('after_setup_theme', 'client_theme_support');

// === WooCommerce Setup Module ===
if (class_exists('WooCommerce')) {
    require_once get_template_directory() . '/inc/woocommerce/woocommerce-setup.php';
}

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

function remove_block_css()
{
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
}
add_action('wp_enqueue_scripts', 'remove_block_css', 100);

// === Excerpt Length ===
function client_excerpt_length($length)
{
    return 30;
}
add_filter('excerpt_length', 'client_excerpt_length');

// === Register Navigation Menus ===
function client_register_menus()
{
    register_nav_menus([
        'header-menu' => __('Header Menu', 'client'),
        'footer-menu' => __('Footer Menu', 'client'),
    ]);
}
add_action('init', 'client_register_menus');

function wp_get_menu_array($menu_location = 'primary')
{
    // Obtener las ubicaciones de los menús
    $locations = get_nav_menu_locations();

    // Verificar si la ubicación del menú existe
    if (isset($locations[$menu_location])) {
        // Obtener el objeto del menú usando su ubicación
        $menu_object = wp_get_nav_menu_object($locations[$menu_location]);

        // Obtener los ítems del menú
        $menu_array = wp_get_nav_menu_items($menu_object->term_id);

        $menu = array();

        foreach ($menu_array as $m) {
            if (empty($m->menu_item_parent)) {
                $submenu_image = '';

                if (function_exists('get_field')) {
                    $acf_image = get_field('submenu_image', $m);

                    if (is_array($acf_image) && !empty($acf_image['url'])) {
                        $submenu_image = $acf_image['url'];
                    } elseif (is_numeric($acf_image)) {
                        $submenu_image = wp_get_attachment_image_url((int) $acf_image, 'large');
                    } elseif (is_string($acf_image)) {
                        $submenu_image = $acf_image;
                    }
                }

                if (empty($submenu_image) && !empty($m->description)) {
                    $submenu_image = $m->description;
                }

                $menu[$m->ID] = array();
                $menu[$m->ID]['ID'] = $m->ID;
                $menu[$m->ID]['title'] = $m->title;
                $menu[$m->ID]['url'] = $m->url;
                $menu[$m->ID]['classes'] = $m->classes;
                $menu[$m->ID]['target'] = $m->target;
                $menu[$m->ID]['description'] = $m->description;
                $menu[$m->ID]['submenu_image'] = $submenu_image;
                $menu[$m->ID]['children'] = populate_children_menu($menu_array, $m);
            }
        }
    } else {
        // Si la ubicación no existe o no tiene menú asignado
        $menu = '';
    }

    return $menu;
}


function populate_children_menu($menu_array, $menu_item)
{
    $children = array();

    foreach ($menu_array as $m) {
        if ($m->menu_item_parent == $menu_item->ID) {
            $children[$m->ID] = array();
            $children[$m->ID]['ID'] = $m->ID;
            $children[$m->ID]['title'] = $m->title;
            $children[$m->ID]['url'] = $m->url;
            $children[$m->ID]['classes'] = $m->classes;
            $children[$m->ID]['target'] = $m->target;
            $children[$m->ID]['description'] = $m->description;
            $children[$m->ID]['children'] = populate_children_menu($menu_array, $m);
        }
    }

    return $children;
}



// Habilitied SVG upload

function permitir_svg_upload($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'permitir_svg_upload');



//Desativar estilos de Woocomerce
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

/**
 * Renderizar Card de Tour (WooCommerce Product)
 * @param int|WC_Product $product_param Post ID o instancia de WC_Product
 */
function render_tour_card($product_param = null)
{
    if (!$product_param) {
        global $product;
        $product_obj = $product;
    } elseif (is_numeric($product_param)) {
        $product_obj = wc_get_product($product_param);
    } elseif (is_a($product_param, 'WC_Product')) {
        $product_obj = $product_param;
    } else {
        return;
    }

    if (!$product_obj) return;

    $product_id = $product_obj->get_id();
    $title = $product_obj->get_name();
    $link = get_permalink($product_id);
    $image_url = get_the_post_thumbnail_url($product_id, 'medium_large');
    if (!$image_url) {
        $image_url = wc_placeholder_img_src('medium_large');
    }
    $excerpt = $product_obj->get_short_description();
    if (empty($excerpt)) {
        $excerpt = wp_trim_words(get_post_field('post_content', $product_id), 15, '...');
    }

    // Obtener precio WooCommerce (para productos variables obtiene el min_price)
    $is_variable = $product_obj->is_type('variable');
    $price_min = $is_variable ? $product_obj->get_variation_price('min') : $product_obj->get_price();
    $currency_symbol = get_woocommerce_currency_symbol();

    // Campos ACF o valores por defecto
    $ubicacion = function_exists('get_field') ? get_field('ubicacion_corta', $product_id) : '';
    if (empty($ubicacion)) {
        $terms = get_the_terms($product_id, 'product_cat');
        $ubicacion = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Selva Central';
    }

    $duracion = function_exists('get_field') ? get_field('duracion_texto', $product_id) : '1 día';
    $capacidad = function_exists('get_field') ? get_field('capacidad_texto', $product_id) : '2 a 18 personas';
    ?>
    <article class="tour-card">
        <a href="<?php echo esc_url($link); ?>" class="tour-card__image-wrap">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" class="tour-card__image" loading="lazy">
        </a>
        <div class="tour-card__body">
            <div class="tour-card__meta">
                <span class="tour-card__meta-item">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 12.25C9.9 12.25 11.67 9.33 11.67 6.42C11.67 3.84 9.58 1.75 7 1.75C4.42 1.75 2.33 3.84 2.33 6.42C2.33 9.33 4.1 12.25 7 12.25Z" stroke="#71717A" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7 7.58333C7.64433 7.58333 8.16667 7.061 8.16667 6.41667C8.16667 5.77233 7.64433 5.25 7 5.25C6.35567 5.25 5.83333 5.77233 5.83333 6.41667C5.83333 7.061 6.35567 7.58333 7 7.58333Z" stroke="#71717A" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span><?php echo esc_html($ubicacion); ?></span>
                </span>
                <span class="tour-card__meta-item">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 12.8333C10.2217 12.8333 12.8333 10.2217 12.8333 7C12.8333 3.77834 10.2217 1.16667 7 1.16667C3.77834 1.16667 1.16667 3.77834 1.16667 7C1.16667 10.2217 3.77834 12.8333 7 12.8333Z" stroke="#71717A" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7 3.5V7L9.33333 8.16667" stroke="#71717A" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span><?php echo esc_html($duracion); ?></span>
                </span>
                <span class="tour-card__meta-item">
                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9.91667 12.25V11.0833C9.91667 10.4645 9.67083 9.87101 9.23325 9.43342C8.79566 8.99583 8.20217 8.75 7.58333 8.75H3.5C2.88116 8.75 2.28767 8.99583 1.85008 9.43342C1.4125 9.87101 1.16667 10.4645 1.16667 11.0833V12.25" stroke="#71717A" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5.54167 6.41667C6.82933 6.41667 7.875 5.371 7.875 4.08333C7.875 2.79567 6.82933 1.75 5.54167 1.75C4.25401 1.75 3.20833 2.79567 3.20833 4.08333C3.20833 5.371 4.25401 6.41667 5.54167 6.41667Z" stroke="#71717A" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span><?php echo esc_html($capacidad); ?></span>
                </span>
            </div>

            <h3 class="tour-card__title">
                <a href="<?php echo esc_url($link); ?>"><?php echo esc_html($title); ?></a>
            </h3>

            <p class="tour-card__excerpt"><?php echo esc_html($excerpt); ?></p>

            <div class="tour-card__footer">
                <div class="tour-card__price-box">
                    <span class="tour-card__price-label">DESDE</span>
                    <span class="tour-card__price-value"><?php echo esc_html($currency_symbol . $price_min); ?></span>
                </div>
                <a href="<?php echo esc_url($link); ?>" class="tour-card__btn">Ver detalle</a>
            </div>
        </div>
    </article>
    <?php
}
