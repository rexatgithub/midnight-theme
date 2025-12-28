<?php
    add_action('wp_ajax_load_reviews', 'load_reviews');
    add_action('wp_ajax_nopriv_load_reviews', 'load_reviews');

    function load_reviews(){
        $paged = intval($_POST['page'] ?? 1);
        $per_page = intval($_POST['per_page'] ?? 3);

        require_once get_template_directory(). '/components/reviews/query.php';

        $query = get_reviews($paged, $per_page);

        ob_start();

        echo card_item($query, 'components/reviews/review-card',[
            'label' => 'View All Testimonials',
            'link' => '/reviews'
        ]);

        wp_reset_postdata();

        wp_send_json_success([
            'html' => ob_get_clean()
        ]);
    }
?>