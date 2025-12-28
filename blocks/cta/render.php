<?php
$ctas = get_field('cta_items');
?>

<section class="w-full">
    <div class="container md:max-w-none md:px-0 md:w-full">
        <div class="grid md:grid-cols-4 grid-cols-2 gap-[20px] text-center p-[20px] bg-secondary border border-lighter-gray rounded-[12px] shadow-[0_0_0_4px_#191919]">
            <?php foreach($ctas as $cta):?>
            <div class="relative cta-items bg-light-gray border border-lighter-gray py-[20px] px-[20px] rounded-[12px]">
                <div class="mx-auto">
                    <img 
                        class="w-[82px] mx-auto mb-[20px]"
                        src="<?= esc_url($cta['icon']) ?>" alt="<?= esc_html($cta['alt']??'') ?>"
                    />
                </div>
                <div>
                    <?= esc_html($cta['title']) ?>
                </div>
                 <a href="#">
                    <img 
                        src="<?= get_template_directory_uri().'/resources/images/arrow.png';?>"
                        class="absolute top-[20px] right-[20px]"
                        alt="arrow-up"
                    />
                </a>
            </div>
            <?php endforeach;?>
    </div>
    </div>
</section>
