<?php
/**
 * Nitin Catering – Site Configuration
 * Update SITE_URL to your live domain when deploying.
 */

define('SITE_NAME', 'Nitin Catering');
define('SITE_TAGLINE', 'Premium Indian Catering Services');
define('SITE_EMAIL', 'Cateringnitin@gmail.com');
define('SITE_PHONE', '+91 92789 17910');
define('SITE_PHONE_RAW', '919278917910'); // WhatsApp / tel links
define('SITE_ADDRESS', 'Param Puri, Uttam Nagar, New Delhi, India');
define('SITE_LOCALITY', 'Uttam Nagar');
define('SITE_CITY', 'New Delhi');
define('SITE_REGION', 'Delhi');
define('SITE_COUNTRY', 'IN');
define('SITE_CATEGORY', 'Catering Services');

/**
 * Auto-detect site URL so CSS/JS/images work on localhost AND live hosting.
 * Optional override: set env SITE_URL or edit $site_url_override below.
 */
$site_url_override = ''; // e.g. 'https://yourdomain.com' (leave empty for auto)

function detect_site_url() {
    global $site_url_override;
    if (is_string($site_url_override) && $site_url_override !== '') {
        return rtrim($site_url_override, '/');
    }

    $env = getenv('SITE_URL');
    if (is_string($env) && $env !== '') {
        return rtrim($env, '/');
    }

    if (empty($_SERVER['HTTP_HOST'])) {
        return 'http://localhost/catring';
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443')
        || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $projRoot = realpath(__DIR__ . '/..');
    $basePath = '';

    if ($docRoot && $projRoot) {
        $docRoot = str_replace('\\', '/', $docRoot);
        $projRoot = str_replace('\\', '/', $projRoot);
        if (strpos($projRoot, $docRoot) === 0) {
            $basePath = substr($projRoot, strlen($docRoot));
            $basePath = '/' . trim($basePath, '/');
            if ($basePath === '/') {
                $basePath = '';
            }
        }
    }

    return rtrim($scheme . '://' . $host . $basePath, '/');
}

define('SITE_URL', detect_site_url());

define('SITE_LOGO', SITE_URL . '/assets/images/brand/nitin-catering-logo.png');

if (!headers_sent()) {
    header('Content-Type: text/html; charset=UTF-8');
}

// Social placeholders – replace when real profile URLs are available
define('SOCIAL_INSTAGRAM', '#');
define('SOCIAL_FACEBOOK', '#');
define('SOCIAL_WHATSAPP', 'https://wa.me/' . SITE_PHONE_RAW);

// Contact form: 'mailto' opens user's email client; 'phpmail' uses PHP mail()
define('CONTACT_METHOD', 'mailto');
define('CONTACT_TO_EMAIL', SITE_EMAIL);

// Maps – locality-based search (no invented coordinates)
define('MAPS_SEARCH_URL', 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(SITE_ADDRESS));

function page_meta($title = '', $description = '', $path = '/') {
    $full_title = $title !== '' ? $title . ' | ' . SITE_NAME : SITE_NAME . ' – ' . SITE_TAGLINE;
    $canonical = rtrim(SITE_URL, '/') . $path;
    return [
        'title' => $full_title,
        'description' => $description,
        'canonical' => $canonical,
        'og_image' => rtrim(SITE_URL, '/') . '/assets/images/hero/indian-wedding-catering-hero.jpg',
    ];
}

function is_active($page, $current) {
    return $page === $current ? 'active' : '';
}

function e($str) {
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}
