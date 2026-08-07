<?php
/**
 * Template Name: Catálogo de Tours
 * Description: Plantilla para la página de archivo / catálogo de tours y paquetes.
 * 
 * @package Client_Theme
 */

get_header();

// ACF Fields con fallbacks
$hero_title = function_exists('get_field') && get_field('tours_hero_title') ? get_field('tours_hero_title') : 'Tours y paquetes';
$hero_desc  = function_exists('get_field') && get_field('tours_hero_description') ? get_field('tours_hero_description') : 'Todo nuestro catálogo de la selva central, organizado por tipo de viaje. Cada tour muestra su precio, duración, itinerario y qué incluye.';

// Obtener todas las categorías de productos (product_cat) para las pestañas de filtro
$categories = get_terms([
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
]);

// Conteo total de tours (productos WooCommerce publicados)
$total_products = wp_count_posts('product')->publish;
?>

<main class="tours-archive-page">
    
    <!-- Hero Header (Fondo Azul Noche Novedoso) -->
    <section class="tours-archive-hero">
        <div class="tours-archive-hero__container">
            <h1 class="tours-archive-hero__title"><?php echo esc_html($hero_title); ?></h1>
            <p class="tours-archive-hero__description"><?php echo esc_html($hero_desc); ?></p>
        </div>
    </section>

    <!-- Sección del Catálogo (Filtros y Grid) -->
    <section class="tours-archive-main">
        <div class="tours-archive-main__container">
            
            <!-- Barra de Pestañas de Filtro (Category Pills) -->
            <div class="tours-filter">
                <button type="button" class="tours-filter__btn tours-filter__btn--active" data-filter="all">
                    Todos (<?php echo esc_html($total_products); ?>)
                </button>

                <?php if (!empty($categories) && !is_wp_error($categories)) : ?>
                    <?php foreach ($categories as $cat) : 
                        if ($cat->slug === 'uncategorized' || $cat->slug === 'sin-categoria') continue;
                    ?>
                        <button type="button" class="tours-filter__btn" data-filter="<?php echo esc_attr($cat->slug); ?>">
                            <?php echo esc_html($cat->name); ?> (<?php echo esc_html($cat->count); ?>)
                        </button>
                    <?php endforeach; ?>
                <?php else : ?>
                    <!-- Fallback Filtros por defecto -->
                    <button type="button" class="tours-filter__btn" data-filter="full-day">Full Day (4)</button>
                    <button type="button" class="tours-filter__btn" data-filter="paquetes">Paquetes 2D / 3D (2)</button>
                    <button type="button" class="tours-filter__btn" data-filter="aventura">Aventura (3)</button>
                    <button type="button" class="tours-filter__btn" data-filter="familiar">Familiar (3)</button>
                <?php endif; ?>
            </div>

            <!-- Grid Principal de Tarjetas de Tours -->
            <div class="tours-archive-grid" id="tours_grid">
                <?php
                $args = [
                    'post_type'      => 'product',
                    'post_status'    => 'publish',
                    'posts_per_page' => -1,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ];

                $tours_query = new WP_Query($args);

                if ($tours_query->have_posts()) :
                    while ($tours_query->have_posts()) : $tours_query->the_post();
                        $p_id = get_the_ID();
                        $terms = get_the_terms($p_id, 'product_cat');
                        $cat_slugs = [];
                        if (!empty($terms) && !is_wp_error($terms)) {
                            foreach ($terms as $term) {
                                $cat_slugs[] = $term->slug;
                            }
                        }
                        $data_categories = implode(' ', $cat_slugs);
                ?>
                        <div class="tours-archive-grid__item" data-category="<?php echo esc_attr($data_categories); ?>">
                            <?php render_tour_card($p_id); ?>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else : ?>
                    <p class="tours-archive-grid__empty">No hay tours registrados en este momento.</p>
                <?php endif; ?>
            </div>

        </div>
    </section>

</main>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.tours-filter__btn');
    const tourItems = document.querySelectorAll('.tours-archive-grid__item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => b.classList.remove('tours-filter__btn--active'));
            this.classList.add('tours-filter__btn--active');

            const filterValue = this.getAttribute('data-filter');

            tourItems.forEach(item => {
                const itemCategories = item.getAttribute('data-category') || '';
                
                if (filterValue === 'all' || itemCategories.includes(filterValue)) {
                    item.style.display = 'block';
                    item.style.opacity = '1';
                } else {
                    item.style.display = 'none';
                    item.style.opacity = '0';
                }
            });
        });
    });
});
</script>

<?php
get_footer();
