<article class="bg-secondary text-white border border-lighter-gray rounded-lg overflow-hidden hover:shadow transition p-[40px]">
    <div class="flex gap-[10px] mb-[40px]">
        <?php $stars = (int) get_post_meta(get_the_ID(),'star',true)?>
        <?php for($star=0;$star<$stars;$star++):?>
        <span class="p-[10px] rounded-full border border-lighter-gray bg-light-gray">
            <img src="<?= get_template_directory_uri().'/resources/images/star-icon.png' ?>"
                alt="star"
                class="h-[24px] w-auto"
            />
        </span>
        <?php endfor; ?>
    </div>
    <div class="mb-[14px] text-[24px]">
        <?= get_post_meta(get_the_ID(),'characteristic',true); ?>
    </div>
     <div class="mb-[40px]">
        <?= get_post_meta(get_the_ID(),'review',true); ?>
    </div>
    <div class="flex gap-[12px] content-center">
        <?php
            $image_id = get_post_meta(get_the_ID(),'reviewer_photo',true); 
            $image_url = wp_get_attachment_image_url($image_id);
        ?>
         <img 
            src="<?= esc_url($image_url);?>"
            alt="profile"
            class="rounded-full h-[60px] w-[60px]"
        />
        <div>
            
             <div class="text-[20px]"><?= get_post_meta(get_the_ID(),'reviewer_name',true); ?></div>
             <div class="text-gray-60"><?= get_post_meta(get_the_ID(),'reviewer_location',true); ?></div>
        </div>
    </div>
    
</article>