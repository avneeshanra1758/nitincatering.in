<?php
require_once __DIR__ . '/includes/config.php';
$current_page = 'contact';
$meta = page_meta(
    'Contact Nitin Catering – Uttam Nagar, New Delhi',
    'Contact Nitin Catering in Param Puri, Uttam Nagar, New Delhi. Call +91 92789 17910 or email Cateringnitin@gmail.com to plan wedding and event catering.',
    '/contact.php'
);
$body_class = 'page-contact';

$status = isset($_GET['status']) ? $_GET['status'] : '';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="page-hero-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="page-hero-overlay"></div>
    <div class="container">
        <div class="page-hero-content" data-aos="fade-up">
            <p class="eyebrow">Contact Us</p>
            <h1>Let's Plan Something<br>Special Together</h1>
        </div>
    </div>
</section>

<section class="contact-premium" aria-label="Contact Nitin Catering">
    <div class="contact-premium-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/services-cream-floral-bg.jpg');" role="presentation"></div>
    <div class="contact-premium-overlay" aria-hidden="true"></div>

    <div class="container contact-premium-wrap">
        <div class="contact-quick" data-aos="fade-up">
            <a class="contact-quick-item" href="tel:<?php echo e(SITE_PHONE_RAW); ?>">
                <span class="contact-quick-icon" aria-hidden="true"><i class="fas fa-phone"></i></span>
                <span class="contact-quick-label">Call Us</span>
                <span class="contact-quick-value"><?php echo e(SITE_PHONE); ?></span>
            </a>
            <a class="contact-quick-item" href="mailto:<?php echo e(SITE_EMAIL); ?>">
                <span class="contact-quick-icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                <span class="contact-quick-label">Email</span>
                <span class="contact-quick-value"><?php echo e(SITE_EMAIL); ?></span>
            </a>
            <a class="contact-quick-item" href="<?php echo e(SOCIAL_WHATSAPP); ?>" target="_blank" rel="noopener noreferrer">
                <span class="contact-quick-icon" aria-hidden="true"><i class="fab fa-whatsapp"></i></span>
                <span class="contact-quick-label">WhatsApp</span>
                <span class="contact-quick-value">Chat Instantly</span>
            </a>
            <a class="contact-quick-item" href="<?php echo e(MAPS_SEARCH_URL); ?>" target="_blank" rel="noopener noreferrer">
                <span class="contact-quick-icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                <span class="contact-quick-label">Visit Us</span>
                <span class="contact-quick-value">Uttam Nagar, Delhi</span>
            </a>
        </div>

        <div class="contact-stage">
            <aside class="contact-side" data-aos="fade-right">
                <p class="contact-side-eyebrow">
                    <span class="contact-side-line" aria-hidden="true"></span>
                    Get In Touch
                </p>
                <h2 class="contact-side-title">We're Ready to Craft Your Celebration</h2>
                <p class="contact-side-desc">
                    Share your event details and our team will help you plan a memorable catering experience with authentic flavours and elegant hospitality.
                </p>

                <ul class="contact-side-list">
                    <li>
                        <span class="contact-side-icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                        <div>
                            <strong>Address</strong>
                            <a href="<?php echo e(MAPS_SEARCH_URL); ?>" target="_blank" rel="noopener noreferrer"><?php echo e(SITE_ADDRESS); ?></a>
                        </div>
                    </li>
                    <li>
                        <span class="contact-side-icon" aria-hidden="true"><i class="fas fa-phone"></i></span>
                        <div>
                            <strong>Phone</strong>
                            <a href="tel:<?php echo e(SITE_PHONE_RAW); ?>"><?php echo e(SITE_PHONE); ?></a>
                        </div>
                    </li>
                    <li>
                        <span class="contact-side-icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:<?php echo e(SITE_EMAIL); ?>"><?php echo e(SITE_EMAIL); ?></a>
                        </div>
                    </li>
                    <li>
                        <span class="contact-side-icon" aria-hidden="true"><i class="fas fa-clock"></i></span>
                        <div>
                            <strong>Availability</strong>
                            <span>Open for enquiries · 24/7 support</span>
                        </div>
                    </li>
                </ul>

                <div class="contact-side-actions">
                    <a href="<?php echo e(SOCIAL_WHATSAPP); ?>?text=<?php echo rawurlencode('Hello Nitin Catering, I would like to enquire about catering for my event.'); ?>" class="btn contact-wa-btn" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        WhatsApp Us
                    </a>
                    <a href="<?php echo e(MAPS_SEARCH_URL); ?>" class="btn contact-map-btn" target="_blank" rel="noopener noreferrer">
                        <i class="fas fa-location-arrow" aria-hidden="true"></i>
                        View on Maps
                    </a>
                </div>
            </aside>

            <div class="contact-form-panel" data-aos="fade-left">
                <header class="contact-form-header">
                    <h3>Send Your Enquiry</h3>
                    <p>Fill in the details below and we'll get back to you shortly.</p>
                </header>

                <?php if ($status === 'success'): ?>
                    <div class="alert alert-success" role="alert">
                        Thank you. Your enquiry details have been prepared. If your email client opened, please send the message. You can also reach us on WhatsApp for a quicker response.
                    </div>
                <?php elseif ($status === 'sent'): ?>
                    <div class="alert alert-success" role="alert">
                        Thank you. Your enquiry has been submitted. We will get back to you soon.
                    </div>
                <?php elseif ($status === 'error'): ?>
                    <div class="alert alert-error" role="alert">
                        Something went wrong. Please try again, call us, or message us on WhatsApp.
                    </div>
                <?php endif; ?>

                <form id="contactForm" class="contact-form" action="<?php echo e(SITE_URL); ?>/contact-process.php" method="POST" novalidate>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fullName">Full Name *</label>
                            <input type="text" id="fullName" name="fullName" required autocomplete="name" placeholder="Your full name">
                            <span class="error-msg">Please enter your full name.</span>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required autocomplete="tel" placeholder="+91 XXXXX XXXXX">
                            <span class="error-msg">Please enter a valid phone number.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required autocomplete="email" placeholder="you@example.com">
                        <span class="error-msg">Please enter a valid email address.</span>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="eventType">Event Type *</label>
                            <select id="eventType" name="eventType" required>
                                <option value="">Select event type</option>
                                <option value="Wedding">Wedding</option>
                                <option value="Engagement / Reception">Engagement / Reception</option>
                                <option value="Pre-Wedding Function">Pre-Wedding Function</option>
                                <option value="Birthday / Party">Birthday / Party</option>
                                <option value="Corporate Event">Corporate Event</option>
                                <option value="Family / Private Event">Family / Private Event</option>
                                <option value="Other">Other</option>
                            </select>
                            <span class="error-msg">Please select an event type.</span>
                        </div>
                        <div class="form-group">
                            <label for="eventDate">Event Date *</label>
                            <input type="date" id="eventDate" name="eventDate" required>
                            <span class="error-msg">Please choose an event date.</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="guests">Number of Guests</label>
                        <input type="number" id="guests" name="guests" min="1" max="99999" placeholder="Approximate guest count">
                        <span class="error-msg">Please enter a valid guest count.</span>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required placeholder="Tell us about your event, preferred cuisine, and any special requirements..."></textarea>
                        <span class="error-msg">Please write a short message (at least 10 characters).</span>
                    </div>

                    <div class="contact-form-actions">
                        <button type="submit" class="btn btn-burgundy contact-submit-btn">
                            <i class="fas fa-paper-plane" aria-hidden="true"></i>
                            Send Enquiry
                        </button>
                        <a href="<?php echo e(SOCIAL_WHATSAPP); ?>?text=<?php echo rawurlencode('Hello Nitin Catering, I would like to enquire about catering for my event.'); ?>" class="btn btn-outline-gold" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp" aria-hidden="true"></i>
                            WhatsApp Enquiry
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="contact-map-section" aria-label="Our Location">
    <div class="container">
        <div class="contact-map-header" data-aos="fade-up">
            <p class="eyebrow">Find Us</p>
            <h2 class="section-title">Param Puri, Uttam Nagar, New Delhi</h2>
            <div class="gold-line"></div>
            <p class="section-desc">Serving weddings, corporate events, and celebrations across West Delhi and nearby areas.</p>
        </div>
        <div class="contact-map-frame" data-aos="fade-up">
            <iframe
                title="Nitin Catering location on Google Maps"
                src="https://maps.google.com/maps?q=<?php echo rawurlencode(SITE_ADDRESS); ?>&z=14&output=embed"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
            ></iframe>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="cta-banner-bg" style="background-image: url('<?php echo e(SITE_URL); ?>/assets/images/hero/luxury-buffet-cta.jpg');"></div>
    <div class="cta-banner-overlay"></div>
    <div class="container">
        <div class="cta-banner-content" data-aos="fade-up">
            <h2>Prefer to Talk Directly?</h2>
            <p>Call or WhatsApp us and let's start planning your celebration today.</p>
            <div class="cta-actions">
                <a href="tel:<?php echo e(SITE_PHONE_RAW); ?>" class="btn btn-gold"><i class="fas fa-phone"></i> Call Us Now</a>
                <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i> WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
