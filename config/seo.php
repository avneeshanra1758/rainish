<?php
/**
 * SEO metadata for all main pages and optional per-service overrides.
 * Service pages auto-build strong Ghaziabad titles/descriptions via get_seo().
 */

$site_name = 'RAINISH INDIA';
$loc = 'Ghaziabad';

return [
    'default' => [
        'title'       => "Aluminium & uPVC Doors and Windows in $loc | $site_name",
        'description' => "Premium aluminium sliding doors & windows, aluminium glass railing, skylights and uPVC doors & windows in Ghaziabad from RAINISH INDIA — custom fabrication and professional installation.",
        'keywords'    => 'Aluminium Doors & Windows Ghaziabad, Aluminium Sliding Doors, Aluminium Windows, Aluminium Glass Railing, Skylights, uPVC Doors & Windows, RAINISH INDIA',
        'og_image'    => 'assets/images/hero/hero-main.jpg',
        'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
    ],
    'pages' => [
        'home' => [
            'title'       => "Premium Aluminium & uPVC Doors & Windows in Ghaziabad | $site_name",
            'description' => 'RAINISH INDIA offers premium aluminium sliding doors & windows, aluminium glass railing, skylights and modern uPVC systems in Ghaziabad. Get a free quote — call 8439435637.',
            'keywords'    => 'Aluminium Sliding Doors Ghaziabad, Aluminium Windows Ghaziabad, Aluminium Glass Railing, Skylights Ghaziabad, uPVC Sliding Windows, uPVC Sliding Doors, RAINISH INDIA',
            'og_title'    => 'Premium Aluminium & uPVC Doors & Windows in Ghaziabad | RAINISH INDIA',
            'og_description' => 'Modern architectural aluminium and uPVC doors & windows, glass railing and skylights for homes and commercial spaces in Ghaziabad.',
            'og_image'    => 'assets/images/hero/hero-main.jpg',
            'og_image_alt'=> 'Premium Aluminium Sliding Doors and Windows in Ghaziabad — RAINISH INDIA',
        ],
        'about' => [
            'title'       => "About $site_name | Aluminium & uPVC Doors and Windows in $loc",
            'description' => 'About RAINISH INDIA — professional aluminium & uPVC doors, windows, glass railing and skylight solutions in Wave City, Ghaziabad. Consultation, custom fabrication and installation.',
            'keywords'    => 'RAINISH INDIA, Aluminium Doors Windows Ghaziabad, Aluminium Glass Railing, Skylights, uPVC Windows Supplier Ghaziabad',
            'og_image'    => 'assets/images/about/about-hero.jpg',
        ],
        'services' => [
            'title'       => "Aluminium & uPVC Products in $loc | Doors, Windows, Railing & Skylights | $site_name",
            'description' => 'Browse RAINISH INDIA aluminium sliding doors & windows, glass railing, skylights and premium uPVC doors & windows in Ghaziabad — plus consultation, fabrication and installation.',
            'keywords'    => 'Aluminium Sliding Doors, Aluminium Windows, Aluminium Glass Railing, Skylights, uPVC Sliding Windows, uPVC Sliding Doors Ghaziabad',
            'og_image'    => 'assets/images/about/custom-fabrication.jpg',
        ],
        'aluminium' => [
            'title'       => "Aluminium Sliding Doors & Windows in $loc | Glass Railing & Skylights | $site_name",
            'description' => 'Premium aluminium sliding doors & windows, lift & slide, fold & slide, casement, glass railing and skylights in Ghaziabad by RAINISH INDIA. Custom sizes and professional installation.',
            'keywords'    => 'Aluminium Sliding Doors Ghaziabad, Aluminium Sliding Windows, Aluminium Windows, Aluminium Glass Railing, Skylights Ghaziabad',
            'og_image'    => 'assets/images/categories/aluminium-category.jpg',
            'og_image_alt'=> 'Aluminium Sliding Doors and Windows in Ghaziabad',
        ],
        'upvc-windows' => [
            'title'       => "uPVC Windows in $loc | Sliding, Casement & Tilt Turn | $site_name",
            'description' => 'Buy uPVC sliding, casement, tilt & turn and parallel windows in Ghaziabad from RAINISH INDIA — durable frames, smooth operation and professional installation. Enquire today.',
            'keywords'    => 'uPVC Windows in Ghaziabad, uPVC Sliding Windows Ghaziabad, uPVC Casement Windows, uPVC Doors & Windows',
            'og_image'    => 'assets/images/categories/upvc-windows-category.jpg',
        ],
        'upvc-doors' => [
            'title'       => "uPVC Doors in $loc | Sliding, French & Patio | $site_name",
            'description' => 'uPVC sliding, French, fold & slide, lift & slide and patio doors in Ghaziabad by RAINISH INDIA — practical comfort for homes and apartments with custom fabrication and installation.',
            'keywords'    => 'uPVC Sliding Doors Ghaziabad, uPVC French Doors, uPVC Patio Doors, uPVC Doors & Windows',
            'og_image'    => 'assets/images/categories/upvc-doors-category.jpg',
        ],
        'projects' => [
            'title'       => "Gallery | Aluminium Doors, Windows, Glass Railing & Skylights | $site_name",
            'description' => 'Gallery of aluminium sliding doors, windows, fold & slide systems, glass railing, skylights and uPVC products for modern homes and commercial buildings in Ghaziabad.',
            'keywords'    => 'Aluminium Sliding Doors Gallery, Aluminium Glass Railing, Skylights Gallery, uPVC Windows Projects Ghaziabad',
            'og_image'    => 'assets/images/projects/project-sliding-doors-01.jpg',
        ],
        'contact' => [
            'title'       => "Contact $site_name | Aluminium & uPVC Doors Quote — Wave City, $loc",
            'description' => 'Contact RAINISH INDIA for aluminium sliding doors & windows, glass railing, skylights and uPVC systems in Ghaziabad. Visit Plot No. 160, Sadikpur, Near SKA DIVINE, Wave City. Call 8439435637.',
            'keywords'    => 'RAINISH INDIA Contact, Aluminium Sliding Doors Quote Ghaziabad, uPVC Windows Contact Wave City',
            'og_image'    => 'assets/images/about/about-hero.jpg',
            'og_title'    => 'Contact RAINISH INDIA | Get a Free Quote in Ghaziabad',
            'og_description' => 'Call, WhatsApp or visit Sadikpur, Wave City for premium aluminium and uPVC doors and windows in Ghaziabad.',
        ],
        'locations' => [
            'title'       => "Aluminium & uPVC Doors Near You in $loc NCR | $site_name",
            'description' => 'RAINISH INDIA serves Wave City, Indirapuram, Vaishali, Raj Nagar Extension and more across Ghaziabad & NCR with aluminium and uPVC doors, windows, glass railing and skylights.',
            'keywords'    => 'Aluminium Doors Near Me Ghaziabad, Aluminium Sliding Windows Indirapuram, uPVC Windows Wave City',
        ],
    ],
    'services' => [],
];
