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
    'about_image'  => 'images/work/wardrobe.jpeg',
    'about_alt'    => 'Fitted wardrobe with sliding doors, built by Zeal Designs in Nairobi.',
];