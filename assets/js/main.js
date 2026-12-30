/**
 * Nitin Catering – Main Interactions
 * GSAP + ScrollTrigger + AOS + Swiper
 */
(function () {
  "use strict";

  const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function revealAllContent() {
    document.querySelectorAll("[data-aos], .service-card, .feature-block, .process-step, .elite-card, .welcome-media, .welcome-content, .culinary-media, .culinary-content").forEach(function (el) {
      el.classList.add("aos-animate");
      el.style.opacity = "1";
      el.style.visibility = "visible";
      el.style.transform = "none";
      el.style.pointerEvents = "auto";
      if (typeof gsap !== "undefined") {
        try {
          gsap.set(el, { clearProps: "opacity,visibility,transform" });
          el.style.opacity = "1";
          el.style.visibility = "visible";
          el.style.transform = "none";
        } catch (err) {}
      }
    });

    document.querySelectorAll(".hero-label, .hero h1, .hero-desc, .hero-actions, .hero-feature-item").forEach(function (el) {
      el.style.opacity = "1";
      el.style.visibility = "visible";
      el.style.transform = "none";
    });
  }

  /* ---------- GSAP setup FIRST (before any scrollTrigger usage) ---------- */
  if (typeof gsap !== "undefined") {
    try {
      if (typeof ScrollTrigger !== "undefined") {
        gsap.registerPlugin(ScrollTrigger);
      }
      gsap.defaults({ ease: "power2.out" });
      if (prefersReducedMotion && typeof ScrollTrigger !== "undefined") {
        ScrollTrigger.config({ limitCallbacks: true });
      }
    } catch (err) {}
  }

  /* ---------- AOS ---------- */
  if (typeof AOS !== "undefined") {
    try {
      AOS.init({
        duration: prefersReducedMotion ? 0 : 700,
        easing: "ease-out-cubic",
        once: true,
        offset: 40,
        disable: prefersReducedMotion,
      });
    } catch (err) {}
  }

  /* Always reveal content immediately so pages never stay blank */
  revealAllContent();
  document.body.classList.add("loaded", "content-ready");

  /* ---------- Hero background video ---------- */
  const heroVideo = document.querySelector(".hero-video");
  if (heroVideo) {
    if (prefersReducedMotion) {
      heroVideo.pause();
      heroVideo.removeAttribute("autoplay");
    } else {
      const tryPlay = heroVideo.play();
      if (tryPlay && typeof tryPlay.catch === "function") {
        tryPlay.catch(function () {});
      }
    }
  }

  /* ---------- Hero GSAP timeline ---------- */
  let heroAnimated = false;

  function initHeroAnimation() {
    if (heroAnimated) return;
    heroAnimated = true;

    const hero = document.querySelector(".hero");
    if (!hero) return;

    const heroEls = ".hero-label, .hero h1, .hero-desc, .hero-actions, .hero-feature-item";

    if (prefersReducedMotion || typeof gsap === "undefined") {
      document.querySelectorAll(heroEls).forEach(function (el) {
        el.style.opacity = "1";
        el.style.transform = "none";
      });
      return;
    }

    try {
      gsap.fromTo(
        ".hero-bg",
        { scale: 1.04 },
        { scale: 1, duration: 2, ease: "power1.out" }
      );

      gsap.fromTo(
        ".hero-label, .hero h1, .hero-desc, .hero-actions",
        { opacity: 0, y: 24 },
        { opacity: 1, y: 0, duration: 0.85, stagger: 0.12, ease: "power3.out", delay: 0.05 }
      );

      gsap.fromTo(
        ".hero-feature-item",
        { opacity: 0, y: 14 },
        { opacity: 1, y: 0, duration: 0.5, stagger: 0.08, ease: "power3.out", delay: 0.4 }
      );

      if (typeof ScrollTrigger !== "undefined") {
        gsap.to(".hero-bg", {
          yPercent: 8,
          ease: "none",
          scrollTrigger: {
            trigger: ".hero",
            start: "top top",
            end: "bottom top",
            scrub: true,
          },
        });
      }
    } catch (err) {
      document.querySelectorAll(heroEls).forEach(function (el) {
        el.style.opacity = "1";
        el.style.transform = "none";
      });
    }
  }

  initHeroAnimation();

  /* Safety reveals */
  setTimeout(revealAllContent, 100);
  setTimeout(revealAllContent, 600);
  window.addEventListener("load", function () {
    revealAllContent();
    if (typeof AOS !== "undefined") {
      try { AOS.refreshHard(); } catch (err) {}
    }
  });

  /* ---------- Header scroll ---------- */
  const header = document.getElementById("siteHeader");
  const backToTop = document.getElementById("backToTop");

  function onScroll() {
    const y = window.scrollY || window.pageYOffset;
    if (header) {
      header.classList.toggle("scrolled", y > 60);
    }
    if (backToTop) {
      backToTop.classList.toggle("show", y > 500);
    }
  }

  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  if (backToTop) {
    backToTop.addEventListener("click", function () {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? "auto" : "smooth" });
    });
  }

  /* ---------- Mobile menu ---------- */
  const menuToggle = document.getElementById("menuToggle");
  const mainNav = document.getElementById("mainNav");
  const navOverlay = document.getElementById("navOverlay");

  function closeMenu() {
    if (!menuToggle || !mainNav) return;
    menuToggle.classList.remove("active");
    menuToggle.setAttribute("aria-expanded", "false");
    mainNav.classList.remove("open");
    if (navOverlay) navOverlay.classList.remove("show");
    document.body.style.overflow = "";
  }

  function openMenu() {
    menuToggle.classList.add("active");
    menuToggle.setAttribute("aria-expanded", "true");
    mainNav.classList.add("open");
    if (navOverlay) navOverlay.classList.add("show");
    document.body.style.overflow = "hidden";
  }

  if (menuToggle && mainNav) {
    menuToggle.addEventListener("click", function () {
      if (mainNav.classList.contains("open")) closeMenu();
      else openMenu();
    });
  }

  if (navOverlay) navOverlay.addEventListener("click", closeMenu);

  document.querySelectorAll(".main-nav a").forEach(function (link) {
    link.addEventListener("click", closeMenu);
  });

  /* ---------- Gallery filter + lightbox ---------- */
  const filterBtns = document.querySelectorAll(".filter-btn");
  const galleryItems = document.querySelectorAll(".gallery-item");

  filterBtns.forEach(function (btn) {
    btn.addEventListener("click", function () {
      filterBtns.forEach(function (b) {
        b.classList.remove("active");
      });
      btn.classList.add("active");
      const filter = btn.getAttribute("data-filter");

      galleryItems.forEach(function (item) {
        const cat = item.getAttribute("data-category");
        const show = filter === "all" || cat === filter;
        item.classList.toggle("hide", !show);
      });

      if (typeof AOS !== "undefined") AOS.refresh();
      if (typeof ScrollTrigger !== "undefined") ScrollTrigger.refresh();
    });
  });

  let lightbox = document.querySelector(".lightbox");
  if (!lightbox && galleryItems.length) {
    lightbox = document.createElement("div");
    lightbox.className = "lightbox";
    lightbox.innerHTML = '<button class="lightbox-close" aria-label="Close">&times;</button><img src="" alt="">';
    document.body.appendChild(lightbox);
  }

  if (lightbox) {
    const lbImg = lightbox.querySelector("img");
    const lbClose = lightbox.querySelector(".lightbox-close");

    galleryItems.forEach(function (item) {
      item.addEventListener("click", function () {
        const img = item.querySelector("img");
        if (!img) return;
        lbImg.src = img.src;
        lbImg.alt = img.alt || "";
        lightbox.classList.add("open");
        document.body.style.overflow = "hidden";
      });
    });

    function closeLightbox() {
      lightbox.classList.remove("open");
      document.body.style.overflow = "";
    }

    if (lbClose) lbClose.addEventListener("click", closeLightbox);
    lightbox.addEventListener("click", function (e) {
      if (e.target === lightbox) closeLightbox();
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") closeLightbox();
    });
  }

  /* ---------- Swiper ---------- */
  if (typeof Swiper !== "undefined" && document.querySelector(".services-swiper")) {
    new Swiper(".services-swiper", {
      slidesPerView: 1.15,
      spaceBetween: 16,
      pagination: { el: ".swiper-pagination", clickable: true },
      breakpoints: {
        576: { slidesPerView: 1.4 },
        768: { slidesPerView: 2.2 },
        992: { slidesPerView: 3, spaceBetween: 24 },
      },
    });
  }

  /* ---------- Contact form validation ---------- */
  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      let valid = true;

      function check(id, test) {
        const group = document.getElementById(id)?.closest(".form-group");
        const el = document.getElementById(id);
        if (!el || !group) return;
        const ok = test(el.value.trim());
        group.classList.toggle("has-error", !ok);
        if (!ok) valid = false;
      }

      check("fullName", function (v) { return v.length >= 2; });
      check("phone", function (v) { return /^[+0-9\s\-()]{8,15}$/.test(v); });
      check("email", function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); });
      check("eventType", function (v) { return v !== ""; });
      check("eventDate", function (v) { return v !== ""; });
      check("guests", function (v) {
        return v === "" || (parseInt(v, 10) > 0 && parseInt(v, 10) < 100000);
      });
      check("message", function (v) { return v.length >= 10; });

      if (!valid) {
        e.preventDefault();
        const firstErr = contactForm.querySelector(".has-error");
        if (firstErr) firstErr.scrollIntoView({ behavior: "smooth", block: "center" });
      }
    });

    contactForm.querySelectorAll("input, select, textarea").forEach(function (el) {
      el.addEventListener("input", function () {
        el.closest(".form-group")?.classList.remove("has-error");
      });
    });
  }

  /* ---------- Smooth anchor links ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener("click", function (e) {
      const id = this.getAttribute("href");
      if (id.length < 2) return;
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      const offset = (header ? header.offsetHeight : 80) + 12;
      const top = target.getBoundingClientRect().top + window.pageYOffset - offset;
      window.scrollTo({ top: top, behavior: prefersReducedMotion ? "auto" : "smooth" });
    });
  });
})();
