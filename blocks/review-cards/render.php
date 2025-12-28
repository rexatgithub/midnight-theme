<?php
$paged = isset($_GET['paged'])? (int) $_GET['paged']: 1;

require_once get_template_directory().'/components/reviews/query.php';

$query = get_reviews($paged, 1);

if(!$query->have_posts()) return '';

echo paginated_cards(
    $query,
    'load_reviews',
    'testimonials',
    [
        'title' => 'What Our Clients Say',
        'sub_title' =>  'Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.'
    ],
    'components/reviews/review-card',
    [
        'label' => 'View All Testimonials',
        'link' => '/reviews'
    ]
);

wp_reset_postdata();
