<?php
$paged = isset($_GET['paged'])? (int) $_GET['paged']: 1;

require_once get_template_directory().'/components/featured-properties/query.php';

// Load 1 item initially (mobile-friendly), JavaScript will reload with 3 on desktop
$query = get_featured_properties($paged, 1);

if(!$query->have_posts()) return '';

echo paginated_cards(
    $query,
    'load_featured_properties',
    'features',
    [
        'title' => 'Featured Properties',
        'sub_title' =>  'Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein. Click “View Details” for more information.'
    ],
    'components/featured-properties/property-card',
    [
    'label' => 'View All Properties',
    'link' => '/properties'
    ]
);

wp_reset_postdata();
