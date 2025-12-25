<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-secondary'); ?>>
<?php wp_body_open(); ?>

<!-- Promotional Banner -->
<div
    id="promo-banner"
    class="relative overflow-hidden bg-center bg-cover border-b border-lighter-gray"
    style="background-image: url('<?= esc_url( get_template_directory_uri() . '/resources/images/promotional-banner-bg.png' ); ?>');"
>
    <div class="absolute inset-0 bg-gradient-to-r from-light-gray to-light-gray/15"></div>
    <div class="container mx-auto px-4 py-3 relative z-10">
        <div class="flex items-center justify-center gap-2 text-sm md:text-base text-center">
            <span class="text-xl">✨</span>
            <span class="text-gray-200">Discover Your Dream Property with Estatein</span>
            <a href="#" class="text-gray-200 hover:text-purple-300 ml-2 underline">Learn More</a>
        </div>
        <button 
            id="close-banner" 
            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-white transition-colors focus:outline-none focus:ring-2 focus:ring-purple-500 rounded-full p-1"
            aria-label="Close banner"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>
</div>

<!-- Main Navigation -->
<header class="bg-light-gray border-b border-lighter-gray sticky top-0 z-50">
    <nav class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between relative">
            <!-- Logo - Left -->
            <div class="flex items-center gap-3 flex-shrink-0">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-3">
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

            <!-- Desktop Navigation - Center -->
            <div class="hidden lg:flex items-center gap-6 absolute left-1/2 transform -translate-x-1/2">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container' => false,
                    'menu_class' => 'flex items-center gap-6',
                    'fallback_cb' => 'midnight_default_menu',
                    'walker' => new Midnight_Nav_Walker()
                ));
                ?>
            </div>

            <!-- Contact Button & Mobile Menu Button - Right -->
            <div class="flex items-center gap-4 flex-shrink-0">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" 
                   class="hidden md:block btn-secondary px-4 py-2 font-medium">
                    Contact Us
                </a>
                
                <!-- Mobile Menu Button -->
                <button 
                    id="mobile-menu-toggle" 
                    class="lg:hidden text-gray-300 hover:text-white focus:outline-none focus:ring-2 focus:ring-purple-500 rounded p-2"
                    aria-label="Toggle menu"
                    aria-expanded="false"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="hidden md:hidden mt-4 pb-4 border-t border-gray-800 overflow-hidden">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'flex flex-col gap-4 mt-4',
                'fallback_cb' => 'midnight_default_menu',
                'walker' => new Midnight_Mobile_Nav_Walker()
            ));
            ?>
            <a href="<?php echo esc_url(home_url('/contact')); ?>" 
               class="block btn-secondary px-4 py-2 font-medium text-center mt-4">
                Contact Us
            </a>
        </div>
    </nav>
</header>

<main id="main-content" class="min-h-screen">

