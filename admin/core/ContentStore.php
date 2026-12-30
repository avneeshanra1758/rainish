<?php
/**
 * JSON content store — single source of truth for CMS-managed data.
 * Front-end bootstrap merges these files over PHP config defaults.
 */

declare(strict_types=1);

final class ContentStore
{
    private static function path(string $key): string
    {
        return admin_config()['content_path'] . '/' . $key . '.json';
    }

    public static function get(string $key, $default = [])
    {
        $file = self::path($key);
        if (!is_file($file)) {
            return $default;
        }
        $data = json_decode((string) file_get_contents($file), true);
        return is_array($data) ? $data : $default;
    }

    public static function put(string $key, array $data): bool
    {
        $dir = admin_config()['content_path'];
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        self::backup($key);

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($json === false) {
            return false;
        }

        $tmp = self::path($key) . '.tmp';
        if (file_put_contents($tmp, $json . "\n", LOCK_EX) === false) {
            return false;
        }
        return rename($tmp, self::path($key));
    }

    public static function backup(string $key): void
    {
        $file = self::path($key);
        if (!is_file($file)) {
            return;
        }
        $dir = admin_config()['backups_path'] . '/' . date('Y-m-d');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $dest = $dir . '/' . $key . '-' . date('His') . '.json';
        @copy($file, $dest);
    }

    public static function exists(string $key): bool
    {
        return is_file(self::path($key));
    }

    /** First-run: copy existing PHP configs into storage/content */
    public static function seedFromConfigs(): void
    {
        $root = dirname(__DIR__, 2);

        $map = [
            'site'     => $root . '/config/site.php',
            'services' => $root . '/config/services.php',
            'seo'      => $root . '/config/seo.php',
            'contact'  => $root . '/config/contact.php',
            'locations'=> $root . '/config/locations-seed.php',
        ];

        foreach ($map as $key => $phpFile) {
            if (self::exists($key) || !is_file($phpFile)) {
                continue;
            }
            $data = require $phpFile;
            if (is_array($data)) {
                /* Merge enrichment into services so admin edits one place */
                if ($key === 'services') {
                    $enrichFile = $root . '/config/service-enrichment.php';
                    if (is_file($enrichFile)) {
                        $enrich = require $enrichFile;
                        if (is_array($enrich)) {
                            foreach ($enrich as $slug => $extra) {
                                if (isset($data[$slug]) && is_array($extra)) {
                                    $data[$slug] = array_merge($data[$slug], $extra);
                                }
                            }
                        }
                    }
                }
                self::put($key, $data);
            }
        }

        if (!self::exists('gallery')) {
            self::put('gallery', self::defaultGallery());
        }

        if (!self::exists('pages')) {
            self::put('pages', self::defaultPages());
        } else {
            self::upgradePages();
        }
    }

    public static function pageDefaults(?string $key = null): array
    {
        $all = self::defaultPages();
        if ($key === null) {
            return $all;
        }
        return $all[$key] ?? [];
    }

    /** Merge newly added page fields into existing CMS pages.json */
    public static function upgradePages(): void
    {
        $defaults = self::defaultPages();
        $pages = self::get('pages', []);
        $changed = false;

        foreach ($defaults as $key => $def) {
            if (!isset($pages[$key]) || !is_array($pages[$key])) {
                $pages[$key] = $def;
                $changed = true;
                continue;
            }
            foreach ($def as $field => $value) {
                if (!array_key_exists($field, $pages[$key])) {
                    $pages[$key][$field] = $value;
                    $changed = true;
                }
            }
        }

        if ($changed) {
            self::put('pages', $pages);
        }
    }

    private static function defaultGallery(): array
    {
        return [
            ['img' => 'project-sliding-doors-01.jpg', 'title' => 'Aluminium Sliding Doors', 'cat' => 'aluminium', 'label' => 'Aluminium'],
            ['img' => 'project-lift-slide-01.jpg', 'title' => 'Aluminium Lift & Slide Doors', 'cat' => 'aluminium', 'label' => 'Aluminium'],
            ['img' => 'project-fold-slide-01.jpg', 'title' => 'Aluminium Fold & Slide Doors', 'cat' => 'aluminium', 'label' => 'Aluminium'],
            ['img' => 'project-villa-01.jpg', 'title' => 'Aluminium Windows — Villa', 'cat' => 'residential', 'label' => 'Residential'],
            ['img' => 'project-upvc-windows-01.jpg', 'title' => 'uPVC Sliding Windows', 'cat' => 'upvc', 'label' => 'uPVC'],
            ['img' => 'project-apartment-01.jpg', 'title' => 'Modern Apartment Windows', 'cat' => 'residential', 'label' => 'Residential'],
            ['img' => 'project-glass-railing-01.jpg', 'title' => 'Aluminium Glass Railing', 'cat' => 'railing', 'label' => 'Glass Railing'],
            ['img' => 'project-skylights-01.jpg', 'title' => 'Architectural Skylights', 'cat' => 'skylights', 'label' => 'Skylights'],
            ['img' => 'project-commercial-01.jpg', 'title' => 'Commercial Building Glazing', 'cat' => 'commercial', 'label' => 'Commercial'],
            ['img' => 'project-office-01.jpg', 'title' => 'Office Aluminium Openings', 'cat' => 'commercial', 'label' => 'Commercial'],
            ['img' => 'project-hotel-01.jpg', 'title' => 'Hospitality Glass Openings', 'cat' => 'commercial', 'label' => 'Commercial'],
            ['img' => 'project-architectural-01.jpg', 'title' => 'Modern Architectural Project', 'cat' => 'aluminium', 'label' => 'Aluminium'],
        ];
    }

    private static function defaultPages(): array
    {
        return [
            'home' => [
                'hero_video' => 'assets/videos/hero.mp4',
                'hero_poster' => 'assets/images/hero/hero-main.jpg',
                'hero_fallback_image' => 'assets/images/hero/hero-main.jpg',
                'hero_title' => 'Premium Aluminium & uPVC<br> Doors & Windows',
                'hero_sub' => 'Modern architectural solutions for homes & commercial spaces — aluminium sliding doors & windows, glass railing, skylights and premium uPVC systems.',
                'hero_pills' => ['Aluminium Sliding Doors', 'Glass Railing & Skylights', 'uPVC Windows & Doors'],
                'hero_btn_primary' => 'Get a Free Quote',
                'hero_btn_whatsapp' => 'WhatsApp Us',
                'hero_btn_explore' => 'Explore Products',
                'hero_wa_message' => 'Hello RAINISH INDIA, I need Aluminium Sliding Doors and Windows in Ghaziabad.',

                'trust_items' => [
                    ['icon' => 'fa-solid fa-door-open', 'title' => 'Aluminium Focus', 'text' => 'Sliding doors & windows first'],
                    ['icon' => 'fa-solid fa-ruler-combined', 'title' => 'Custom Designs', 'text' => 'Made to your opening size'],
                    ['icon' => 'fa-solid fa-layer-group', 'title' => 'uPVC Systems', 'text' => 'Windows, doors & patio access'],
                    ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Pro Installation', 'text' => 'Smooth, durable everyday use'],
                ],

                'intro_eyebrow' => 'About RAINISH INDIA',
                'intro_title' => 'Aluminium & uPVC Doors, Windows, Glass Railing & Skylights',
                'intro_lead' => 'We provide premium aluminium sliding doors and windows, architectural glass railing, skylights and modern uPVC systems for homes, villas, apartments, offices and commercial projects.',
                'intro_body' => 'From consultation and site measurement to custom fabrication and professional installation, every recommendation stays practical — the right product for each opening, finished for modern Indian architecture.',
                'intro_points' => ['Free product consultation', 'Custom sizes & designs', 'Professional installation'],
                'intro_image' => 'assets/images/about/about-workspace.jpg',
                'intro_badge_title' => 'Precision Fit',
                'intro_badge_text' => 'Measured · Fabricated · Installed',
                'intro_btn_primary' => 'About Us',
                'intro_btn_secondary' => 'View Aluminium',

                'products_eyebrow' => 'Product Range',
                'products_title' => 'Aluminium First — Then uPVC',
                'products_sub' => 'Premium aluminium sliding doors & windows lead the range, followed by glass railing, skylights and modern uPVC systems.',

                'aluminium_eyebrow' => 'Featured Aluminium',
                'aluminium_title' => 'Sliding Doors & Windows First',
                'aluminium_sub' => 'Premium aluminium systems for modern façades — starting with sliding doors and windows.',

                'upvc_eyebrow' => 'uPVC Collection',
                'upvc_title' => 'Premium uPVC Doors & Windows',
                'upvc_sub' => 'Modern residential systems with smooth operation, low maintenance and energy-conscious comfort.',

                'why_eyebrow' => 'Why Choose Us',
                'why_title' => 'Built for Modern Architecture',
                'why_items' => [
                    ['icon' => 'fa-solid fa-door-open', 'title' => 'Premium Aluminium Solutions', 'text' => 'Sliding doors, windows, railings and skylights with a refined architectural finish.'],
                    ['icon' => 'fa-solid fa-window-restore', 'title' => 'Modern uPVC Systems', 'text' => 'Comfort-focused windows and doors for apartments, homes and everyday living.'],
                    ['icon' => 'fa-solid fa-pen-ruler', 'title' => 'Customised Designs', 'text' => 'Sizes, finishes and configurations matched to your openings and project brief.'],
                    ['icon' => 'fa-solid fa-gem', 'title' => 'Quality Materials', 'text' => 'Durable systems selected for smooth operation and long-term outdoor performance.'],
                    ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Professional Installation', 'text' => 'Careful fitting focused on alignment, sealing and everyday usability.'],
                    ['icon' => 'fa-solid fa-building', 'title' => 'Residential & Commercial', 'text' => 'Homes, villas, offices, hotels, retail spaces and modern architectural projects.'],
                ],

                'apps_eyebrow' => 'Applications',
                'apps_title' => 'Spaces We Design For',
                'apps_sub' => 'Aluminium and uPVC solutions for residential, commercial and architectural projects.',
                'apps_items' => [
                    ['image' => 'assets/images/applications/luxury-homes.jpg', 'label' => 'Residential Homes'],
                    ['image' => 'assets/images/applications/apartments.jpg', 'label' => 'Apartments'],
                    ['image' => 'assets/images/applications/villas.jpg', 'label' => 'Villas'],
                    ['image' => 'assets/images/applications/offices.jpg', 'label' => 'Offices'],
                    ['image' => 'assets/images/applications/commercial.jpg', 'label' => 'Commercial Buildings'],
                    ['image' => 'assets/images/applications/hotels.jpg', 'label' => 'Hotels'],
                    ['image' => 'assets/images/applications/retail.jpg', 'label' => 'Retail Spaces'],
                    ['image' => 'assets/images/applications/balconies-terraces.jpg', 'label' => 'Balconies & Terraces'],
                ],

                'process_eyebrow' => 'Our Process',
                'process_title' => 'From Consultation to Installation',
                'process_steps' => [
                    ['num' => '01', 'title' => 'Consult', 'text' => 'Openings, design preference and timeline.'],
                    ['num' => '02', 'title' => 'Measure', 'text' => 'Accurate on-site survey before fabrication.'],
                    ['num' => '03', 'title' => 'Select', 'text' => 'Aluminium or uPVC, finishes and hardware.'],
                    ['num' => '04', 'title' => 'Fabricate', 'text' => 'Made-to-measure with fit and finish focus.'],
                    ['num' => '05', 'title' => 'Install', 'text' => 'Delivery and professional installation.'],
                ],

                'gallery_eyebrow' => 'Gallery',
                'gallery_title' => 'Doors, Windows, Railings & Skylights',

                'cta_eyebrow' => 'Start Your Project',
                'cta_title' => 'Need Aluminium Sliding Doors or uPVC Windows?',
                'cta_text' => 'Enquire now for a free quote — share opening photos on WhatsApp or visit us at Sadikpur, Wave City.',
            ],
            'about' => [
                'hero_eyebrow'  => 'About Us',
                'hero_title'    => 'Premium Aluminium & uPVC Doors and Windows',
                'hero_lead'     => 'RAINISH INDIA provides aluminium sliding doors & windows, aluminium glass railing, architectural skylights and modern uPVC systems for residential and commercial spaces.',
                'hero_image'    => 'assets/images/about/about-hero.jpg',
                'section_title' => 'Aluminium-Focused Architectural Products',
                'section_lead'  => 'Based in Wave City, Ghaziabad, we help homeowners, architects, interior designers and builders specify premium aluminium and uPVC doors and windows that suit modern Indian architecture.',
                'section_body'  => '<p>Our product range centres on aluminium sliding doors and windows, lift &amp; slide and fold &amp; slide systems, aluminium glass railing, skylights and a complete uPVC window and door collection — with custom sizes, quality materials and professional installation.</p><p>We keep recommendations practical. Each opening is reviewed for use, design intent and everyday operation so aluminium or uPVC is chosen for the right reason — durability, smooth performance, natural light and a modern architectural finish.</p>',
                'section_image' => 'assets/images/about/about-workspace.jpg',
                'values_eyebrow'=> 'What We Offer',
                'values_title'  => 'From Enquiry to Installation',
                'values' => [
                    ['title' => 'Premium Aluminium Solutions', 'text' => 'Sliding doors & windows, casements, lift & slide, fold & slide, French doors and more.'],
                    ['title' => 'Aluminium Glass Railing', 'text' => 'Clean architectural finishes for balconies, staircases and terraces.'],
                    ['title' => 'Architectural Skylights', 'text' => 'Daylight solutions for residential and commercial interiors.'],
                    ['title' => 'Modern uPVC Systems', 'text' => 'Sliding, casement, tilt & turn windows and a full door range for everyday comfort.'],
                    ['title' => 'Customised Designs', 'text' => 'Made-to-measure sizes, finishes and configurations for real openings.'],
                    ['title' => 'Professional Installation', 'text' => 'Careful fitting with attention to alignment, sealing and smooth operation.'],
                ],
                'closing_title' => 'Clear Consultation & Enquiry',
                'closing_body'  => '<p>Whether you need aluminium sliding doors for a villa terrace, uPVC windows for an apartment, glass railing for a balcony or skylights for a bright interior, we keep communication clear: what is recommended, why it suits the opening, and how measurement, fabrication and installation will proceed.</p><p>Visit us at Plot No. 160, Sadikpur, Near SKA DIVINE, Wave City, Ghaziabad — or call and WhatsApp to begin a consultation.</p>',
            ],
            'projects' => [
                'hero_eyebrow' => 'Gallery',
                'hero_title'   => 'Aluminium Doors, Windows, Glass Railing & Skylights',
                'hero_lead'    => 'Product-focused inspiration for modern homes, apartments, offices and commercial buildings.',
                'hero_image'   => 'assets/images/projects/project-sliding-doors-01.jpg',
            ],
            'contact' => [
                'hero_eyebrow' => 'Contact',
                'hero_title'   => 'Get in Touch',
                'hero_lead'    => 'Call, WhatsApp or visit our Wave City showroom for aluminium & uPVC doors and windows.',
            ],
        ];
    }
}
