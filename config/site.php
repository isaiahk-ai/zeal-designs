<?php

return [
    'name'         => 'Zeal Designs',
    'tagline'      => 'Custom furniture and fitted interiors',
    'town'         => 'Nairobi',
    'service_area' => 'Kenya',

    'phone'        => '0711979863',
    'whatsapp'     => '254711979863',   // digits only, e.g. '254712345678'
    'email'        => env('SITE_EMAIL', ''),

    // TODO: set this once the expo website exists. Empty = link is hidden.
    'expo_url'     => '',

    // Real photographs of Zeal's own work. Empty until supplied —
    // the hero then renders as a clean text hero, and the about panel
    // shows a labelled placeholder. Never use stock or supplier images here.
    'hero_image'   => 'images/work/celin-resized.jpg',
    'hero_alt'     => 'White gypsum ceiling with recessed timber slat accents and a square wood-panel inlay, crafted by Zeal Designs.',

    'about_image'  => 'images/work/about-workshop.jpg',
    'about_alt'    => 'Work in progress on site: a slatwall display unit being fitted, with tools and wiring visible, built by Zeal Designs.',

    // Catalogue photos for furniture items, keyed by item slug.
    // Items without an entry render as text-only cards.
    'furniture_photos' => [
        'wardrobes' => [
            'src' => 'images/work/about-wardrobe.jpg',
            'alt' => 'White fitted wardrobe with open shelves and drawers.',
        ],
        'dressing-tables' => [
            'src' => 'images/work/furniture-dressing-table.jpg',
            'alt' => 'Wooden dressing table with mirror and storage drawers.',
        ],
        'tv-stands' => [
            'src' => 'images/work/furniture-tv-stand.jpg',
            'alt' => 'Floating TV console with drawers mounted below the screen.',
        ],
        'study-desks' => [
            'src' => 'images/work/about-study.jpg',
            'alt' => 'Study desk with overhead cabinets and shelving above.',
        ],
        'shelving-units' => [
            'src' => 'images/work/furniture-shelving.jpg',
            'alt' => 'Grey wardrobe interior fitted with shelves and drawers.',
        ],
    ],

    // About page image column — recent work shown beside the story.
    // Swap or append entries as new photos arrive. w/h prevent layout shift.
    'about_gallery' => [
        [
            'src'     => 'images/work/about-wardrobe.jpg',
            'w'       => 720,
            'h'       => 960,
            'alt'     => 'Open white fitted wardrobe with shelves and drawers, built by Zeal Designs.',
            'caption' => 'Fitted wardrobe with shelves and drawers',
        ],
        [
            'src'     => 'images/work/about-study.jpg',
            'w'       => 1400,
            'h'       => 788,
            'alt'     => 'Wooden overhead cabinets above a study desk, built by Zeal Designs.',
            'caption' => 'Overhead cabinets and study desk',
        ],
        [
            'src'     => 'images/work/about-tv-unit.jpg',
            'w'       => 787,
            'h'       => 1400,
            'alt'     => 'TV wall unit with smoked glass doors and grey drawers by Zeal Designs.',
            'caption' => 'TV wall unit with smoked-glass doors',
        ],
        [
            'src'     => 'images/work/about-bathroom.jpg',
            'w'       => 679,
            'h'       => 1209,
            'alt'     => 'Grey-tiled bathroom with shower enclosure fitted by Zeal Designs.',
            'caption' => 'Bathroom tiling and fittings',
        ],
    ],
];