<?php
$paged = isset($_GET['paged'])? (int) $_GET['paged']: 1;

require_once get_template_directory().'/components/faqs/query.php';

$query = get_faqs($paged, 1);

if(!$query->have_posts()) return '';

echo paginated_cards(
    $query,
    'load_faqs',
    'faq',
    [
        'title' => 'Frequently Ask Questions',
        'sub_title' =>  ' Find answers to common questions about Estatein\'s services, property listings, and the real estate process. We\'re here to provide clarity and assist you every step of the way.'
    ],
    'components/faqs/faq-card',
    [
        'label' => 'View All FAQ\'s',
        'link' => '/faq'
    ]
);

wp_reset_postdata();
