<article class="bg-secondary border border-lighter-gray rounded-lg overflow-hidden hover:shadow transition p-[40px] flex flex-col h-full">
    <div class="flex-grow">
        <div class="text-white mb-[30px] text-[24px]">
        <?= get_the_title()?>
        </div>
        <div class="mb-[30px] text-gray-60">
            <?= get_post_meta(get_the_ID(),'description',true); ?>
        </div> 
    </div>
    <div class="mt-auto">
        <a href="#" class="btn-secondary">Read More</a>
    </div>
</article>