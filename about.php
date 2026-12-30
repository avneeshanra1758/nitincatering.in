<?php
require_once __DIR__ . '/includes/config.php';
$current_page = 'about';
$meta = page_meta(
    'About Us – Premium Indian Caterers in Uttam Nagar',
    'Learn about Nitin Catering, a premium Indian catering brand in Param Puri, Uttam Nagar, New Delhi. Quality food, elegant presentation, and thoughtful hospitality for every celebration.',
    '/about.php'
);
$body_class = 'page-about';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="page-hero-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/about/about-hero-bg.jpg');"></div>
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <p class="eyebrow">About Us</p>
            <h1>The Story Behind Nitin Catering</h1>
        </div>
    </div>
</section>

<section class="section section-ivory">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-image" data-aos="fade-right">
                <img src="<?php echo e(SITE_URL); ?>/assets/images/about/premium-indian-food.jpg" alt="Nitin Catering premium Indian food presentation" width="800" height="560" loading="lazy">
            </div>
            <div class="intro-text" data-aos="fade-left">
                <p class="eyebrow">Who We Are</p>
                <h2 class="section-title">Where Exceptional Food Meets Unforgettable Celebrations</h2>
                <div class="gold-line"></div>
                <p class="section-desc">
                    Every celebration deserves something special. At Nitin Catering, we believe great food brings people together and turns memorable occasions into extraordinary experiences.
                </p>
                <p class="section-desc">
                    From beautifully planned weddings to corporate gatherings and family celebrations, we focus on quality ingredients, delicious flavours, elegant presentation, and attentive service. Based in Param Puri, Uttam Nagar, New Delhi, we proudly serve catering needs across West Delhi and surrounding areas.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section section-white">
    <div class="container">
        <div class="section-header center" data-aos="fade-up">
            <p class="eyebrow">Our Approach</p>
            <h2 class="section-title">Crafted With Care for Every Occasion</h2>
            <div class="gold-line center"></div>
        </div>
        <div class="about-values">
            <div class="value-card" data-aos="fade-up">
                <h3>Thoughtful Menus</h3>
                <p>We plan menus around your occasion, guest preferences, and the flavours that make celebrations feel complete.</p>
            </div>
            <div class="value-card" data-aos="fade-up" data-aos-delay="100">
                <h3>Beautiful Presentation</h3>
                <p>Food should look as inviting as it tastes. We pay careful attention to arrangement and buffet styling.</p>
            </div>
            <div class="value-card" data-aos="fade-up" data-aos-delay="200">
                <h3>Warm Hospitality</h3>
                <p>Attentive service and smooth coordination help your guests feel welcomed and well cared for.</p>
            </div>
        </div>
    </div>
</section>

<section class="why-section" aria-label="Why Families Choose Us">
    <div class="why-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/about/why-cream-dishes-bg.jpg');" role="presentation"></div>
    <div class="why-overlay" aria-hidden="true"></div>
    <div class="why-decor why-decor-hat" aria-hidden="true"><i class="fas fa-hat-chef"></i></div>
    <div class="why-decor why-decor-wave" aria-hidden="true"></div>
    <div class="why-decor why-decor-dots" aria-hidden="true"></div>
    <div class="container">
        <div class="why-header" data-aos="fade-up">
            <span class="why-hat-icon" aria-hidden="true"><i class="fas fa-hat-chef"></i></span>
            <p class="why-eyebrow">Why Families Choose Us</p>
            <h2 class="why-title">
                More Than Catering, We Create
                <em class="why-title-accent">Experiences</em>
            </h2>
        </div>
        <div class="why-cards">
            <article class="why-card" data-aos="fade-up">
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

<section class="cta-banner">
    <div class="cta-banner-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <h2>Ready to Plan Your Celebration?</h2>
            <p>Speak with Nitin Catering about your wedding, corporate event, or family gathering.</p>
            <div class="cta-actions">
                <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-gold">Get In Touch</a>
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
