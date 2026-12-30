<?php
if (!defined('SITE_NAME')) { require_once __DIR__ . '/config.php'; }
$current_page = $current_page ?? '';
?>
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-top-cta">
            <div class="container footer-top-cta-inner">
                <div class="footer-top-copy">
                    <p class="footer-top-eyebrow">Ready to celebrate?</p>
                    <h2 class="footer-top-title">Let's make your next event unforgettable</h2>
                </div>
                <div class="footer-top-actions">
                    <a href="<?php echo e(SITE_URL); ?>/contact.php" class="btn btn-gold">
                        <i class="fas fa-concierge-bell" aria-hidden="true"></i>
                        Book Catering
                    </a>
                    <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="btn btn-outline-light" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp" aria-hidden="true"></i>
                        WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-main">
            <div class="container">
                <div class="footer-grid">
                    <div class="footer-brand-col">
                        <a href="<?php echo e(SITE_URL); ?>/" class="footer-brand">
                            <img src="<?php echo e(SITE_LOGO); ?>" alt="Nitin Catering" class="footer-logo-img" width="180" height="80">
                        </a>
                        <p class="footer-about">
                            Premium Indian catering for weddings, corporate events, and celebrations across Uttam Nagar &amp; West Delhi.
                        </p>
                        <div class="footer-social">
                            <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                            <a href="<?php echo e(SOCIAL_INSTAGRAM); ?>" <?php echo SOCIAL_INSTAGRAM === '#' ? '' : 'target="_blank" rel="noopener noreferrer"'; ?> aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="<?php echo e(SOCIAL_FACEBOOK); ?>" <?php echo SOCIAL_FACEBOOK === '#' ? '' : 'target="_blank" rel="noopener noreferrer"'; ?> aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                            <a href="mailto:<?php echo e(SITE_EMAIL); ?>" aria-label="Email"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>

                    <div class="footer-col">
                        <h3 class="footer-heading">Quick Links</h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo e(SITE_URL); ?>/">Home</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/about.php">About Us</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/services.php">Services</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/gallery.php">Gallery</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/locations.php">Locations</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/contact.php">Contact</a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h3 class="footer-heading">Our Services</h3>
                        <ul class="footer-links">
                            <li><a href="<?php echo e(SITE_URL); ?>/services.php#wedding">Wedding Catering</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/services.php#corporate">Corporate Catering</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/services.php#birthday">Birthday Catering</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/services.php#live-counter">Live Food Counters</a></li>
                            <li><a href="<?php echo e(SITE_URL); ?>/services.php#outdoor">Outdoor Catering</a></li>
                        </ul>
                    </div>

                    <div class="footer-col footer-contact-col">
                        <h3 class="footer-heading">Get In Touch</h3>
                        <ul class="footer-contact">
                            <li>
                                <span class="footer-contact-icon" aria-hidden="true"><i class="fas fa-map-marker-alt"></i></span>
                                <a href="<?php echo e(MAPS_SEARCH_URL); ?>" target="_blank" rel="noopener noreferrer"><?php echo e(SITE_ADDRESS); ?></a>
                            </li>
                            <li>
                                <span class="footer-contact-icon" aria-hidden="true"><i class="fas fa-phone"></i></span>
                                <a href="tel:<?php echo e(SITE_PHONE_RAW); ?>"><?php echo e(SITE_PHONE); ?></a>
                            </li>
                            <li>
                                <span class="footer-contact-icon" aria-hidden="true"><i class="fas fa-envelope"></i></span>
                                <a href="mailto:<?php echo e(SITE_EMAIL); ?>"><?php echo e(SITE_EMAIL); ?></a>
                            </li>
                        </ul>
                        <a href="tel:<?php echo e(SITE_PHONE_RAW); ?>" class="footer-call-pill">
                            <i class="fas fa-phone-alt" aria-hidden="true"></i>
                            Call Now
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p class="copyright">&copy; <?php echo date('Y'); ?> <?php echo e(SITE_NAME); ?>. All rights reserved.</p>
                <p class="footer-tagline">Premium Indian Catering · Uttam Nagar, Delhi</p>
            </div>
        </div>
    </footer>

    <!-- Mobile App-style Bottom Nav -->
    <nav class="mobile-app-nav" aria-label="Mobile quick navigation">
        <a href="<?php echo e(SITE_URL); ?>/" class="mobile-app-nav-item <?php echo is_active('home', $current_page); ?>">
            <i class="fas fa-home" aria-hidden="true"></i>
            <span>Home</span>
        </a>
        <a href="<?php echo e(SITE_URL); ?>/services.php" class="mobile-app-nav-item <?php echo is_active('services', $current_page); ?>">
            <i class="fas fa-utensils" aria-hidden="true"></i>
            <span>Services</span>
        </a>
        <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="mobile-app-nav-item mobile-app-nav-fab" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <span class="mobile-app-nav-fab-btn"><i class="fab fa-whatsapp" aria-hidden="true"></i></span>
            <span>Chat</span>
        </a>
        <a href="<?php echo e(SITE_URL); ?>/gallery.php" class="mobile-app-nav-item <?php echo is_active('gallery', $current_page); ?>">
            <i class="fas fa-images" aria-hidden="true"></i>
            <span>Gallery</span>
        </a>
        <a href="<?php echo e(SITE_URL); ?>/contact.php" class="mobile-app-nav-item <?php echo is_active('contact', $current_page); ?>">
            <i class="fas fa-phone" aria-hidden="true"></i>
            <span>Contact</span>
        </a>
    </nav>

    <!-- Back to top -->
    <button class="back-to-top" id="backToTop" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Floating WhatsApp (desktop) -->
    <a href="<?php echo e(SOCIAL_WHATSAPP); ?>" class="float-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp us">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script defer src="<?php echo e(SITE_URL); ?>/assets/js/main.js?v=20261123w"></script>
</body>
</html>
