<?php
require_once __DIR__ . '/includes/config.php';
$current_page = 'services';
$meta = page_meta(
    'Catering Services in Uttam Nagar & West Delhi',
    'Explore wedding catering, corporate catering, birthday catering, live food counters, and traditional Indian catering services by Nitin Catering in Uttam Nagar, New Delhi.',
    '/services.php'
);
$body_class = 'page-services';
require_once __DIR__ . '/includes/header.php';

$elite_services = [
    ['id' => 'wedding', 'title' => 'Wedding Catering', 'desc' => 'Elegant multi-cuisine menus crafted for grand wedding celebrations.', 'img' => 'wedding-catering.jpg', 'alt' => 'Wedding catering by Nitin Catering', 'icon' => 'fa-ring'],
    ['id' => 'corporate', 'title' => 'Corporate Catering', 'desc' => 'Professional catering solutions for meetings, conferences and office events.', 'img' => 'corporate-event-catering.jpg', 'alt' => 'Corporate catering services', 'icon' => 'fa-briefcase'],
    ['id' => 'event', 'title' => 'Event Catering', 'desc' => 'Perfect catering arrangements for parties, receptions and special occasions.', 'img' => 'engagement-reception.jpg', 'alt' => 'Event catering setup', 'icon' => 'fa-calendar-check'],
    ['id' => 'birthday', 'title' => 'Birthday Parties', 'desc' => 'Delicious food and delightful arrangements for birthday celebrations.', 'img' => 'birthday-party-catering.jpg', 'alt' => 'Birthday party catering', 'icon' => 'fa-cake-candles'],
    ['id' => 'private', 'title' => 'Private Parties', 'desc' => 'Customised catering for family gatherings and private celebrations.', 'img' => 'private-family.jpg', 'alt' => 'Private party catering', 'icon' => 'fa-concierge-bell'],
    ['id' => 'custom', 'title' => 'Custom Menus', 'desc' => 'Personalised menus designed according to your taste and preferences.', 'img' => 'multi-cuisine.jpg', 'alt' => 'Custom catering menus', 'icon' => 'fa-utensils'],
    ['id' => 'live-counter', 'title' => 'Live Food Counters', 'desc' => 'Fresh live counters that add excitement and flavour to every celebration.', 'img' => 'live-food-counter.jpg', 'alt' => 'Live food counter catering', 'icon' => 'fa-users'],
    ['id' => 'traditional', 'title' => 'Traditional Indian', 'desc' => 'Authentic Indian dishes prepared with rich spices and warm hospitality.', 'img' => 'traditional-indian.jpg', 'alt' => 'Traditional Indian catering', 'icon' => 'fa-bowl-food'],
    ['id' => 'outdoor', 'title' => 'Outdoor Catering', 'desc' => 'Professionally managed outdoor setups for gardens, lawns and open-air events.', 'img' => 'outdoor-catering.jpg', 'alt' => 'Outdoor catering service', 'icon' => 'fa-tree'],
];
?>

<section class="page-hero">
    <div class="page-hero-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <p class="eyebrow">Our Services</p>
            <h1>Exceptional Catering for<br>Every Occasion</h1>
        </div>
    </div>
</section>

<section class="elite-panel services-page-grid" aria-label="Our Services">
    <div class="elite-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/services-cream-floral-bg.jpg');" role="presentation"></div>
    <div class="elite-overlay" aria-hidden="true"></div>

    <div class="container elite-wrap">
        <header class="elite-header services-page-intro" data-aos="fade-up">
            <span class="elite-cloche" aria-hidden="true"><i class="fas fa-concierge-bell"></i></span>
            <div class="elite-title-row">
                <span class="elite-rule" aria-hidden="true"></span>
                <h2 class="elite-title">Our Catering Services</h2>
                <span class="elite-rule" aria-hidden="true"></span>
            </div>
            <p class="elite-subtitle">A Perfect Blend of Taste, Quality and Elegance</p>
            <div class="elite-ornament" aria-hidden="true">
                <span></span><i class="fas fa-gem"></i><span></span>
            </div>
        </header>

        <div class="elite-grid">
            <?php foreach ($elite_services as $i => $s):
                $wa_text = rawurlencode('Hello Nitin Catering, I would like to enquire about ' . $s['title'] . '.');
            ?>
            <article class="elite-card" id="<?php echo e($s['id']); ?>" data-aos="fade-up" data-aos-delay="<?php echo e(($i % 3) * 70); ?>">
                <div class="elite-card-media">
                    <img src="<?php echo e(SITE_URL); ?>/assets/images/services/<?php echo e($s['img']); ?>" alt="<?php echo e($s['alt']); ?>" width="375" height="234" loading="lazy">
                </div>
                <div class="elite-card-body">
                    <span class="elite-card-icon" aria-hidden="true"><i class="fas <?php echo e($s['icon']); ?>"></i></span>
                    <h3><?php echo e($s['title']); ?></h3>
                    <p><?php echo e($s['desc']); ?></p>
                    <div class="elite-card-actions">
                        <a href="<?php echo e(SOCIAL_WHATSAPP); ?>?text=<?php echo $wa_text; ?>" class="elite-wa-btn" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            Chat on WhatsApp
                        </a>
                        <a href="<?php echo e(SITE_URL); ?>/contact.php" class="elite-go-btn" aria-label="Enquire about <?php echo e($s['title']); ?>">
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div class="elite-footer" data-aos="fade-up">
            <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-elite-book">
                <i class="fas fa-concierge-bell" aria-hidden="true"></i>
                Book Our Catering Service
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="cta-banner-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <h2>Let's Make Your Next Celebration Delicious</h2>
            <p>Tell us about your upcoming event and let's plan a catering experience your guests will remember.</p>
            <div class="cta-actions">
                <a href="tel:<?php echo e(SITE_PHONE_RAW); ?>" class="btn btn-gold"><i class="fas fa-phone"></i> Call Us Now</a>
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
