<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/config.php';
}
$current_page = $current_page ?? 'home';
$meta = $meta ?? page_meta();
$body_class = $body_class ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($meta['title']); ?></title>
    <meta name="description" content="<?php echo e($meta['description']); ?>">
    <meta name="keywords" content="<?php echo e($meta['keywords'] ?? 'Catering Services in Uttam Nagar, Wedding Caterers in Uttam Nagar, Best Catering Services in West Delhi, Wedding Catering in Delhi, Birthday Party Catering in Delhi, Corporate Catering Services in Delhi, Indian Wedding Caterers in Delhi, Nitin Catering'); ?>">
    <meta name="author" content="Nitin Catering">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?php echo e($meta['canonical']); ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo e(SITE_NAME); ?>">
    <meta property="og:title" content="<?php echo e($meta['title']); ?>">
    <meta property="og:description" content="<?php echo e($meta['description']); ?>">
    <meta property="og:url" content="<?php echo e($meta['canonical']); ?>">
    <meta property="og:image" content="<?php echo e($meta['og_image']); ?>">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($meta['title']); ?>">
    <meta name="twitter:description" content="<?php echo e($meta['description']); ?>">
    <meta name="twitter:image" content="<?php echo e($meta['og_image']); ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="<?php echo e(SITE_LOGO); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(SITE_LOGO); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- AOS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <!-- Swiper -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Site Styles -->
    <link rel="stylesheet" href="<?php echo e(SITE_URL); ?>/assets/css/style.css?v=20261124a">

    <!-- LocalBusiness JSON-LD -->
    <script type="application/ld+json">
    <?php
    echo json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FoodEstablishment',
        'name' => SITE_NAME,
        'description' => $meta['description'],
        'url' => SITE_URL,
        'email' => SITE_EMAIL,
        'telephone' => SITE_PHONE,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Param Puri, Uttam Nagar',
            'addressLocality' => 'New Delhi',
            'addressRegion' => 'Delhi',
            'addressCountry' => 'IN',
        ],
        'areaServed' => 'West Delhi, New Delhi',
        'servesCuisine' => 'Indian',
        'priceRange' => '$$',
        'image' => $meta['og_image'],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    ?>
    </script>
</head>
<body class="<?php echo e($body_class); ?> loaded" data-page="<?php echo e($current_page); ?>">

    <!-- Top Marquee -->
    <div class="top-marquee" aria-label="Announcements">
        <div class="top-marquee-track">
            <div class="top-marquee-group">
                <span><i class="fas fa-star" aria-hidden="true"></i> Premium Indian Wedding Catering</span>
                <span><i class="fas fa-phone" aria-hidden="true"></i> Call: <?php echo e(SITE_PHONE); ?></span>
                <span><i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp Booking Available</span>
                <span><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Serving Uttam Nagar &amp; West Delhi</span>
                <span><i class="fas fa-utensils" aria-hidden="true"></i> Authentic Flavours · Elegant Presentation</span>
                <span><i class="fas fa-concierge-bell" aria-hidden="true"></i> Book Your Celebration Today</span>
            </div>
            <div class="top-marquee-group" aria-hidden="true">
                <span><i class="fas fa-star" aria-hidden="true"></i> Premium Indian Wedding Catering</span>
                <span><i class="fas fa-phone" aria-hidden="true"></i> Call: <?php echo e(SITE_PHONE); ?></span>
                <span><i class="fab fa-whatsapp" aria-hidden="true"></i> WhatsApp Booking Available</span>
                <span><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Serving Uttam Nagar &amp; West Delhi</span>
                <span><i class="fas fa-utensils" aria-hidden="true"></i> Authentic Flavours · Elegant Presentation</span>
                <span><i class="fas fa-concierge-bell" aria-hidden="true"></i> Book Your Celebration Today</span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="site-header" id="siteHeader">
        <div class="header-inner">
            <a href="<?php echo e(SITE_URL); ?>/" class="brand-logo" aria-label="Nitin Catering Home">
                <img src="<?php echo e(SITE_LOGO); ?>" alt="Nitin Catering" class="brand-logo-img" width="160" height="70">
            </a>

            <nav class="main-nav" id="mainNav" aria-label="Primary">
                <div class="mobile-nav-header mobile-only">
                    <a href="<?php echo e(SITE_URL); ?>/" class="mobile-nav-logo" aria-label="Nitin Catering Home">
                        <img src="<?php echo e(SITE_LOGO); ?>" alt="Nitin Catering" width="180" height="80">
                    </a>
                    <p class="mobile-nav-tagline">Premium Indian Catering</p>
                </div>
                <ul class="nav-list">
                    <li><a href="<?php echo e(SITE_URL); ?>/" class="<?php echo is_active('home', $current_page); ?>">Home</a></li>
                    <li><a href="<?php echo e(SITE_URL); ?>/about.php" class="<?php echo is_active('about', $current_page); ?>">About Us</a></li>
                    <li><a href="<?php echo e(SITE_URL); ?>/services.php" class="<?php echo is_active('services', $current_page); ?>">Services</a></li>
                    <li><a href="<?php echo e(SITE_URL); ?>/gallery.php" class="<?php echo is_active('gallery', $current_page); ?>">Our Gallery</a></li>
                    <li><a href="<?php echo e(SITE_URL); ?>/locations.php" class="<?php echo is_active('locations', $current_page); ?>">Locations</a></li>
                    <li><a href="<?php echo e(SITE_URL); ?>/contact.php" class="<?php echo is_active('contact', $current_page); ?>">Contact Us</a></li>
                </ul>
                <div class="nav-cta mobile-only">
                    <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-hero-primary mobile-nav-book">Book a Catering</a>
                    <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn mobile-nav-wa" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </nav>

            <div class="header-actions">
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="whatsapp-btn" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-hero-primary header-book desktop-only">
                    <i class="fas fa-concierge-bell" aria-hidden="true"></i>
                    Book a Catering
                </a>
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="mainNav">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </header>

    <div class="nav-overlay" id="navOverlay"></div>

    <main id="mainContent">
