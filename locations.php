<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/locations-data.php';

$current_page = 'locations';
$meta = page_meta(
    'Catering Locations Across West Delhi & Nearby Areas',
    'Nitin Catering serves Param Puri, Uttam Nagar, Janakpuri, Dwarka, Paschim Vihar, Punjabi Bagh, Rohini and more. Find catering services in your locality.',
    '/locations.php'
);
$meta['keywords'] = 'Caterers in Uttam Nagar, Wedding Caterers in Janakpuri, Catering Services in Dwarka, Premium Caterers in Paschim Vihar, Nitin Catering Locations';
$body_class = 'page-locations';
require_once __DIR__ . '/includes/header.php';

$locations = nitin_locations();
?>

<section class="page-hero">
    <div class="page-hero-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/indian-wedding-catering-hero.jpg');"></div>
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <p class="eyebrow">Our Locations</p>
            <h1>Areas We Proudly Serve</h1>
        </div>
    </div>
</section>

<section class="section section-ivory locations-directory">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">West Delhi &amp; Beyond</p>
            <h2 class="section-title">Find Catering Near You</h2>
            <div class="gold-line center"></div>
            <p class="section-desc">
                From Param Puri and Uttam Nagar to Dwarka, Punjabi Bagh, Rohini and Vasant Kunj — explore local catering pages crafted for your area.
            </p>
        </div>

        <div class="locations-directory-grid">
            <?php foreach ($locations as $loc): ?>
            <a class="location-card" href="<?php echo e(SITE_URL . $loc['url']); ?>" data-aos="fade-up">
                <span class="location-card-icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                <span class="location-card-name"><?php echo e($loc['name']); ?></span>
                <span class="location-card-keyword"><?php echo e($loc['keyword']); ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="cta-banner-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <h2>Need Catering in Your Area?</h2>
            <p>Tell us your locality and event date — we will help you plan the right menu.</p>
            <div class="cta-actions">
                <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-gold">Contact Us</a>
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
