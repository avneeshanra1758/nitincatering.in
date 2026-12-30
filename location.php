<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/locations-data.php';

$slug = isset($_GET['area']) ? (string) $_GET['area'] : '';
$loc = get_location_by_slug($slug);

if (!$loc) {
    http_response_code(404);
    $current_page = 'locations';
    $meta = page_meta(
        'Location Not Found',
        'The requested catering location page was not found. Explore Nitin Catering locations across West Delhi.',
        '/locations.php'
    );
    $body_class = 'page-locations';
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="section section-ivory"><div class="container text-center"><h1>Location not found</h1><p class="section-desc">Please choose an area from our locations list.</p><a class="btn btn-burgundy" href="' . e(SITE_URL) . '/locations.php">View All Locations</a></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$content = location_content($loc);
$current_page = 'locations';
$meta = page_meta($content['meta_title'], $content['meta_desc'], $loc['url']);
$meta['keywords'] = $loc['keyword'] . ', Catering in ' . $loc['name'] . ', Wedding Caterers in ' . $loc['name'] . ', Nitin Catering, West Delhi Catering';
$body_class = 'page-location page-home';

$elite_services = [
    ['id' => 'wedding', 'title' => 'Wedding Catering', 'desc' => 'Elegant menus for weddings and receptions in ' . $loc['name'] . '.', 'img' => 'wedding-catering.jpg', 'alt' => 'Wedding catering in ' . $loc['name'], 'icon' => 'fa-ring'],
    ['id' => 'corporate', 'title' => 'Corporate Catering', 'desc' => 'Professional catering for offices and business events near ' . $loc['name'] . '.', 'img' => 'corporate-event-catering.jpg', 'alt' => 'Corporate catering in ' . $loc['name'], 'icon' => 'fa-briefcase'],
    ['id' => 'event', 'title' => 'Event Catering', 'desc' => 'Complete arrangements for parties and special occasions in ' . $loc['name'] . '.', 'img' => 'engagement-reception.jpg', 'alt' => 'Event catering in ' . $loc['name'], 'icon' => 'fa-calendar-check'],
    ['id' => 'birthday', 'title' => 'Birthday Parties', 'desc' => 'Festive food setups for birthdays and family celebrations.', 'img' => 'birthday-party-catering.jpg', 'alt' => 'Birthday catering in ' . $loc['name'], 'icon' => 'fa-cake-candles'],
    ['id' => 'private', 'title' => 'Private Parties', 'desc' => 'Warm hospitality for intimate gatherings across ' . $loc['name'] . '.', 'img' => 'private-family.jpg', 'alt' => 'Private party catering', 'icon' => 'fa-concierge-bell'],
    ['id' => 'custom', 'title' => 'Custom Menus', 'desc' => 'Personalised Indian menus planned around your guests and occasion.', 'img' => 'multi-cuisine.jpg', 'alt' => 'Custom catering menus', 'icon' => 'fa-utensils'],
];

$gallery = [
    ['img' => 'wedding-catering-01.jpg', 'cat' => 'wedding', 'label' => 'Wedding Catering', 'alt' => 'Indian wedding catering in ' . $loc['name']],
    ['img' => 'indian-buffet-01.jpg', 'cat' => 'buffet', 'label' => 'Indian Buffet', 'alt' => 'Indian buffet catering in ' . $loc['name']],
    ['img' => 'live-counter-01.jpg', 'cat' => 'live', 'label' => 'Live Food Counters', 'alt' => 'Live food counter catering'],
    ['img' => 'traditional-indian-01.jpg', 'cat' => 'traditional', 'label' => 'Traditional Indian Food', 'alt' => 'Traditional Indian dishes'],
    ['img' => 'desserts-01.jpg', 'cat' => 'desserts', 'label' => 'Desserts & Beverages', 'alt' => 'Indian mithai catering'],
    ['img' => 'presentation-02.jpg', 'cat' => 'presentation', 'label' => 'Event Food Presentation', 'alt' => 'Premium food presentation'],
];

$nearby = array_slice(array_values(nitin_locations()), 0);
shuffle($nearby);
$nearby = array_values(array_filter($nearby, function ($item) use ($loc) {
    return $item['slug'] !== $loc['slug'];
}));
$nearby = array_slice($nearby, 0, 8);

require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero" aria-label="Hero">
    <div class="hero-bg" role="presentation">
        <video
            class="hero-video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="<?php echo e(SITE_URL); ?>/assets/images/hero/indian-wedding-catering-hero.jpg"
            aria-label="Hands serving Indian food onto a plate"
        >
            <source src="<?php echo e(SITE_URL); ?>/assets/videos/hero-serving-food.mp4" type="video/mp4">
        </video>
    </div>
    <div class="hero-overlay"></div>

    <div class="container hero-main">
        <div class="hero-content">
            <p class="hero-label">
                <span class="hero-label-line" aria-hidden="true"></span>
                Serving <?php echo e($loc['name']); ?>
                <span class="hero-label-line" aria-hidden="true"></span>
            </p>
            <h1>
                <span class="hero-line"><?php echo e($content['hero_title']); ?></span>
            </h1>
            <p class="hero-desc">
                <?php echo e($content['hero_sub']); ?>
            </p>
            <div class="hero-actions">
                <a href="<?php echo e(SITE_URL); ?>/services.php" class="btn btn-hero-primary">
                    <i class="fas fa-utensils" aria-hidden="true"></i>
                    Explore Our Services
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-hero-outline">
                    <i class="far fa-calendar-alt" aria-hidden="true"></i>
                    Plan Your Event
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="hero-features" aria-label="Why choose Nitin Catering">
        <svg class="hero-wave" viewBox="0 0 1440 56" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,28 C180,8 360,48 540,28 C720,8 900,48 1080,28 C1260,8 1380,40 1440,24 L1440,56 L0,56 Z" fill="currentColor"/>
            <path class="hero-wave-stroke" d="M0,28 C180,8 360,48 540,28 C720,8 900,48 1080,28 C1260,8 1380,40 1440,24" fill="none" stroke="currentColor" stroke-width="2"/>
        </svg>
        <div class="container">
            <div class="hero-features-inner">
                <ul class="hero-feature-list">
                    <li class="hero-feature-item">
                        <span class="hero-feature-icon" aria-hidden="true"><i class="fas fa-gem"></i></span>
                        <span class="hero-feature-text">Premium Quality</span>
                    </li>
                    <li class="hero-feature-item">
                        <span class="hero-feature-icon" aria-hidden="true"><i class="fas fa-utensils"></i></span>
                        <span class="hero-feature-text">Expert Chefs</span>
                    </li>
                    <li class="hero-feature-item">
                        <span class="hero-feature-icon" aria-hidden="true"><i class="fas fa-users"></i></span>
                        <span class="hero-feature-text">Customized Menus</span>
                    </li>
                    <li class="hero-feature-item">
                        <span class="hero-feature-icon" aria-hidden="true"><i class="fas fa-headset"></i></span>
                        <span class="hero-feature-text">24/7 Support</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="welcome-section" id="welcome" aria-label="Catering in <?php echo e($loc['name']); ?>">
    <div class="welcome-ornament welcome-ornament-tl" aria-hidden="true"></div>
    <div class="welcome-ornament welcome-ornament-br" aria-hidden="true"></div>

    <div class="welcome-layout">
        <div class="welcome-media" data-aos="fade-right">
            <img
                src="<?php echo e(SITE_URL); ?>/assets/images/hero/indian-wedding-catering-hero.jpg"
                alt="<?php echo e($loc['keyword']); ?> by Nitin Catering"
                width="900"
                height="720"
                loading="lazy"
                decoding="async"
            >
            <svg class="welcome-curve" viewBox="0 0 240 900" preserveAspectRatio="none" aria-hidden="true">
                <path class="welcome-curve-fill" d="M240 0 C150 90 55 180 95 320 C140 470 35 560 85 700 C115 780 170 840 240 900 L240 0 Z"/>
                <path class="welcome-curve-stroke" d="M175 0 C95 100 30 190 75 330 C120 480 15 570 65 710 C95 790 150 850 215 900" fill="none"/>
            </svg>
        </div>

        <div class="welcome-content" data-aos="fade-left">
            <p class="welcome-label">
                <span class="welcome-label-line" aria-hidden="true"></span>
                Nitin Catering in <?php echo e($loc['name']); ?>
                <span class="welcome-label-line" aria-hidden="true"></span>
            </p>

            <h2 class="welcome-title">
                <?php echo e($content['welcome_title']); ?>
                <span class="welcome-title-accent">Done Right</span>
            </h2>

            <p class="welcome-desc"><?php echo e($content['intro']); ?></p>
            <p class="welcome-desc"><?php echo e($content['body']); ?></p>
            <p class="welcome-desc"><?php echo e($content['closing']); ?></p>

            <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-welcome">
                Plan Your Event
                <span class="btn-welcome-arrow" aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
            </a>

            <ul class="welcome-features">
                <li>
                    <span class="welcome-feature-icon" aria-hidden="true"><i class="fas fa-concierge-bell"></i></span>
                    <span>Premium Quality</span>
                </li>
                <li>
                    <span class="welcome-feature-icon" aria-hidden="true"><i class="fas fa-user-tie"></i></span>
                    <span>Expert Chefs</span>
                </li>
                <li>
                    <span class="welcome-feature-icon" aria-hidden="true"><i class="fas fa-utensils"></i></span>
                    <span>Customized Menus</span>
                </li>
                <li>
                    <span class="welcome-feature-icon" aria-hidden="true"><i class="fas fa-headset"></i></span>
                    <span>24/7 Support</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="welcome-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path class="welcome-wave-gold" d="M0,70 C180,40 320,100 520,70 C720,40 880,95 1080,65 C1240,42 1360,80 1440,60 L1440,120 L0,120 Z"/>
            <path class="welcome-wave-maroon" d="M0,88 C200,58 360,110 560,82 C760,54 920,108 1120,78 C1280,56 1380,95 1440,78 L1440,120 L0,120 Z"/>
        </svg>
        <div class="welcome-leaf" aria-hidden="true"></div>
    </div>
</section>

<section class="services-section" id="services" aria-label="Catering Services in <?php echo e($loc['name']); ?>">
    <div class="elite-panel" id="signature-offerings">
        <div class="elite-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/services-cream-floral-bg.jpg');" role="presentation"></div>
        <div class="elite-overlay" aria-hidden="true"></div>

        <div class="container elite-wrap">
            <header class="elite-header" data-aos="fade-up">
                <span class="elite-cloche" aria-hidden="true"><i class="fas fa-concierge-bell"></i></span>
                <div class="elite-title-row">
                    <span class="elite-rule" aria-hidden="true"></span>
                    <h2 class="elite-title">Catering Services in <?php echo e($loc['name']); ?></h2>
                    <span class="elite-rule" aria-hidden="true"></span>
                </div>
                <p class="elite-subtitle">Taste, quality and hospitality for every occasion</p>
                <div class="elite-ornament" aria-hidden="true">
                    <span></span><i class="fas fa-gem"></i><span></span>
                </div>
            </header>

            <div class="elite-grid">
                <?php foreach ($elite_services as $i => $s):
                    $wa_text = rawurlencode('Hello Nitin Catering, I need ' . $s['title'] . ' in ' . $loc['name'] . '.');
                ?>
                <article class="elite-card" id="<?php echo e($s['id']); ?>" data-aos="fade-up" data-aos-delay="<?php echo e(($i % 3) * 70); ?>">
                    <div class="elite-card-media">
                        <img src="<?php echo e(SITE_URL); ?>/assets/images/services/<?php echo e($s['img']); ?>" alt="<?php echo e($s['alt']); ?>" width="375" height="234" loading="lazy" decoding="async">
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
        </div>
    </div>
</section>

<section class="culinary-section" id="experience" aria-label="The Culinary Experience">
    <div class="culinary-media" data-aos="fade-right">
        <img
            src="<?php echo e(SITE_URL); ?>/assets/images/about/culinary-dish.jpg"
            alt="Indian catering dishes for events in <?php echo e($loc['name']); ?>"
            width="900"
            height="700"
            loading="lazy"
            decoding="async"
        >
        <svg class="culinary-curve" viewBox="0 0 240 900" preserveAspectRatio="none" aria-hidden="true">
            <path class="culinary-curve-fill" d="M240 0 C150 80 40 170 70 320 C105 480 20 560 55 700 C80 790 145 850 240 900 L240 0 Z"/>
            <path class="culinary-curve-stroke" d="M175 0 C95 90 20 180 55 330 C95 490 10 570 50 710 C75 800 140 860 210 900" fill="none"/>
        </svg>
    </div>

    <div class="culinary-content" data-aos="fade-left">
        <p class="culinary-eyebrow">
            <span class="culinary-eyebrow-line" aria-hidden="true"></span>
            Why Families in <?php echo e($loc['name']); ?> Choose Us
            <span class="culinary-eyebrow-line" aria-hidden="true"></span>
        </p>
        <h2 class="culinary-title">
            Food That Feels
            <span class="culinary-title-accent">Homely &amp; Special</span>
        </h2>
        <ul class="location-why-list">
            <?php foreach ($content['why'] as $point): ?>
            <li><i class="fas fa-check" aria-hidden="true"></i><span><?php echo e($point); ?></span></li>
            <?php endforeach; ?>
        </ul>
        <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-culinary">
            Get a Free Quote
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</section>

<section class="why-section" id="why-us" aria-label="Why Choose Us">
    <div class="why-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/about/why-cream-dishes-bg.jpg');" role="presentation"></div>
    <div class="why-overlay" aria-hidden="true"></div>
    <div class="container">
        <div class="why-header" data-aos="fade-up">
            <span class="why-hat-icon" aria-hidden="true"><i class="fas fa-hat-chef"></i></span>
            <p class="why-eyebrow"><?php echo e($loc['keyword']); ?></p>
            <h2 class="why-title">
                More Than Catering, We Create
                <em class="why-title-accent">Experiences</em>
            </h2>
        </div>
        <div class="why-cards">
            <article class="why-card" data-aos="fade-up">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-utensils"></i></span>
                <h3>Delicious Food</h3>
                <p>Authentic Indian flavours prepared for guests in <?php echo e($loc['name']); ?>.</p>
            </article>
            <article class="why-card" data-aos="fade-up" data-aos-delay="80">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-concierge-bell"></i></span>
                <h3>Elegant Presentation</h3>
                <p>Buffets and counters styled to look inviting and premium.</p>
            </article>
            <article class="why-card" data-aos="fade-up" data-aos-delay="160">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-users"></i></span>
                <h3>Professional Service</h3>
                <p>A trained team that keeps your event calm and well-managed.</p>
            </article>
            <article class="why-card" data-aos="fade-up" data-aos-delay="240">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-star"></i></span>
                <h3>Customized Menus</h3>
                <p>Menus planned around your occasion, budget, and guest count.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section-ivory" id="gallery">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">Event Gallery</p>
            <h2 class="section-title">Celebrations We Cater Around Delhi</h2>
            <div class="gold-line center"></div>
        </div>
        <div class="gallery-masonry">
            <?php foreach ($gallery as $g): ?>
            <div class="gallery-item" data-category="<?php echo e($g['cat']); ?>" data-aos="fade-up">
                <img src="<?php echo e(SITE_URL); ?>/assets/images/gallery/<?php echo e($g['img']); ?>" alt="<?php echo e($g['alt']); ?>" width="600" height="400" loading="lazy" decoding="async">
                <div class="gallery-overlay"><span><?php echo e($g['label']); ?></span></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-white" id="nearby-locations">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">Also Serving Nearby</p>
            <h2 class="section-title">Popular Areas Around <?php echo e($loc['name']); ?></h2>
            <div class="gold-line center"></div>
        </div>
        <div class="locations-chip-grid" data-aos="fade-up">
            <?php foreach ($nearby as $n): ?>
            <a class="location-chip" href="<?php echo e(SITE_URL . $n['url']); ?>"><?php echo e($n['name']); ?></a>
            <?php endforeach; ?>
            <a class="location-chip location-chip-all" href="<?php echo e(SITE_URL); ?>/locations.php">View All Locations</a>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="cta-banner-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <p class="eyebrow">Book Catering in <?php echo e($loc['name']); ?></p>
            <h2>Let's Plan Your Celebration in <?php echo e($loc['name']); ?></h2>
            <p>Call or WhatsApp us with your date and guest count — we will help you finalise the right menu.</p>
            <div class="cta-actions">
                <a href="tel:<?php echo e(SITE_PHONE_RAW); ?>" class="btn btn-gold"><i class="fas fa-phone"></i> Call Us Now</a>
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>?text=<?php echo rawurlencode('Hello Nitin Catering, I need catering in ' . $loc['name'] . '.'); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
