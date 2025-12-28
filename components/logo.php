<div class="flex items-center gap-3 flex-shrink-0">
    <a href="<?php echo esc_url(home_url('/')); ?>">
        <div class="w-10 h-10 flex items-center justify-center overflow-hidden">
            <?php
            // Prefer the custom logo if set in the Customizer
            if ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
                the_custom_logo();
            } else {
                // Fallback logo mark
                ?>
                <span class="text-2xl font-bold text-white leading-none">
                    <?php echo strtoupper( mb_substr( get_bloginfo( 'name' ), 0, 1 ) ); ?>
                </span>
                <?php
            }
            ?>
        </div>
        <span class="text-xl font-semibold text-gray-100 hover:text-white transition-colors">
            <?php bloginfo('name'); ?>
        </span>
    </a>
</div>