<?php 
    function paginated_cards(
        $query,
        $action,
        $id,
        $header = [
            'title' => 'Featured Items',
            'sub_title' => 'Explore Items..'
        ],
        $path,
        $cta = [
            'label' => 'View All Items',
            'link' => '#'
        ]
    ){
?>
<section class="container primary-container">
    <div class="mb-[80px]">
        <h2 id="<?= $id ?>" class="section-header">
            <?= $header['title'] ?>
        </h2>
        <div class="flex items-stretch gap-20">
            <p class="section-subheader">
            <?= $header['sub_title'] ?>
            </p>
            <a href="<?= $cta['link'] ?>" class="hidden md:block btn-secondary self-start flex-none">
                <?= $cta['label'] ?>
            </a>
        </div>
    </div>
    <div class="paginated-container" data-action="<?= $action ?>">
       <?= card_item($query, $path, $cta); ?>
    </div>
</section>
<?php } ?>