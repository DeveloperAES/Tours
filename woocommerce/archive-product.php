<?php
/**
 * WooCommerce Archive Product Template Override (Catalog / Tours Page)
 *
 * @package Client_Theme
 */

if (!defined('ABSPATH')) exit;

get_header();

$hero_title = 'Tours y paquetes';
$hero_desc  = 'Todo nuestro catálogo de la selva central, organizado por tipo de viaje. Cada tour muestra su precio, duración, itinerario y qué incluye.';

$categories = get_terms([
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
]);

$total_products = wp_count_posts('product')->publish;
?>

<main class="tours-archive-page">
    
    <!-- Hero Header (Fondo Azul Noche) -->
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
                <?php endif; ?>
            </div>

            <!-- Grid Principal de Tarjetas de Tours -->
            <div class="tours-archive-grid" id="tours_grid">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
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
