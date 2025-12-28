</main>
<div class="w-full">
    <div class="container grid grid-cols-2 md:grid-cols-8 pt-[100px] pb-[100px] gap-2">
        <div class="col-span-2 md:col-span-3 mb-[50px]">
            <div class="mb-[30px]">
                 <?php include get_template_directory().'/components/logo.php'; ?>
            </div>
            <?= do_shortcode('[contact-form-7 id="77b5a3f" title="Subscription Form"]') ?>
        </div>
        <?php 
            $footer_menus = array(
                'Home' => 'home-menu',
                'About Us' => 'about-us-menu',
                'Properties' => 'properties-menu',
                'Services' => 'services-menu',
                'Contact Us' => 'contact-us-menu'
            );

            foreach($footer_menus as $menu => $location):
        ?>
        <div class="footer-menu">
            <div class="text-gray-60 mb-[20px]"><?= $menu?></div>
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => $location,
                    'container'      => false,
                    'fallback_cb'    => false
                )
            );
            ?>
        </div>
        <?php endforeach;?>
    </div>
</div>
<footer class="bg-light-gray mt-auto">
    <div class="container px-4 py-8 grid grid-cols-1 md:grid-cols-2">
        <div class="text-white md:flex gap-4 items-center hidden">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <a href="#" class="text-white">Term & Condition</a>
        </div>
        <div class="flex mx-auto md:mr-[-1px] mb-[20px]">
        <?= do_shortcode('[wpzoom_social_icons id="253"]'); ?>
        </div>
        <div class="text-white text-center md:hidden">
            <p class="mb-[10px]">&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <a href="#" class="text-white">Term & Condition</a>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>

