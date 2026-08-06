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

// === ACF Options Page Registration ===
if (function_exists('acf_add_options_page')) {
    acf_add_options_page([
        'page_title'  => 'Opciones Globales del Sitio',
        'menu_title'  => 'Opciones del Sitio',
        'menu_slug'   => 'site-general-settings',
        'capability'  => 'edit_posts',
        'redirect'    => false,
        'icon_url'    => 'dashicons-admin-generic',
        'position'    => 59,
    ]);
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

    // Campos ACF o fallbacks (Etiquetas / Categorías)
    $ubicacion = function_exists('get_field') ? get_field('ubicacion_corta', $product_id) : '';
    if (empty($ubicacion)) {
        // Buscar primero en etiquetas del producto (product_tag)
        $tags = get_the_terms($product_id, 'product_tag');
        if (!empty($tags) && !is_wp_error($tags)) {
            $ubicacion = $tags[0]->name;
        } else {
            // Si no hay etiquetas, buscar en categorías del producto (product_cat)
            $cats = get_the_terms($product_id, 'product_cat');
            $ubicacion = (!empty($cats) && !is_wp_error($cats)) ? $cats[0]->name : 'Selva Central';
        }
    }

    $duracion = function_exists('get_field') ? get_field('duracion_texto', $product_id) : '';
    if (empty($duracion)) {
        $duracion = '1 día';
    }

    $capacidad = function_exists('get_field') ? get_field('capacidad_texto', $product_id) : '';
    if (empty($capacidad)) {
        $capacidad = '2 a 18 personas';
    }
    ?>
    <article class="tour-card">
        <a href="<?php echo esc_url($link); ?>" class="tour-card__image-wrap">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($title); ?>" class="tour-card__image" loading="lazy">
        </a>
        <div class="tour-card__body">
            <div class="tour-card__meta">
                <span class="tour-card__meta-item">
                    <i class="icon icon--location" aria-hidden="true"></i>
                    <span><?php echo esc_html($ubicacion); ?></span>
                </span>
                <span class="tour-card__meta-item">
                    <i class="icon icon--clock" aria-hidden="true"></i>
                    <span><?php echo esc_html($duracion); ?></span>
                </span>
                <span class="tour-card__meta-item">
                    <i class="icon icon--users" aria-hidden="true"></i>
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
