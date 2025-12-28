<?php
// Include AJAX handlers
require_once __DIR__ . '/components/featured-properties/ajax.php';
require_once __DIR__ . '/components/reviews/ajax.php';
require_once __DIR__ . '/components/faqs/ajax.php';
//Reusable component
require_once __DIR__ .'/components/paginated-cards.php';
require_once __DIR__ .'/components/card-item.php';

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

// Custom Navigation Walker for Desktop
class Midnight_Nav_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        $is_active = in_array('current-menu-item', $classes) || in_array('current-page-ancestor', $classes);
        
        $output .= '<li class="' . esc_attr(implode(' ', $classes)) . '">';
        
        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';
        
        $link_class = 'text-gray-300 hover:text-white transition-colors';
        if ($is_active) {
            $link_class = 'btn-secondary px-4 py-2';
        }
        
        $item_output = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . ' class="' . $link_class . '">';
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . apply_filters('the_title', $item->title, $item->ID) . (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';
        
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
    
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}

// Custom Navigation Walker for Mobile
class Midnight_Mobile_Nav_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;
        
        $is_active = in_array('current-menu-item', $classes) || in_array('current-page-ancestor', $classes);
        
        $output .= '<div class="' . esc_attr(implode(' ', $classes)) . '">';
        
        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';
        
        $link_class = 'block text-gray-300 hover:text-white transition-colors py-2';
        if ($is_active) {
            $link_class = 'block btn-secondary px-4 py-2';
        }
        
        $item_output = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes . ' class="' . $link_class . '">';
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . apply_filters('the_title', $item->title, $item->ID) . (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';
        
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
    
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</div>';
    }
}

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

add_action('init', function(){
    register_block_type(
        __DIR__ .'/blocks/hero-estatein',
    );

    register_block_type(
        __DIR__ .'/blocks/cta',
    );

    register_block_type(
        __DIR__.'/blocks/featured-cards'
    );

    register_block_type(
        __DIR__.'/blocks/review-cards'
    );

    register_block_type(
        __DIR__ .'/blocks/faq-cards'
    );

    register_block_type(
        __DIR__ .'/blocks/footer-banner',
    );
});