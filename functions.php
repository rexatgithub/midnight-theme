<?php
// Include AJAX handlers
require_once __DIR__ . '/components/featured-properties/ajax.php';
require_once __DIR__ . '/components/reviews/ajax.php';
require_once __DIR__ . '/components/faqs/ajax.php';
//Reusable component
require_once __DIR__ .'/components/paginated-cards.php';
require_once __DIR__ .'/components/card-item.php';
require_once __DIR__ .'/components/nav-walker/desktop.php';
require_once __DIR__ .'/components/nav-walker/mobile.php';

// Theme Setup
function midnight_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    add_theme_support('custom-logo');
    add_theme_support('automatic-feed-links');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu'),
        'home-menu' => __('Home Menu'),
        'about-us-menu' => __('About Us Menu'),
        'properties-menu' => __('Properties Menu'),
        'services-menu' => __('Services Menu'),
        'contact-us-menu' => __('Contact Us Menu')
    ));
}

add_action('after_setup_theme', 'midnight_theme_setup');

// Enqueue scripts and styles
add_action('wp_enqueue_scripts', function(){
    $theme_uri = get_template_directory_uri();
    $theme_path = get_template_directory();
    
    $css_path = $theme_path . '/dist/app.css';
    $css_version = file_exists($css_path) ? filemtime($css_path) : '1.0.0';
    
    if (file_exists($css_path)) {
        wp_enqueue_style(
            'theme-style',
            $theme_uri . '/dist/app.css',
            [],
            $css_version
        );
    }

    $js_path = $theme_path . '/dist/app.js';
    
    if (file_exists($js_path)) {
        wp_enqueue_script(
            'theme-script',
            $theme_uri . '/dist/app.js',
            [],
            filemtime($js_path),
            true
        );
        
        // Localize script with AJAX URL
        wp_localize_script('theme-script', 'FeaturedProps', [
            'ajaxUrl' => admin_url('admin-ajax.php')
        ]);
    }
});

add_action('init', function(){
    $blocks = [
        'cta',
        'featured-cards',
        'hero-estatein',
        'faq-cards',
        'footer-banner'
        'review-cards',
    ];

    foreach ($blocks as $block) {
        register_block_type(
            __DIR__ .'/blocks/'. $block,
        );.
    }
});

// Default menu fallback - outputs basic menu structure
function midnight_default_menu($args) {
    // Check if this is mobile menu based on menu_class
    $is_mobile = isset($args->menu_class) && strpos($args->menu_class, 'flex-col') !== false;
    
    if ($is_mobile) {
        echo '<div class="flex flex-col gap-4">';
        echo '<div><a href="' . esc_url(home_url('/')) . '" class="block bg-gray-800 text-white px-4 py-2 rounded-lg">Home</a></div>';
        echo '<div><a href="' . esc_url(home_url('/about')) . '" class="block text-gray-300 hover:text-white transition-colors py-2">About Us</a></div>';
        echo '<div><a href="' . esc_url(home_url('/properties')) . '" class="block text-gray-300 hover:text-white transition-colors py-2">Properties</a></div>';
        echo '<div><a href="' . esc_url(home_url('/services')) . '" class="block text-gray-300 hover:text-white transition-colors py-2">Services</a></div>';
        echo '</div>';
    } else {
        echo '<ul class="flex items-center gap-6">';
        echo '<li><a href="' . esc_url(home_url('/')) . '" class="bg-gray-800 text-white px-4 py-2 rounded-lg">Home</a></li>';
        echo '<li><a href="' . esc_url(home_url('/about')) . '" class="text-gray-300 hover:text-white transition-colors">About Us</a></li>';
        echo '<li><a href="' . esc_url(home_url('/properties')) . '" class="text-gray-300 hover:text-white transition-colors">Properties</a></li>';
        echo '<li><a href="' . esc_url(home_url('/services')) . '" class="text-gray-300 hover:text-white transition-colors">Services</a></li>';
        echo '</ul>';
    }
}