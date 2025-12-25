<?php
$paged = isset($_GET['paged'])? (int) $_GET['paged']: 1;

require_once get_template_directory().'/components/faqs/query.php';

$query = get_faqs($paged, 1);

 if(!$query->have_posts()) return '';

?>
<section class="container primary-container">
    <div class="mb-[80px]">
        <h2 class="section-header">Frequently Asked Questions</h2>
        <div class="flex items-stretch gap-20">
            <p class="section-subheader">
            Find answers to common questions about Estatein's services, property listings, and the real estate process. We're here to provide clarity and assist you every step of the way.
            </p>
            <a href="#" class="btn-secondary self-start flex-none">View All FAQ's</a>
        </div>
    </div>
    <div class="paginated-container" data-action="load_faqs">
    <?php include get_template_directory().'/components/faqs/view.php'; ?>
    </div>
</section>

<?php
wp_reset_postdata();
