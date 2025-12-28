<?php
$headline = get_field('headline');
$description = get_field('description');
$image = get_field('hero_image');
$stats = get_field('stat');
$primary_btn_text = get_field('primary_button_text');
$primary_btn_url = get_field('primary_button_url');
$secondary_btn_text = get_field('secondary_button_text');
$secondary_btn_url = get_field('secondary_button_url');
?>

<section class="w-full overflow-x-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 items-center">
        <div class="lg:hidden md:hidden w-screen">
            <img
                src="<?= esc_url($image['url']) ?>"
                alt="<?= esc_attr($image['alt']) ?>"
                class="max-w-full block"
            />
            <div class="w-24 h-24 mt-[-50px]">
                <img
                    src="<?= esc_url( get_template_directory_uri() . '/resources/images/badge.png' );?>"
                    alt="Badge"
                >
            </div>
        </div>
        <!-- LEFT --->
        <div class="max-w-[640px] lg:ml-auto px-6 py-20 text-white">
            <h1 id="hero-section" class="text-[50px] font-semibold leading-tight">
                <?= esc_html($headline); ?>
            </h1>
            <p class="mt-6 text-gray-60 text-[18px]">
                <?= esc_html($description); ?>
            </p>

            <div class="mt-8">
                <a href="<?= esc_url($secondary_btn_url) ?>" class="btn-secondary w-full md:w-auto mb-[16px] mr-[20px]"><?= esc_html($secondary_btn_text); ?></a>
                <a href="<?= esc_url($primary_btn_url) ?>" class="btn-primary w-full md:w-auto"><?= esc_html($primary_btn_text); ?></a>
            </div>
    
            <div class="mt-10 grid md:grid-cols-3 grid-cols-2 gap-4">
                <?php 
                $stat_items = 0;
                $stat_count = count($stats);
                foreach($stats as $stat):
                $stat_items++;
                ?>
                <div class="stat <?= $stat_items === $stat_count?'col-span-full md:col-span-1':'' ?>">
                    <strong><?= esc_html($stat['stat_name']); ?></strong>
                    <span><?= esc_html($stat['stat_description']) ?></span>
                </div>
                <?php endforeach;?>
            </div>
        </div> 

        <!-- RIGHT --->
        <div class="hidden md:block relative w-screen lg:w-full h-[420px] lg:h-full">
            <img
                src="<?= esc_url($image['url']) ?>"
                class="absolute inset-0 w-full h-full object-cover"
                alt="<?= esc_attr($image['alt']) ?>"
            />
        </div>

        <!-- Badge --->
        <div class="hidden md:block md:absolute md:top-1/3 md:right-1/2 md:translate-x-11 w-24 h-24">
            <img
                src="<?= esc_url( get_template_directory_uri() . '/resources/images/badge.png' );?>"
                alt="Badge"
            >
        </div>
    </div>
</section>
