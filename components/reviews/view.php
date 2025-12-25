
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php while($query->have_posts()): $query->the_post();?>
    <?php get_template_part('components/reviews/review-card')?>
    <?php endwhile; ?>
</div>
<?php include get_template_directory().'/components/page-control.php'?>