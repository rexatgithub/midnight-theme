<?php 
    function card_item(
        $query,
        $path,
        $cta = [
            'label' => 'View All Items',
            'link' => '#'
        ]
    ){

    $current_page = max(1, $query->get('paged') ?: 1);
?>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php while($query->have_posts()): $query->the_post();?>
    <?php get_template_part($path)?>
    <?php endwhile; ?>
</div>
<div class="mt-[50px] flex items-center justify-between border-t border-lighter-gray pt-4">
    <div class="hidden md:block">
        <span class="text-white">
        <?= esc_html($current_page); ?>
        </span>
        <span class="text-gray-60">
        of
        <?= esc_html($query->max_num_pages); ?>
        </span>
    </div>
    <div class="md:hidden">
        <a href="<?= $cta['link'] ?>" class="btn-secondary self-start flex-none">
            <?= $cta['label'] ?>
        </a>
    </div>
    <div class="flex items-center gap-2">
        <?php
            $current_page = max(1, $query->get('paged') ?: 1);
            $prev_page = $current_page > 1 ? $current_page - 1 : false;
            $next_page = $current_page < $query->max_num_pages ? $current_page + 1 : false;
            
            if ($prev_page):
                $prev_url = add_query_arg('paged', $prev_page);
        ?>
            <a href="#" class="pagination-link bg-light-gray border border-lighter-gray p-4 rounded-full" data-page="<?php echo esc_attr($prev_page); ?>">
                <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                </svg>
            </a>
        <?php else: ?>
            <span class="text-[#808080] cursor-not-allowed border border-lighter-gray p-4 rounded-full">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5H1m0 0 4 4M1 5l4-4"/>
                </svg>
            </span></span>
        <?php endif; ?>
        <div class="md:hidden">
            <span class="text-white">
            <?= esc_html($current_page); ?>
            </span>
            <span class="text-gray-60">
            of
            <?= esc_html($query->max_num_pages); ?>
            </span>
        </div>
        <?php if ($next_page):
                $next_url = add_query_arg('paged', $next_page);
        ?>
            <a href="#" class="pagination-link bg-light-gray border border-lighter-gray p-4 rounded-full" data-page="<?php echo esc_attr($next_page); ?>">
                <svg class="w-6 h-6 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
            </a>
        <?php else: ?>
            <span class="text-[#808080] cursor-not-allowed border border-lighter-gray p-4 rounded-full">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9"/>
                </svg>
            </span>
        <?php endif; ?>
    </div>
</div>
<?php } ?>