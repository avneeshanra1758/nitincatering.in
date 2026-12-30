<?php
require_once __DIR__ . '/includes/config.php';
$current_page = 'home';
$meta = page_meta(
    'Premium Catering Services in Uttam Nagar, Delhi',
    'Nitin Catering offers premium Indian wedding catering, corporate catering, and event catering services in Uttam Nagar, West Delhi. Elegant flavours and thoughtful hospitality.',
    '/'
);
$body_class = 'page-home';
require_once __DIR__ . '/includes/header.php';

$services = [
    ['id' => 'wedding', 'title' => 'Wedding Catering', 'desc' => 'Beautifully presented menus for your big day, from mandap feasts to grand receptions.', 'img' => 'wedding-catering.jpg', 'alt' => 'Luxury Indian wedding catering buffet arrangement', 'icon' => 'fa-heart'],
    ['id' => 'corporate', 'title' => 'Corporate Events', 'desc' => 'Professional catering for meetings, conferences, and polished office celebrations.', 'img' => 'corporate-event-catering.jpg', 'alt' => 'Professional corporate event catering setup', 'icon' => 'fa-briefcase'],
    ['id' => 'birthday', 'title' => 'Birthday Parties', 'desc' => 'Delightful food and festive arrangements for birthdays and joyful get-togethers.', 'img' => 'birthday-party-catering.jpg', 'alt' => 'Birthday party catering food presentation', 'icon' => 'fa-cake-candles'],
    ['id' => 'engagement', 'title' => 'Engagements & Functions', 'desc' => 'Elegant catering for engagements, receptions, and milestone celebrations.', 'img' => 'engagement-reception.jpg', 'alt' => 'Elegant engagement and reception catering', 'icon' => 'fa-ring'],
    ['id' => 'live-counter', 'title' => 'Social Gatherings', 'desc' => 'Live counters and interactive stations that make every gathering more memorable.', 'img' => 'live-food-counter.jpg', 'alt' => 'Indian live food counter at a wedding', 'icon' => 'fa-users'],
    ['id' => 'outdoor', 'title' => 'Outdoor Catering', 'desc' => 'Professionally managed outdoor setups for gardens, lawns, and open-air events.', 'img' => 'outdoor-catering.jpg', 'alt' => 'Outdoor wedding catering service', 'icon' => 'fa-tree'],
    ['id' => 'traditional', 'title' => 'Traditional Indian Catering', 'desc' => 'Authentic flavours and traditional dishes prepared with care and hospitality.', 'img' => 'traditional-indian.jpg', 'alt' => 'Traditional Indian thali catering', 'icon' => 'fa-bowl-food'],
    ['id' => 'multi-cuisine', 'title' => 'Special Menus', 'desc' => 'Thoughtfully curated multi-cuisine menus tailored to your guests and occasion.', 'img' => 'multi-cuisine.jpg', 'alt' => 'Multi-cuisine catering platter', 'icon' => 'fa-star'],
    ['id' => 'buffet', 'title' => 'Exhibition & Trade Shows', 'desc' => 'Reliable buffet and presentation service for exhibitions and large gatherings.', 'img' => 'buffet-presentation.jpg', 'alt' => 'Elegant buffet and food presentation', 'icon' => 'fa-building'],
    ['id' => 'pre-wedding', 'title' => 'Pre-Wedding Functions', 'desc' => 'Special catering for Haldi, Mehendi, Sangeet, and other pre-wedding events.', 'img' => 'pre-wedding.jpg', 'alt' => 'Pre-wedding function catering setup', 'icon' => 'fa-spa'],
    ['id' => 'private', 'title' => 'Private Parties', 'desc' => 'Warm hospitality and delicious food for intimate family and private events.', 'img' => 'private-family.jpg', 'alt' => 'Private family event catering', 'icon' => 'fa-house'],
    ['id' => 'dessert', 'title' => 'Desserts & Sweets', 'desc' => 'Complete celebrations with delightful desserts, mithai, and sweet treats.', 'img' => 'dessert-beverage.jpg', 'alt' => 'Indian desserts and beverage catering', 'icon' => 'fa-ice-cream'],
];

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
                Premium Indian Catering Services
                <span class="hero-label-line" aria-hidden="true"></span>
            </p>
            <h1>
                <span class="hero-line">Creating <em class="hero-accent">Extraordinary</em></span>
                <span class="hero-line">Culinary Experiences</span>
            </h1>
            <p class="hero-desc">
                From grand wedding celebrations to intimate family gatherings, we bring exceptional flavours, elegant presentation, and thoughtful hospitality to every occasion.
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

<!-- WELCOME / INTRODUCTION -->
<section class="welcome-section" id="welcome" aria-label="Welcome to Nitin Catering">
    <div class="welcome-ornament welcome-ornament-tl" aria-hidden="true"></div>
    <div class="welcome-ornament welcome-ornament-br" aria-hidden="true"></div>

    <div class="welcome-layout">
        <div class="welcome-media" data-aos="fade-right">
            <img
                src="<?php echo e(SITE_URL); ?>/assets/images/hero/indian-wedding-catering-hero.jpg"
                alt="Premium Indian catering food presentation by Nitin Catering"
                width="900"
                height="720"
                loading="lazy"
            >
            <svg class="welcome-curve" viewBox="0 0 240 900" preserveAspectRatio="none" aria-hidden="true">
                <path class="welcome-curve-fill" d="M240 0 C150 90 55 180 95 320 C140 470 35 560 85 700 C115 780 170 840 240 900 L240 0 Z"/>
                <path class="welcome-curve-stroke" d="M175 0 C95 100 30 190 75 330 C120 480 15 570 65 710 C95 790 150 850 215 900" fill="none"/>
            </svg>
        </div>

        <div class="welcome-content" data-aos="fade-left">
            <p class="welcome-label">
                <span class="welcome-label-line" aria-hidden="true"></span>
                Welcome to Nitin Catering
                <span class="welcome-label-line" aria-hidden="true"></span>
            </p>

            <h2 class="welcome-title">
                Where Exceptional Food Meets Unforgettable
                <span class="welcome-title-accent">Celebrations</span>
            </h2>

            <p class="welcome-desc">
                Every celebration deserves something special. At Nitin Catering, we believe great food brings people together and turns memorable occasions into extraordinary experiences. From beautifully planned weddings to corporate gatherings and family celebrations, we focus on quality ingredients, delicious flavours, elegant presentation, and attentive service.
            </p>

            <a href="<?php echo e(SITE_URL); ?>/about.php" class="btn btn-welcome">
                Discover Our Story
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

<!-- SERVICES -->
<section class="services-section" id="services" aria-label="Our Services">
    <?php
    $elite_services = [
        ['id' => 'wedding', 'title' => 'Wedding Catering', 'desc' => 'Elegant multi-cuisine menus crafted for grand wedding celebrations.', 'img' => 'wedding-catering.jpg', 'alt' => 'Wedding catering by Nitin Catering', 'icon' => 'fa-ring'],
        ['id' => 'corporate', 'title' => 'Corporate Catering', 'desc' => 'Professional catering solutions for meetings, conferences and office events.', 'img' => 'corporate-event-catering.jpg', 'alt' => 'Corporate catering services', 'icon' => 'fa-briefcase'],
        ['id' => 'event', 'title' => 'Event Catering', 'desc' => 'Perfect catering arrangements for parties, receptions and special occasions.', 'img' => 'engagement-reception.jpg', 'alt' => 'Event catering setup', 'icon' => 'fa-calendar-check'],
        ['id' => 'birthday', 'title' => 'Birthday Parties', 'desc' => 'Delicious food and delightful arrangements for birthday celebrations.', 'img' => 'birthday-party-catering.jpg', 'alt' => 'Birthday party catering', 'icon' => 'fa-cake-candles'],
        ['id' => 'private', 'title' => 'Private Parties', 'desc' => 'Customised catering for family gatherings and private celebrations.', 'img' => 'private-family.jpg', 'alt' => 'Private party catering', 'icon' => 'fa-concierge-bell'],
        ['id' => 'custom', 'title' => 'Custom Menus', 'desc' => 'Personalised menus designed according to your taste and preferences.', 'img' => 'multi-cuisine.jpg', 'alt' => 'Custom catering menus', 'icon' => 'fa-utensils'],
    ];
    ?>
    <div class="elite-panel" id="signature-offerings">
        <div class="elite-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/services-cream-floral-bg.jpg');" role="presentation"></div>
        <div class="elite-overlay" aria-hidden="true"></div>

        <div class="container elite-wrap">
            <header class="elite-header" data-aos="fade-up">
                <span class="elite-cloche" aria-hidden="true"><i class="fas fa-concierge-bell"></i></span>
                <div class="elite-title-row">
                    <span class="elite-rule" aria-hidden="true"></span>
                    <h3 class="elite-title">Our Catering Services</h3>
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
                        <h4><?php echo e($s['title']); ?></h4>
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
    </div>
</section>

<!-- THE CULINARY EXPERIENCE -->
<section class="culinary-section" id="experience" aria-label="The Culinary Experience">
    <div class="culinary-media" data-aos="fade-right">
        <img
            src="<?php echo e(SITE_URL); ?>/assets/images/about/culinary-dish.jpg"
            alt="Indian curry and naan – every dish tells a delicious story"
            width="900"
            height="700"
            loading="lazy"
        >
        <svg class="culinary-curve" viewBox="0 0 240 900" preserveAspectRatio="none" aria-hidden="true">
            <path class="culinary-curve-fill" d="M240 0 C150 80 40 170 70 320 C105 480 20 560 55 700 C80 790 145 850 240 900 L240 0 Z"/>
            <path class="culinary-curve-stroke" d="M175 0 C95 90 20 180 55 330 C95 490 10 570 50 710 C75 800 140 860 210 900" fill="none"/>
        </svg>
    </div>

    <div class="culinary-content" data-aos="fade-left">
        <div class="culinary-leaf culinary-leaf-1" aria-hidden="true"></div>
        <div class="culinary-leaf culinary-leaf-2" aria-hidden="true"></div>

        <p class="culinary-eyebrow">
            <span class="culinary-eyebrow-line" aria-hidden="true"></span>
            Our Culinary Journey
            <span class="culinary-eyebrow-line" aria-hidden="true"></span>
        </p>
        <h2 class="culinary-title">
            Every Dish Tells a
            <span class="culinary-title-accent">Delicious Story</span>
        </h2>
        <p class="culinary-desc">
            A perfect blend of tradition and taste, our catering brings people together through exceptional food, warm hospitality, and unforgettable experiences.
        </p>
        <a href="<?php echo e(SITE_URL); ?>/services.php" class="btn btn-culinary">
            Explore Our Menu
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-section" id="why-us" aria-label="Why Choose Us">
    <div class="why-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/about/why-cream-dishes-bg.jpg');" role="presentation"></div>
    <div class="why-overlay" aria-hidden="true"></div>
    <div class="why-decor why-decor-hat" aria-hidden="true">
        <i class="fas fa-hat-chef"></i>
    </div>
    <div class="why-decor why-decor-wave" aria-hidden="true"></div>
    <div class="why-decor why-decor-dots" aria-hidden="true"></div>

    <div class="container">
        <div class="why-header" data-aos="fade-up">
            <span class="why-hat-icon" aria-hidden="true"><i class="fas fa-hat-chef"></i></span>
            <p class="why-eyebrow">Our Catering Services</p>
            <h2 class="why-title">
                More Than Catering, We Create
                <em class="why-title-accent">Experiences</em>
            </h2>
        </div>

        <div class="why-cards">
            <article class="why-card" data-aos="fade-up" data-aos-delay="0">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-utensils"></i></span>
                <h3>Delicious Food</h3>
                <p>Crafted with passion for every occasion.</p>
            </article>
            <article class="why-card" data-aos="fade-up" data-aos-delay="80">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-concierge-bell"></i></span>
                <h3>Elegant Presentation</h3>
                <p>A feast for both eyes and taste buds.</p>
            </article>
            <article class="why-card" data-aos="fade-up" data-aos-delay="160">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-users"></i></span>
                <h3>Professional Service</h3>
                <p>Committed to make your event special.</p>
            </article>
            <article class="why-card" data-aos="fade-up" data-aos-delay="240">
                <span class="why-card-icon" aria-hidden="true"><i class="fas fa-star"></i></span>
                <h3>Customized Menus</h3>
                <p>Tailored to your unique preferences.</p>
            </article>
        </div>
    </div>
</section>

<!-- GALLERY -->
<section class="section section-ivory" id="gallery">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">Our Event Gallery</p>
            <h2 class="section-title">A Glimpse of Beautiful Celebrations</h2>
            <div class="gold-line center"></div>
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

        <div class="text-center mt-4" data-aos="fade-up">
            <a href="<?php echo e(SITE_URL); ?>/gallery.php" class="btn btn-burgundy">View Full Gallery</a>
        </div>
    </div>
</section>

<!-- PROCESS -->
<section class="section section-white" id="process">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">How It Works</p>
            <h2 class="section-title">From Your Vision to a Beautiful Celebration</h2>
            <div class="gold-line center"></div>
        </div>

        <div class="process-timeline">
            <div class="process-step">
                <div class="process-num">01</div>
                <h3>Share Your Event Details</h3>
                <p>Tell us about your occasion, guest count, and preferences so we can understand your vision.</p>
            </div>
            <div class="process-step">
                <div class="process-num">02</div>
                <h3>Plan Your Catering Menu</h3>
                <p>We help you curate a menu that suits the celebration, flavours, and style you have in mind.</p>
            </div>
            <div class="process-step">
                <div class="process-num">03</div>
                <h3>Prepare &amp; Arrange</h3>
                <p>Our team prepares the food with care and arranges a beautiful presentation for your event.</p>
            </div>
            <div class="process-step">
                <div class="process-num">04</div>
                <h3>Enjoy the Celebration</h3>
                <p>Relax and celebrate while we take care of the catering with attentive hospitality.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-banner">
    <div class="cta-banner-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <p class="eyebrow">Start Planning</p>
            <h2>Let's Make Your Next Celebration Delicious</h2>
            <p>Tell us about your upcoming event and let's plan a catering experience your guests will remember.</p>
            <div class="cta-actions">
                <a href="tel:<?php echo e(SITE_PHONE_RAW); ?>" class="btn btn-gold"><i class="fas fa-phone"></i> Call Us Now</a>
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT PREVIEW -->
<section class="section section-ivory" id="contact-preview">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">Get In Touch</p>
            <h2 class="section-title">Let's Plan Something Special</h2>
            <div class="gold-line center"></div>
            <p class="section-desc">
                Based in Param Puri, Uttam Nagar, New Delhi — serving weddings, corporate events, and celebrations across West Delhi.
            </p>
        </div>
        <div class="text-center" data-aos="fade-up">
            <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-burgundy">Contact Nitin Catering</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
