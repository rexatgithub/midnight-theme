<?php get_header(); ?>

<div>
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>">
                <div class="prose prose-invert prose-purple max-w-none text-gray-300">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <div class="text-center py-12">
            <h1 class="text-3xl font-bold text-white mb-4">Nothing Found</h1>
            <p class="text-gray-400">It seems we can't find what you're looking for.</p>
        </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>