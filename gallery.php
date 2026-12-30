<?php
require_once __DIR__ . '/includes/config.php';
$current_page = 'gallery';
$meta = page_meta(
    'Event Gallery – Wedding & Indian Catering Moments',
    'Browse the Nitin Catering gallery featuring wedding catering, Indian buffets, live food counters, traditional dishes, desserts, and elegant event food presentation in Delhi.',
    '/gallery.php'
);
$body_class = 'page-gallery';
require_once __DIR__ . '/includes/header.php';

$gallery = [
    ['img' => 'wedding-catering-01.jpg', 'cat' => 'wedding', 'label' => 'Wedding Catering', 'alt' => 'Indian wedding catering celebration'],
    ['img' => 'wedding-catering-02.jpg', 'cat' => 'wedding', 'label' => 'Wedding Catering', 'alt' => 'Wedding banquet food presentation'],
    ['img' => 'indian-buffet-01.jpg', 'cat' => 'buffet', 'label' => 'Indian Buffet', 'alt' => 'Indian buffet catering spread'],
    ['img' => 'indian-buffet-02.jpg', 'cat' => 'buffet', 'label' => 'Indian Buffet', 'alt' => 'Luxury Indian buffet arrangement'],
    ['img' => 'live-counter-01.jpg', 'cat' => 'live', 'label' => 'Live Food Counters', 'alt' => 'Live food counter catering'],
    ['img' => 'live-counter-02.jpg', 'cat' => 'live', 'label' => 'Live Food Counters', 'alt' => 'Chef at live food counter'],
    ['img' => 'traditional-indian-01.jpg', 'cat' => 'traditional', 'label' => 'Traditional Indian Food', 'alt' => 'Traditional Indian food catering'],
    ['img' => 'traditional-indian-02.jpg', 'cat' => 'traditional', 'label' => 'Traditional Indian Food', 'alt' => 'Authentic Indian dishes'],
    ['img' => 'desserts-01.jpg', 'cat' => 'desserts', 'label' => 'Desserts & Beverages', 'alt' => 'Dessert catering display'],
    ['img' => 'desserts-02.jpg', 'cat' => 'desserts', 'label' => 'Desserts & Beverages', 'alt' => 'Sweet treats and beverages'],
    ['img' => 'presentation-01.jpg', 'cat' => 'presentation', 'label' => 'Event Food Presentation', 'alt' => 'Event food presentation catering'],
    ['img' => 'presentation-02.jpg', 'cat' => 'presentation', 'label' => 'Event Food Presentation', 'alt' => 'Premium food presentation'],
];
?>

<section class="page-hero">
    <div class="page-hero-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/indian-wedding-catering-hero.jpg');"></div>
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <p class="eyebrow">Our Gallery</p>
            <h1>A Glimpse of Beautiful Celebrations</h1>
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">Moments We Create</p>
            <h2 class="section-title">Food, Presentation &amp; Celebration</h2>
            <div class="gold-line center"></div>
            <p class="section-desc">
                Explore curated visuals of wedding catering, Indian buffets, live counters, traditional flavours, and elegant presentation.
            </p>
        </div>

        <div class="gallery-filters" data-aos="fade-up">
            <button type="button" class="filter-btn active" data-filter="all">All</button>
            <button type="button" class="filter-btn" data-filter="wedding">Wedding Catering</button>
            <button type="button" class="filter-btn" data-filter="buffet">Indian Buffet</button>
            <button type="button" class="filter-btn" data-filter="live">Live Food Counters</button>
            <button type="button" class="filter-btn" data-filter="traditional">Traditional Indian Food</button>
            <button type="button" class="filter-btn" data-filter="desserts">Desserts &amp; Beverages</button>
            <button type="button" class="filter-btn" data-filter="presentation">Event Food Presentation</button>
        </div>

        <div class="gallery-masonry">
            <?php foreach ($gallery as $g): ?>
            <div class="gallery-item" data-category="<?php echo e($g['cat']); ?>" data-aos="fade-up">
                <img src="<?php echo e(SITE_URL); ?>/assets/images/gallery/<?php echo e($g['img']); ?>" alt="<?php echo e($g['alt']); ?>" width="600" height="400" loading="lazy">
                <div class="gallery-overlay"><span><?php echo e($g['label']); ?></span></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="cta-banner-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <h2>Inspired by What You See?</h2>
            <p>Let's plan catering for your wedding, party, or corporate event in Delhi.</p>
            <div class="cta-actions">
                <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-gold">Book Catering</a>
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
