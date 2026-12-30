<?php
/**
 * Location SEO data for Nitin Catering
 */

function location_slug($name) {
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

function nitin_locations() {
    static $locations = null;
    if ($locations !== null) {
        return $locations;
    }

    $raw = [
        ['Param Puri', 'Caterers in Param Puri'],
        ['Uttam Nagar', 'Best Caterers in Uttam Nagar'],
        ['Janakpuri', 'Wedding Caterers in Janakpuri'],
        ['Vikaspuri', 'Catering Services in Vikaspuri'],
        ['Dwarka Sector 6', 'Caterers in Dwarka Sector 6'],
        ['Dwarka Sector 7', 'Wedding Caterers in Dwarka Sector 7'],
        ['Dwarka Sector 10', 'Caterers in Dwarka Sector 10'],
        ['Dwarka Sector 12', 'Catering Services in Dwarka Sector 12'],
        ['Dwarka Sector 13', 'Wedding Catering in Dwarka Sector 13'],
        ['Dwarka Sector 19', 'Caterers in Dwarka Sector 19'],
        ['Dwarka Sector 22', 'Catering Services in Dwarka Sector 22'],
        ['Dwarka Sector 23', 'Wedding Caterers in Dwarka Sector 23'],
        ['Paschim Vihar', 'Premium Caterers in Paschim Vihar'],
        ['Punjabi Bagh', 'Luxury Wedding Caterers Punjabi Bagh'],
        ['Rajouri Garden', 'Best Caterers in Rajouri Garden'],
        ['Hari Nagar', 'Catering Services in Hari Nagar'],
        ['Tilak Nagar', 'Wedding Caterers in Tilak Nagar'],
        ['Subhash Nagar', 'Party Caterers in Subhash Nagar'],
        ['Kirti Nagar', 'Corporate Caterers in Kirti Nagar'],
        ['Mayapuri', 'Corporate Catering in Mayapuri'],
        ['Mohan Garden', 'Caterers in Mohan Garden'],
        ['Nawada', 'Catering Services in Nawada'],
        ['Hastsal', 'Caterers in Hastsal'],
        ['Bindapur', 'Wedding Caterers in Bindapur'],
        ['Matiala', 'Catering Services in Matiala'],
        ['Mahavir Enclave', 'Caterers in Mahavir Enclave'],
        ['Dabri', 'Catering Services in Dabri'],
        ['Sagarpur', 'Wedding Caterers in Sagarpur'],
        ['Palam', 'Caterers in Palam'],
        ['Madhu Vihar', 'Catering Services in Madhu Vihar'],
        ['Kakrola', 'Wedding Caterers in Kakrola'],
        ['Chhawla', 'Caterers in Chhawla'],
        ['Najafgarh', 'Catering Services in Najafgarh'],
        ['Dwarka Sector 8', 'Caterers in Dwarka Sector 8'],
        ['Dwarka Sector 9', 'Wedding Caterers in Dwarka Sector 9'],
        ['Rohini', 'Wedding Caterers in Rohini'],
        ['Pitampura', 'Premium Caterers in Pitampura'],
        ['Paschim Vihar Extension', 'Caterers in Paschim Vihar Extension'],
        ['Moti Nagar', 'Catering Services in Moti Nagar'],
        ['Ramesh Nagar', 'Wedding Caterers in Ramesh Nagar'],
        ['Tagore Garden', 'Caterers in Tagore Garden'],
        ['Shivaji Park', 'Catering Services in Shivaji Park'],
        ['Ashok Nagar', 'Caterers in Ashok Nagar'],
        ['Keshopur', 'Catering Services in Keshopur'],
        ['Meera Bagh', 'Premium Caterers in Meera Bagh'],
        ['Sainik Enclave', 'Wedding Caterers in Sainik Enclave'],
        ['Baprola', 'Caterers in Baprola'],
        ['Goyla Dairy', 'Catering Services in Goyla Dairy'],
        ['Chattarpur', 'Luxury Wedding Caterers in Chattarpur'],
        ['Vasant Kunj', 'Premium Catering Services in Vasant Kunj'],
    ];

    $locations = [];
    foreach ($raw as $row) {
        $name = $row[0];
        $keyword = $row[1];
        $slug = location_slug($name);
        $locations[$slug] = [
            'name' => $name,
            'keyword' => $keyword,
            'slug' => $slug,
            'url' => '/location.php?area=' . rawurlencode($slug),
        ];
    }

    return $locations;
}

function get_location_by_slug($slug) {
    $locations = nitin_locations();
    $slug = preg_replace('/[^a-z0-9\-]+/', '-', strtolower(trim((string) $slug)));
    $slug = trim($slug, '-');
    return $locations[$slug] ?? null;
}

function location_content(array $loc) {
    $name = $loc['name'];
    $keyword = $loc['keyword'];
    $seed = crc32($loc['slug']);
    $focus = 'celebrations';

    $kw = strtolower($keyword);
    if (strpos($kw, 'wedding') !== false) {
        $focus = 'weddings';
    } elseif (strpos($kw, 'corporate') !== false) {
        $focus = 'corporate';
    } elseif (strpos($kw, 'party') !== false) {
        $focus = 'parties';
    } elseif (strpos($kw, 'luxury') !== false || strpos($kw, 'premium') !== false) {
        $focus = 'premium';
    }

    $intros = [
        "If you are searching for {$keyword}, Nitin Catering brings warm hospitality and carefully prepared Indian menus right to your event in {$name}.",
        "Families across {$name} trust Nitin Catering when they want food that feels personal, presentation that looks elegant, and service that stays calm even on busy celebration days.",
        "Looking for reliable {$keyword}? Our team plans every buffet, live counter, and guest flow with the same care we give to events across West Delhi.",
    ];

    $bodies = [
        'weddings' => "From intimate family weddings to grand receptions in {$name}, we help you shape a menu your guests will talk about. Think rich gravies, fragrant biryani, fresh tandoor items, live chaat counters, and sweets that close the meal on a happy note. We coordinate with your venue timings so service feels smooth from the first welcome drink to the last dessert.",
        'corporate' => "For offices and business gatherings in {$name}, we keep things polished and punctual. Whether it is a conference lunch, inauguration, or team celebration, our corporate catering setup stays neat, flavourful, and easy for guests to enjoy without long waits.",
        'parties' => "Birthday parties, house gatherings, and festive get-togethers in {$name} deserve food that feels joyful without stress. We handle portion planning, buffet styling, and on-time service so you can host freely while we take care of the catering details.",
        'premium' => "Premium celebrations in {$name} need more than good food — they need thoughtful presentation and attentive hosts. Nitin Catering focuses on refined Indian menus, graceful buffet styling, and hospitality that makes every guest feel looked after.",
        'celebrations' => "Whether it is a wedding function, engagement, birthday, or family occasion in {$name}, we design catering around your guest count, preferred flavours, and event flow. Our goal is simple: delicious food, clean presentation, and dependable service.",
    ];

    $closings = [
        "Based in Param Puri, Uttam Nagar, we regularly serve {$name} and nearby localities with the same commitment to taste and care.",
        "Tell us your date, guest count, and menu preferences — we will help you plan catering for {$name} that feels organised and memorable.",
        "From first enquiry to final service, our team stays reachable on call and WhatsApp so planning for your {$name} event stays easy.",
    ];

    $why = [
        "Menus tailored for {$name} events and local guest preferences",
        "Experienced team for weddings, parties, and corporate gatherings",
        "Fresh preparation with elegant buffet presentation",
        "Clear coordination so your celebration stays on schedule",
    ];

    return [
        'intro' => $intros[$seed % 3],
        'body' => $bodies[$focus],
        'closing' => $closings[$seed % 3],
        'why' => $why,
        'hero_title' => $keyword,
        'hero_sub' => "Trusted catering for weddings, parties & celebrations in {$name}, Delhi",
        'welcome_title' => "Delicious catering crafted for {$name}",
        'meta_title' => $keyword,
        'meta_desc' => "Nitin Catering offers {$keyword}. Book premium Indian wedding, party and event catering for {$name}, West Delhi. Call " . SITE_PHONE . ".",
    ];
}
