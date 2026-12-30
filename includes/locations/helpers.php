<?php
/**
 * Location SEO helpers + unique content builder
 * Loaded from bootstrap after configs.
 */

function rainish_depth_prefix(): string
{
    // Relative depth kept for rare cases; prefer rainish_web_root() for assets/links.
    static $prefix = null;
    if ($prefix !== null) {
        return $prefix;
    }
    $uri = str_replace('\\', '/', parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?? '');
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

    // Pretty URL: /rainish/locations/some-slug/ → need to go up 2 levels
    if (preg_match('#/locations/[a-z0-9\-]+/?$#i', $uri)) {
        $prefix = '../../';
        return $prefix;
    }
    if (strpos($script, '/services/') !== false || strpos($script, '/locations/') !== false) {
        $prefix = '../';
    } else {
        $prefix = '';
    }
    return $prefix;
}

function location_url(string $slug = ''): string
{
    $base = rainish_web_root() . '/locations/';
    if ($slug === '') {
        return $base;
    }
    return $base . rawurlencode($slug) . '/';
}

function get_location(string $slug): ?array
{
    global $LOCATIONS;
    return $LOCATIONS[$slug] ?? null;
}

function locations_by_region(string $region): array
{
    global $LOCATIONS;
    return array_filter($LOCATIONS, fn($l) => ($l['region'] ?? '') === $region);
}

function related_location_items(array $location, int $limit = 6): array
{
    global $LOCATIONS;
    $items = [];
    foreach (($location['related_locations'] ?? []) as $slug) {
        if (isset($LOCATIONS[$slug])) {
            $items[$slug] = $LOCATIONS[$slug];
        }
        if (count($items) >= $limit) {
            break;
        }
    }
    return $items;
}

function location_related_services(array $location, int $limit = 5): array
{
    global $SERVICES;
    $slugs = $location['related_services'] ?? [];
    $out = [];
    foreach ($slugs as $slug) {
        if (isset($SERVICES[$slug])) {
            $out[$slug] = $SERVICES[$slug];
        }
        if (count($out) >= $limit) {
            break;
        }
    }
    return $out;
}

/**
 * Expand compact seed rows into full SEO location records with unique copy.
 */
function rainish_expand_location(array $seed): array
{
    $name = $seed['name'];
    $slug = $seed['slug'];
    $city = $seed['city'];
    $region = $seed['region'];
    $type = $seed['type']; // villa|apartment|mixed|commercial|industrial|township|delhi
    $focus = $seed['focus']; // aluminium-windows|upvc-windows|aluminium-doors|upvc-doors|mixed
    $traits = $seed['traits']; // array of property notes
    $apps = $seed['apps'];

    $primaryMap = [
        'aluminium-windows' => "Aluminium Windows in {$name}",
        'upvc-windows'      => "uPVC Windows in {$name}",
        'aluminium-doors'   => "Aluminium Doors in {$name}",
        'upvc-doors'        => "uPVC Doors in {$name}",
        'mixed'             => "Aluminium & uPVC Windows in {$name}",
    ];
    $primary = $primaryMap[$focus] ?? "Aluminium & uPVC Windows in {$name}";

    $titleVariants = [
        "Aluminium & uPVC Windows in {$name} | RAINISH INDIA",
        "Aluminium Windows & Doors in {$name} | RAINISH INDIA",
        "uPVC Windows & Doors in {$name} | RAINISH INDIA",
        "Window & Door Solutions in {$name} | RAINISH INDIA",
        "Custom Aluminium & uPVC Fenestration in {$name} | RAINISH INDIA",
    ];
    $title = $titleVariants[crc32($slug) % count($titleVariants)];

    $metaVariants = [
        "Looking for aluminium or uPVC windows and doors in {$name}? RAINISH INDIA offers custom fabrication, measurement and installation for homes and commercial spaces.",
        "RAINISH INDIA supplies aluminium & uPVC windows and doors in {$name}, {$city}. Get consultation, site measurement and professional installation support.",
        "Explore aluminium sliding doors, uPVC windows and custom fenestration for properties in {$name}. Speak with RAINISH INDIA for a free consultation.",
        "Custom-sized aluminium and uPVC window & door solutions for {$name}. Call RAINISH INDIA for product guidance and site measurement.",
    ];
    $meta = $metaVariants[crc32($slug . 'm') % count($metaVariants)];
    if (strlen($meta) > 165) {
        $meta = substr($meta, 0, 157) . '…';
    }

    $intro = rainish_loc_intro($name, $city, $type, $traits, $slug);
    $solutions = rainish_loc_solutions($name, $type, $traits);
    $aluWin = rainish_loc_alu_windows($name, $type, $slug);
    $aluDoor = rainish_loc_alu_doors($name, $type, $slug);
    $upvcWin = rainish_loc_upvc_windows($name, $type, $slug);
    $upvcDoor = rainish_loc_upvc_doors($name, $type, $slug);
    $custom = rainish_loc_custom($name, $city);
    $install = rainish_loc_install($name);
    $why = rainish_loc_why($name);
    $faq = rainish_loc_faq($name, $type, $slug);
    $card = $seed['card'] ?? "Aluminium and uPVC window & door solutions for homes and commercial spaces in {$name}.";

    $heroImg = [
        'villa' => 'assets/images/applications/villas.jpg',
        'apartment' => 'assets/images/applications/apartments.jpg',
        'mixed' => 'assets/images/applications/luxury-homes.jpg',
        'commercial' => 'assets/images/applications/commercial.jpg',
        'industrial' => 'assets/images/applications/commercial.jpg',
        'township' => 'assets/images/applications/architectural.jpg',
        'delhi' => 'assets/images/applications/offices.jpg',
    ][$type] ?? 'assets/images/hero/hero-main.jpg';

    // Rotate secondary images by slug
    $imgs = [
        'assets/images/categories/aluminium-category.jpg',
        'assets/images/categories/upvc-windows-category.jpg',
        'assets/images/categories/upvc-doors-category.jpg',
        'assets/images/aluminium/aluminium-sliding-door.jpg',
        'assets/images/upvc/upvc-sliding-window.jpg',
        'assets/images/doors/upvc-sliding-door.jpg',
        'assets/images/applications/hotels.jpg',
        'assets/images/applications/retail.jpg',
    ];
    $imgA = $imgs[crc32($slug) % count($imgs)];
    $imgB = $imgs[(crc32($slug) + 3) % count($imgs)];

    $secondary = [
        "Aluminium Doors in {$name}",
        "uPVC Windows in {$name}",
        "uPVC Doors in {$name}",
        "Sliding Windows in {$name}",
        "Sliding Doors in {$name}",
        "Window Installation in {$name}",
        "Custom Windows in {$name}",
    ];
    $lsi = [
        'fenestration', 'window systems', 'door systems', 'architectural windows',
        'custom-sized windows', 'sliding window systems', 'sliding door systems',
        'casement windows', 'balcony doors', 'patio doors', 'aluminium profiles',
        'uPVC profiles', 'window fabrication', 'residential glazing',
    ];
    // Shuffle LSI deterministically
    $pick = [];
    foreach ($lsi as $i => $term) {
        if ((crc32($slug . $term) % 3) !== 0) {
            $pick[] = $term;
        }
    }
    $pick = array_slice($pick, 0, 8);

    $servicesDefault = [
        'aluminium-sliding-doors', 'aluminium-sliding-windows', 'aluminium-glass-railing',
        'skylights', 'upvc-sliding-windows', 'upvc-sliding-doors',
        'custom-fabrication', 'site-measurement', 'professional-installation',
    ];
    // Rotate related services
    $start = crc32($slug) % 5;
    $relatedServices = array_slice(array_merge(array_slice($servicesDefault, $start), array_slice($servicesDefault, 0, $start)), 0, 5);

    return array_merge($seed, [
        'primary_keyword' => $primary,
        'secondary_keywords' => $secondary,
        'lsi_keywords' => $pick,
        'service_keywords' => ["Aluminium Windows {$name}", "uPVC Windows {$name}", "Door Installation {$name}"],
        'local_keywords' => ["{$name} {$city}", "windows near {$name}", "doors in {$name} {$city}"],
        'meta_title' => $title,
        'meta_description' => $meta,
        'hero_title' => "Aluminium & uPVC Windows and Doors in {$name}",
        'hero_description' => "Custom fenestration for homes, apartments and commercial spaces in {$name}, {$city} — measured, fabricated and installed with care.",
        'card_description' => $card,
        'intro' => $intro,
        'solutions' => $solutions,
        'aluminium_windows' => $aluWin,
        'aluminium_doors' => $aluDoor,
        'upvc_windows' => $upvcWin,
        'upvc_doors' => $upvcDoor,
        'custom_content' => $custom,
        'installation_content' => $install,
        'why_content' => $why,
        'applications' => rainish_pad_location_apps($apps, $type),
        'faq' => $faq,
        'related_services' => $seed['related_services'] ?? $relatedServices,
        'hero_image' => $seed['hero_image'] ?? $heroImg,
        'section_image_a' => $imgA,
        'section_image_b' => $imgB,
        'schema_area' => "{$name}, {$city}",
    ]);
}

/**
 * Ensure every location shows 4 application cards.
 */
function rainish_pad_location_apps(array $apps, string $type): array
{
    $defaults = [
        'villa' => ['Villas', 'Luxury Homes', 'Apartments', 'Clubhouses'],
        'apartment' => ['Apartments', 'Homes', 'Offices', 'Retail Spaces'],
        'mixed' => ['Homes', 'Apartments', 'Offices', 'Retail Spaces'],
        'commercial' => ['Offices', 'Commercial Buildings', 'Retail Spaces', 'Hotels'],
        'industrial' => ['Commercial Buildings', 'Offices', 'Industrial Projects', 'Retail Spaces'],
        'township' => ['Villas', 'Apartments', 'Homes', 'Clubhouses'],
        'delhi' => ['Apartments', 'Offices', 'Homes', 'Retail Spaces'],
    ];
    $pool = $defaults[$type] ?? $defaults['mixed'];
    $out = [];
    foreach (array_merge($apps, $pool) as $app) {
        $app = trim((string) $app);
        if ($app === '' || in_array($app, $out, true)) {
            continue;
        }
        $out[] = $app;
        if (count($out) >= 4) {
            break;
        }
    }
    while (count($out) < 4) {
        foreach ($pool as $app) {
            if (!in_array($app, $out, true)) {
                $out[] = $app;
            }
            if (count($out) >= 4) {
                break 2;
            }
        }
        break;
    }
    return $out;
}

function rainish_loc_intro(string $name, string $city, string $type, array $traits, string $slug): string
{
    $t0 = $traits[0] ?? 'modern residential openings';
    $t1 = $traits[1] ?? 'balcony and living-room glazing';
    $t2 = $traits[2] ?? 'custom-sized aluminium and uPVC systems';

    $openers = [
        "{$name} has grown into a practical choice for families and professionals who want convenient access across {$city} while living in thoughtfully planned homes and societies. In neighbourhoods like this, windows and doors do more than close an opening — they shape daylight, ventilation, balcony comfort and how a façade reads from the street.",
        "Property openings in {$name} vary widely: some homes need slim aluminium frames for larger glass spans, while apartments often prioritise reliable sliding systems that are easy to live with every day. RAINISH INDIA works with homeowners, architects and builders in {$name} to match the right fenestration to each opening.",
        "Across {$name}, {$city}, renovation and new-fit projects often start with the same questions — how to bring in more light, improve balcony usability, reduce dust ingress and keep frames looking clean with manageable maintenance. Aluminium and uPVC window and door systems answer those needs when sized and installed carefully.",
        "Whether you are furnishing a new home in {$name} or upgrading older windows, local architecture tends to reward clear sightlines, secure locking and smooth day-to-day operation. That is where made-to-measure aluminium and uPVC fenestration from RAINISH INDIA becomes useful.",
    ];
    $mid = [
        "Common requirements include {$t0}, {$t1}, and {$t2}. Some clients prefer aluminium for contemporary elevations and wider openings; others choose uPVC for comfort-focused bedrooms and everyday apartment living.",
        "Projects here frequently involve {$t0}. Alongside that, {$t1} remains a priority, especially where monsoon sealing and AC-room comfort matter. {$t2} help keep the specification practical rather than generic.",
        "From {$t0} to {$t1}, the brief is rarely one-size-fits-all. RAINISH INDIA helps you compare systems before fabrication so {$t2} align with how each room is used.",
    ];
    $close = [
        "Based in Wave City, Ghaziabad, we support {$name} with consultation, site measurement, custom fabrication and professional installation — without exaggerated claims, just clear product guidance.",
        "You can reach RAINISH INDIA for a consultation on aluminium or uPVC options suited to {$name}, followed by accurate measurement and installation when you are ready to proceed.",
        "If you are planning windows or doors in {$name}, share your opening photos or drawings — we will help shortlist suitable aluminium and uPVC solutions for your space.",
    ];
    $i = crc32($slug) % 4;
    $j = crc32($slug . 'b') % 3;
    $k = crc32($slug . 'c') % 3;
    return $openers[$i] . ' ' . $mid[$j] . ' ' . $close[$k];
}

function rainish_loc_solutions(string $name, string $type, array $traits): string
{
    $map = [
        'villa' => "Independent homes and villas in {$name} often need larger glazed openings, balcony French or sliding doors, and finishes that sit well with architectural elevations. Aluminium systems are frequently chosen for living areas, while uPVC can suit bedrooms and utility rooms.",
        'apartment' => "Apartment living in {$name} typically focuses on balcony sliding doors, living-room windows, bedroom casements or tilt & turn units, and replacements that respect existing opening sizes. Smooth operation and reliable sealing matter as much as appearance.",
        'mixed' => "{$name} includes a mix of homes, apartments and smaller commercial spaces. That diversity calls for a flexible fenestration approach — aluminium where slim sightlines and span matter, uPVC where comfort and low maintenance are priorities.",
        'commercial' => "Commercial and mixed-use properties in {$name} benefit from durable door systems, consistent finishes and windows that support daylight without high upkeep. Offices and retail fronts often need clear glass areas with dependable daily operation.",
        'industrial' => "Around {$name}, project and industrial-adjacent properties may need robust, easy-to-maintain window and door packages with repeatable detailing. Coordinated fabrication helps keep finishes consistent across multiple openings.",
        'township' => "Township and large residential formats near {$name} often combine villa-style glazing with apartment balcony systems. Specifying early helps align aluminium and uPVC choices with façade intent and room-wise comfort.",
        'delhi' => "In and around {$name}, residential floors and commercial interiors commonly need secure locking, dust-conscious sealing and systems that fit existing builder openings. Custom measurement keeps replacements neat.",
    ];
    $base = $map[$type] ?? $map['mixed'];
    $extra = " Window & door solutions for {$name} can include sliding, casement, tilt & turn, lift & slide, fold & slide and French configurations — selected after understanding your openings and usage.";
    return $base . $extra;
}

function rainish_loc_alu_windows(string $name, string $type, string $slug): string
{
    $bits = [
        "Aluminium windows in {$name} are a strong fit where you want slim profiles, clearer views and contemporary façade lines. Casement units work well for bedrooms and feature openings, while vertical sliding and tilt & turn options help where swing space or ventilation control is important.",
        "For modern homes and apartments in {$name}, aluminium window systems support larger glass areas without heavy visual frames. Parallel and pivot formats can be considered for design-led elevations when clearance and hardware are planned carefully.",
        "Homeowners upgrading fenestration in {$name} often look at aluminium casement and sliding-compatible window formats for living rooms that need daylight. Custom sizing ensures the frame sits correctly in existing or new openings.",
        "Aluminium window solutions for {$name} can be finished to coordinate with doors and railings on the same elevation — useful when the façade needs a coherent architectural look rather than mismatched frames.",
    ];
    return $bits[crc32($slug . 'aw') % 4];
}

function rainish_loc_alu_doors(string $name, string $type, string $slug): string
{
    $bits = [
        "Aluminium doors in {$name} suit balcony and garden connections where glass area and smooth sliding matter. Sliding, lift & slide, fold & slide, pocket and French door formats can be matched to opening width and how the room opens outdoors.",
        "Large living-room openings in {$name} often benefit from aluminium sliding or lift & slide doors that keep sightlines slim. Fold & slide systems are useful where you want a wider open span for entertaining or courtyard living.",
        "If your {$name} property needs a statement glazed opening, aluminium synchronized or perfection slide configurations can be discussed during consultation based on panel size and hardware preference.",
        "Balcony upgrades in {$name} frequently start with aluminium sliding or French doors — chosen for daylight, secure locking options and finishes that complement the interior.",
    ];
    return $bits[crc32($slug . 'ad') % 4];
}

function rainish_loc_upvc_windows(string $name, string $type, string $slug): string
{
    $bits = [
        "uPVC windows in {$name} remain a practical choice for apartments and homes that want comfortable daily use with relatively low frame maintenance. Sliding and casement formats are common; tilt & turn, vertical sliding, parallel and twin-sash options add flexibility by room type.",
        "For bedrooms and living spaces in {$name}, uPVC casement or tilt & turn windows can support better sealing when closed, while sliding windows remain popular where swing clearance is limited.",
        "Replacement window projects in {$name} often use uPVC systems sized to existing openings after site measurement. Finish colour and hardware are selected to suit the interior rather than forcing a one-style package.",
        "uPVC window solutions for {$name} work well alongside aluminium doors on the same home when each material is chosen for the opening’s job — comfort in private rooms, span and style where views matter most.",
    ];
    return $bits[crc32($slug . 'uw') % 4];
}

function rainish_loc_upvc_doors(string $name, string $type, string $slug): string
{
    $bits = [
        "uPVC doors in {$name} are widely used for balcony access, patio connections and everyday residential openings. Sliding doors are the most requested; French, casement, fold & slide, twin-sash, lift & slide, heavy-duty patio and low-threshold options cover more specific briefs.",
        "Apartment balconies in {$name} often need dependable uPVC sliding doors that operate smoothly and seal reasonably when the room is air-conditioned. Custom fabrication keeps sizes accurate to the opening.",
        "If accessibility matters in your {$name} home, low-threshold uPVC door detailing can be discussed alongside weather performance so the sill remains practical in monsoon conditions.",
        "Garden-facing rooms in {$name} may suit uPVC French or fold & slide doors when you want a wider opening without moving to a full aluminium specification.",
    ];
    return $bits[crc32($slug . 'ud') % 4];
}

function rainish_loc_custom(string $name, string $city): string
{
    return "Custom window and door solutions for {$name} begin with understanding your openings — not forcing catalogue sizes. RAINISH INDIA offers design consultation, site measurement & survey, made-to-measure aluminium and uPVC fabrication, then coordinated delivery and installation for homes and commercial spaces across {$city} and nearby areas.";
}

function rainish_loc_install(string $name): string
{
    return "Professional installation in {$name} focuses on correct alignment, sealing and hardware setup so aluminium and uPVC systems perform as intended. We coordinate delivery with site readiness and can support single-room upgrades or multi-opening packages.";
}

function rainish_loc_why(string $name): string
{
    return "Choose RAINISH INDIA for {$name} when you want clear product guidance, measured fabrication and careful installation — without inflated claims. We help you compare aluminium and uPVC options for each opening, then fabricate and install to suit your property.";
}

function rainish_loc_faq(string $name, string $type, string $slug): array
{
    $sets = [
        [
            ['q' => "Which aluminium windows are suitable for homes in {$name}?", 'a' => "Casement and tilt & turn aluminium windows suit many bedrooms and living rooms in {$name}. For tighter spaces, vertical sliding formats can help. Final selection depends on opening size, swing clearance and design preference — we confirm this during consultation and measurement."],
            ['q' => "Do you provide uPVC windows in {$name}?", 'a' => "Yes. RAINISH INDIA supplies and installs uPVC sliding, casement, tilt & turn and other window formats for properties in {$name}, fabricated to measured sizes."],
            ['q' => "Can windows and doors be customised for {$name} openings?", 'a' => "Yes. Custom sizing is central to our work. After site measurement, we fabricate aluminium or uPVC systems to suit your actual openings rather than approximate standards."],
            ['q' => "Do you provide installation in {$name}?", 'a' => "We provide professional installation support for systems supplied by us, including alignment, sealing and hardware adjustment for residential and commercial openings in {$name}."],
            ['q' => "Aluminium or uPVC — what works better in {$name}?", 'a' => "Neither is universally better. Aluminium is often preferred for slim sightlines and larger spans; uPVC is popular for comfort-focused everyday rooms. Many {$name} homes use both where each suits the opening."],
            ['q' => "Can I get sliding doors for balconies in {$name}?", 'a' => "Yes. Aluminium and uPVC sliding door options are commonly specified for balconies in {$name}. We review track configuration, opening width and threshold preference on site."],
            ['q' => "Do you offer site measurement in {$name}?", 'a' => "Yes. Site measurement is recommended before fabrication so frames fit correctly. Share your location and preferred time — we will schedule a survey for your {$name} property."],
        ],
        [
            ['q' => "What window options work for apartments in {$name}?", 'a' => "Apartments in {$name} often use uPVC or aluminium sliding windows for living areas, with casement or tilt & turn units where sealing and ventilation control matter. Balcony doors are planned separately based on width and usage."],
            ['q' => "Do you supply aluminium sliding doors in {$name}?", 'a' => "Yes. Aluminium sliding, lift & slide and fold & slide doors can be fabricated for suitable openings in {$name} after measurement and hardware selection."],
            ['q' => "How long does a typical order take?", 'a' => "Timelines depend on product type, quantity and site readiness. After measurement and confirmation, we share a practical fabrication and installation schedule for your {$name} project."],
            ['q' => "Can you match finishes across multiple openings?", 'a' => "Wherever possible, yes. Coordinating powder-coat or uPVC colours across windows and doors helps {$name} façades look consistent."],
            ['q' => "Do you work with architects in {$name}?", 'a' => "Yes. We support architects, interior designers and project teams with product guidance and made-to-measure fabrication for {$name} and nearby localities."],
            ['q' => "Is replacement of old windows possible?", 'a' => "Replacement work is common. We assess existing openings in {$name}, advise on suitable aluminium or uPVC systems, then fabricate and install to the measured sizes."],
            ['q' => "How do I get a quotation for {$name}?", 'a' => "Call, WhatsApp or send opening photos with approximate sizes. For accurate pricing we recommend site measurement before final fabrication."],
        ],
        [
            ['q' => "Which doors are good for garden-facing rooms in {$name}?", 'a' => "Depending on width and how open you want the wall to feel, aluminium sliding, lift & slide, fold & slide or French doors — or uPVC patio and French options — can work well in {$name}."],
            ['q' => "Do you provide uPVC tilt & turn windows?", 'a' => "Yes. Tilt & turn uPVC windows are available for {$name} projects where dual ventilation modes and inward cleaning access are useful."],
            ['q' => "Can commercial spaces in {$name} be covered?", 'a' => "Yes. Offices, retail and other commercial interiors in {$name} can be specified with durable aluminium or uPVC systems and consistent finishes."],
            ['q' => "What is included in design consultation?", 'a' => "We discuss opening use, preferred operation, finish direction and whether aluminium or uPVC suits each room — then outline next steps for measurement in {$name}."],
            ['q' => "Are low-threshold doors available?", 'a' => "Low-threshold uPVC door options can be considered for suitable openings in {$name}. Detailing is planned carefully for access and weather performance."],
            ['q' => "Do you install aluminium railing as well?", 'a' => "Yes. Aluminium railing can be coordinated with window and door finishes for balconies and terraces in {$name} where required."],
            ['q' => "How do I contact RAINISH INDIA for {$name}?", 'a' => "Call 8439435637 / 7011213524 or WhatsApp us mentioning {$name}. You can also visit us at Plot No. 160, Sadikpur, Near SKA DIVINE, Wave City, Ghaziabad."],
        ],
    ];
    return $sets[crc32($slug . 'faq') % 3];
}
