<?php
    add_action('wp_ajax_load_faqs', 'load_faqs');
    add_action('wp_ajax_nopriv_load_faqs', 'load_faqs');

    function load_faqs(){
        $paged = intval($_POST['page'] ?? 1);
           $per_page = intval($_POST['per_page'] ?? 3);

        require_once get_template_directory(). '/components/faqs/query.php';

        $query = get_faqs($paged, $per_page);

        ob_start();
         
        echo card_item($query, 'components/faqs/faq-card',[
            'label' => 'View All FAQ\'s',
            'link' => '/faq'
        ]);

        wp_reset_postdata();

        wp_send_json_success([
            'html' => ob_get_clean()
        ]);
    }
?>