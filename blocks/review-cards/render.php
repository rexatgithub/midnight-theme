<?php
$paged = isset($_GET['paged'])? (int) $_GET['paged']: 1;

require_once get_template_directory().'/components/reviews/query.php';

$query = get_reviews($paged, 1);

 if(!$query->have_posts()) return '';

?>
<section class="container primary-container">
    <div class="mb-[80px]">
        <h2 class="section-header">What Our Clients Say</h2>
        <div class="flex items-stretch gap-20">
            <p class="section-subheader">
            Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.
            </p>
            <a href="#" class="btn-secondary self-start flex-none">View Testimonials</a>
        </div>
    </div>
    <div class="paginated-container" data-action="load_reviews">
    <?php include get_template_directory().'/components/reviews/view.php'; ?>
    </div>
</section>

<?php
wp_reset_postdata();
