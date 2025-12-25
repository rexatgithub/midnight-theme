<?php
$paged = isset($_GET['paged'])? (int) $_GET['paged']: 1;

require_once get_template_directory().'/components/featured-properties/query.php';

// Load 1 item initially (mobile-friendly), JavaScript will reload with 3 on desktop
$query = get_featured_properties($paged, 1);

 if(!$query->have_posts()) return '';

?>
<section class="container primary-container">
    <div class="mb-[80px]">
        <h2 class="section-header">Featured Properties</h2>
        <div class="flex items-stretch gap-20">
            <p class="section-subheader">
            Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein. Click “View Details” for more information.
            </p>
            <a href="#" class="btn-secondary self-start flex-none">View All Properties</a>
        </div>
    </div>
    <div class="paginated-container" data-action="load_featured_properties">
    <?php include get_template_directory().'/components/featured-properties/view.php'; ?>
    </div>
</section>

<?php
wp_reset_postdata();
