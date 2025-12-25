<?php

function get_reviews($paged = 1, $per_page = 3){
    return new WP_Query([
        'post_type' => 'review',
        'posts_per_page' => $per_page,
        'paged' => $paged,
        'nopaging' => false
    ]);
}