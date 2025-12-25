<?php

function get_featured_properties($paged = 1, $per_page = 3){
    return new WP_Query([
        'post_type' => 'property',
        'posts_per_page' => $per_page,
        'paged' => $paged,
        'nopaging' => false,
        'meta_query' => [
            [
                'key' => 'is_featured',
                'value' => 1,
                'compare' => '='
            ]
        ]
    ]);
}