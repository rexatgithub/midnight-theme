<?php
    add_action('wp_ajax_load_featured_properties', 'load_featured_properties');
    add_action('wp_ajax_nopriv_load_featured_properties', 'load_featured_properties');

    function load_featured_properties(){
        $paged = intval($_POST['page'] ?? 1);
        $per_page = intval($_POST['per_page'] ?? 3); // Default to 3, but can be overridden

        require_once get_template_directory(). '/components/featured-properties/query.php';

        $query = get_featured_properties($paged, $per_page);

        ob_start();

        echo card_item($query, 'components/featured-properties/property-card',[
            'label' => 'View All Properties',
            'link' => '/properties'
        ]);

        wp_reset_postdata();

        wp_send_json_success([
            'html' => ob_get_clean()
        ]);
    }
?>