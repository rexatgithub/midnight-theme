<article class="bg-secondary border border-lighter-gray rounded-lg overflow-hidden hover:shadow transition p-[40px]">
    <div class="aspect-[4/4] overflow-hidden">
        <?php the_post_thumbnail('medium', [
            'class' => 'w-full h-full object cover'
        ]) ?>
    </div>
    <div>
        <h3 class="text-[24px] font-semibold mt-[30px] mb-[6px]">
            <?php the_title()?>
        </h3>
        <p class="text-[18px] text-gray-60 mb-[30px]">
            <?= get_post_meta(get_the_ID(),'description',true) ?>
        </p>
        <div class="flex items-stretch mb-[30px]">
            <div class="amenity-item">
                     <img 
                    src="<?= get_template_directory_uri().'/resources/images/bed-icon.png';?>"
                    alt="bed"/>
                <?= get_post_meta(get_the_ID(),'bedroom_count',true) ?>
            </div>
            <div class="amenity-item">
                <img 
                    src="<?= get_template_directory_uri().'/resources/images/shower-icon.png';?>"
                    alt="shower"
                />
                <?= get_post_meta(get_the_ID(),'bathroom_count',true) ?>
            </div>
            <div class="amenity-item">
                <img 
                    src="<?= get_template_directory_uri().'/resources/images/villa-icon.png';?>"
                    alt="building"
                />
                <?= get_post_meta(get_the_ID(),'type',true) ?>
            </div>
        </div>
        <div class="flex justify-between">
            <div>
                <div class="text-[18px] text-gray-60">Price</div>
                <div class="text-[24px]">$<?= number_format(get_post_meta(get_the_ID(),'price',true));?></div>
            </div>
            <a href="#" class="btn-primary">View Property Details</a>
        </div>
    </div>
</article>