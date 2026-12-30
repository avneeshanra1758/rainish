<?php
/**
 * RAINISH INDIA — Central site configuration
 * Edit this file to update company-wide details across the website.
 */

return [
    'company_name'   => 'RAINISH INDIA',
    'tagline'        => 'Premium Aluminium & uPVC Doors & Windows',
    'short_desc'     => 'Premium aluminium sliding doors & windows, aluminium glass railing, skylights and modern uPVC systems for homes, villas, offices and commercial spaces.',
    'website_name'   => 'RAINISH INDIA',
    'base_url'       => '', // Live pe full URL set karein agar chaho: https://www.rainish.in  (trailing slash mat lagayein). Blank = auto-detect (recommended).
    'logo'           => 'assets/images/icons/logo.png',
    'logo_light'     => 'assets/images/icons/logo-light.png',
    'favicon'        => 'assets/images/icons/favicon.png',

    'phones' => [
        'primary'   => '8439435637',
        'secondary' => '7011213524',
    ],
    'phone_links' => [
        'primary'   => 'tel:+918439435637',
        'secondary' => 'tel:+917011213524',
    ],
    'whatsapp' => [
        'number'  => '918439435637',
        'display' => '8439435637',
        'url'     => 'https://wa.me/918439435637',
    ],
    'email' => 'info@rainish.in',

    /* Local SEO / schema — Wave City, Ghaziabad (Sadikpur, Near SKA DIVINE) */
    'geo' => [
        'latitude'  => 28.6678,
        'longitude' => 77.4462,
    ],

    'address' => [
        'line1'    => 'Plot No. 160, Sadikpur',
        'line2'    => 'Near SKA DIVINE, Wave City',
        'city'     => 'GHAZIABAD',
        'state'    => 'UTTAR PRADESH',
        'pincode'  => '201002',
        'full'     => 'Plot No. 160, Sadikpur, Near SKA DIVINE, Wave City, Ghaziabad, Uttar Pradesh-201002',
        'maps_embed' => 'https://www.google.com/maps?q=Plot+No.+160+Sadikpur+Near+SKA+DIVINE+Wave+City+Ghaziabad+201002&output=embed',
        'maps_link'  => 'https://www.google.com/maps/search/?api=1&query=Plot+No.+160+Sadikpur+Near+SKA+DIVINE+Wave+City+Ghaziabad+201002',
    ],

    'business_hours' => [
        'weekdays' => 'Mon – Sat: 10:00 AM – 7:00 PM',
        'sunday'   => 'Sunday: By Appointment',
    ],

    'social' => [
        'facebook'  => '#',
        'instagram' => '#',
        'linkedin'  => '#',
        'youtube'   => '#',
    ],

    'cta' => [
        'primary'     => 'Get a Free Consultation',
        'quote'       => 'Get a Free Quote',
        'whatsapp'    => 'WhatsApp Us',
        'call'        => 'Call Now',
        'expert'      => 'Talk to Our Expert',
        'explore'     => 'Explore Products',
    ],

    'nav' => [
        ['label' => 'Home',       'url' => 'index.php',              'key' => 'home'],
        ['label' => 'About',      'url' => 'about.php',              'key' => 'about'],
        ['label' => 'Aluminium',  'url' => 'aluminium-windows.php',  'key' => 'aluminium', 'children' => [
            ['label' => 'Aluminium Casement Windows',          'url' => 'services/aluminium-casement-windows.php',          'image' => 'assets/images/aluminium/aluminium-casement-window.jpg'],
            ['label' => 'Aluminium Vertical Sliding Window',   'url' => 'services/aluminium-vertical-sliding-windows.php',  'image' => 'assets/images/aluminium/aluminium-vertical-sliding-window.jpg'],
            ['label' => 'Aluminium Tilt & Turn Window',        'url' => 'services/aluminium-tilt-turn-windows.php',         'image' => 'assets/images/aluminium/aluminium-tilt-turn-window.jpg'],
            ['label' => 'Aluminium Parallel Window',           'url' => 'services/aluminium-parallel-windows.php',          'image' => 'assets/images/aluminium/aluminium-parallel-window.jpg'],
            ['label' => 'Aluminium Pivot Window',              'url' => 'services/aluminium-pivot-windows.php',             'image' => 'assets/images/aluminium/aluminium-pivot-window.jpg'],
            ['label' => 'Aluminium Railing',                   'url' => 'services/aluminium-railing.php',                   'image' => 'assets/images/aluminium/aluminium-railing.jpg'],
            ['label' => 'Aluminium Perfection Slide Door',     'url' => 'services/aluminium-perfection-slide-doors.php',    'image' => 'assets/images/aluminium/aluminium-perfection-slide-door.jpg'],
            ['label' => 'Aluminium Pocket Sliding Door',       'url' => 'services/aluminium-pocket-sliding-doors.php',      'image' => 'assets/images/aluminium/aluminium-pocket-sliding-door.jpg'],
            ['label' => 'Aluminium Sliding Door',              'url' => 'services/aluminium-sliding-doors.php',             'image' => 'assets/images/aluminium/aluminium-sliding-door.jpg'],
            ['label' => 'Aluminium Lift & Slide Door',         'url' => 'services/aluminium-lift-slide-doors.php',          'image' => 'assets/images/aluminium/aluminium-lift-slide-door.jpg'],
            ['label' => 'Aluminium Fold & Slide Door',         'url' => 'services/aluminium-fold-slide-doors.php',          'image' => 'assets/images/aluminium/aluminium-fold-slide-door.jpg'],
            ['label' => 'Aluminium Synchronized Sliding Door', 'url' => 'services/aluminium-synchronized-sliding-doors.php','image' => 'assets/images/aluminium/aluminium-synchronized-sliding-door.jpg'],
            ['label' => 'Aluminium French Door',               'url' => 'services/aluminium-french-doors.php',              'image' => 'assets/images/aluminium/aluminium-french-door.jpg'],
            ['label' => 'Aluminium Glass Railing',             'url' => 'services/aluminium-glass-railing.php',             'image' => 'assets/images/aluminium/aluminium-glass-railing.jpg'],
            ['label' => 'Skylights',                           'url' => 'services/skylights.php',                           'image' => 'assets/images/aluminium/skylights.jpg'],
        ]],
        ['label' => 'uPVC',       'url' => 'upvc-windows.php',       'key' => 'upvc', 'children' => [
            ['label' => 'uPVC Sliding Windows Series',   'url' => 'services/upvc-sliding-windows.php',          'image' => 'assets/images/upvc/upvc-sliding-window.jpg'],
            ['label' => 'uPVC Casement Windows Series',  'url' => 'services/upvc-casement-windows.php',         'image' => 'assets/images/upvc/upvc-casement-window.jpg'],
            ['label' => 'uPVC Vertical Sliding Windows', 'url' => 'services/upvc-vertical-sliding-windows.php', 'image' => 'assets/images/upvc/upvc-vertical-sliding-window.jpg'],
            ['label' => 'uPVC Tilt & Turn Windows',      'url' => 'services/upvc-tilt-turn-windows.php',        'image' => 'assets/images/upvc/upvc-tilt-turn-window.jpg'],
            ['label' => 'uPVC Parallel Windows',         'url' => 'services/upvc-parallel-windows.php',         'image' => 'assets/images/upvc/upvc-parallel-window.jpg'],
            ['label' => 'uPVC Twin-sash Windows',        'url' => 'services/upvc-twin-sash-windows.php',        'image' => 'assets/images/upvc/upvc-twin-sash-window.jpg'],
            ['label' => 'uPVC Sliding Doors',            'url' => 'services/upvc-sliding-doors.php',            'image' => 'assets/images/doors/upvc-sliding-door.jpg'],
            ['label' => 'uPVC Invisi Fold Doors',        'url' => 'services/upvc-invisi-fold-doors.php',        'image' => 'assets/images/doors/upvc-invisi-fold-door.jpg'],
            ['label' => 'uPVC Fold & Slide Door',        'url' => 'services/upvc-fold-slide-doors.php',         'image' => 'assets/images/doors/upvc-fold-slide-door.jpg'],
            ['label' => 'uPVC Casement Doors',           'url' => 'services/upvc-casement-doors.php',           'image' => 'assets/images/doors/upvc-casement-door.jpg'],
            ['label' => 'uPVC Twinsash Door',            'url' => 'services/upvc-twin-sash-doors.php',          'image' => 'assets/images/doors/upvc-twin-sash-door.jpg'],
            ['label' => 'uPVC Lift & Slide Doors',       'url' => 'services/upvc-lift-slide-doors.php',         'image' => 'assets/images/doors/upvc-lift-slide-door.jpg'],
            ['label' => 'uPVC Heavy Duty Patio Door',    'url' => 'services/upvc-heavy-duty-patio-doors.php',   'image' => 'assets/images/doors/upvc-heavy-duty-patio-door.jpg'],
            ['label' => 'uPVC French Doors',             'url' => 'services/upvc-french-doors.php',             'image' => 'assets/images/doors/upvc-french-door.jpg'],
            ['label' => 'uPVC Low Threshold Door',       'url' => 'services/upvc-low-threshold-doors.php',      'image' => 'assets/images/doors/upvc-low-threshold-door.jpg'],
        ]],
        ['label' => 'Products',   'url' => 'services.php',           'key' => 'services'],
        ['label' => 'Locations',  'url' => 'locations/',             'key' => 'locations'],
        ['label' => 'Gallery',    'url' => 'projects.php',           'key' => 'projects'],
        ['label' => 'Contact',    'url' => 'contact.php',            'key' => 'contact'],
    ],
];
