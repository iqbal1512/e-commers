<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!-- ================= HERO VIDEO ================= -->
<div class="hero-wrap hero-bread video-hero">

    <!-- VIDEO BACKGROUND -->
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="<?php echo get_theme_uri('images/hero.mp4'); ?>" type="video/mp4">
    </video>

    <!-- OVERLAY GELAP -->
    <div class="video-overlay"></div>

    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs">
                    <span class="mr-2"><?php echo anchor(base_url(), 'images'); ?></span>
                    <span>Tentang Kami</span>
                </p>
                <h1 class="mb-0 bread">Tentang Kami</h1>
            </div>
        </div>
    </div>
</div>
<!-- =============== END HERO VIDEO =============== -->

<section class="ftco-section ftco-no-pb ftco-no-pt bg-light">
    <div class="container">
        <div class="row">
            <div class="col-md-5 p-md-5 img img-2 d-flex justify-content-center align-items-center"
                style="background-image: url(<?php echo get_theme_uri('images/komputer2.jpg'); ?>);">
                <a href="https://www.youtube.com/embed/JTHqmCg8EDU?list=TLPQMjgxMTIwMjLuz7OrZ5IwkQ"
                    class="icon popup-vimeo d-flex justify-content-center align-items-center title=" Converse All Stars"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen">
                    <span class="icon-play">
                        <!-- <iframe width="640" height="360"
                            src="https://www.youtube.com/embed/JTHqmCg8EDU?list=TLPQMjgxMTIwMjLuz7OrZ5IwkQ"
                            title="Converse All Stars" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe> -->
                    </span>
                </a>
            </div>
            <div class="col-md-7 py-5 wrap-about pb-md-5 ftco-animate">
                <div class="heading-section-bold mb-4 mt-md-5">
                    <div class="ml-md-0">
                        <h2 class="mb-4"> <?php echo get_store_name(); ?></h2>
                    </div>
                </div>
                <div class="pb-md-5">
                    <p><?php echo get_settings('store_description'); ?></p>
                    <p><a href="<?php echo site_url('#produk'); ?>" class="btn btn-primary">Belanja sekarang!</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section testimony-section">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section ftco-animate text-center">
                <span class="subheading">Testimony</span>
                <h2 class="mb-4">Apa yang pelanggan kami katakan?</h2>
            </div>
        </div>
        <div class="row ftco-animate">
            <div class="col-md-12">
                <div class="carousel-testimony owl-carousel">
                    <?php if (count($reviews) > 0) : ?>
                    <?php foreach ($reviews as $review) : ?>
                    <div class="item">
                        <div class="testimony-wrap p-4 pb-5">
                            <div class="user-img mb-5"
                                style="background-image: url(<?php echo base_url('assets/uploads/users/' . $review->profile_picture); ?>)">
                                <span class="quote d-flex align-items-center justify-content-center">
                                    <i class="icon-quote-left"></i>
                                </span>
                            </div>
                            <div class="text text-center">
                                <p class="mb-5 pl-4 line"><?php echo $review->review_text; ?></p>
                                <p class="name"><?php echo $review->name; ?></p>
                                <span class="position"><?php echo get_formatted_date($review->review_date); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else : ?>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>


<section class="ftco-section">
    <div class="container">
        <div class="row no-gutters ftco-services">
            <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services mb-md-0 mb-4">
                    <div class="icon bg-color-1 active d-flex justify-content-center align-items-center mb-2">
                        <span class="flaticon-shipped"></span>
                    </div>
                    <div class="media-body">
                        <h3 class="heading">Gratis Ongkir</h3>
                        <span>Belanja minimal Rp
                            <?php echo format_rupiah(get_settings('min_shop_to_free_shipping_cost')); ?></span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services mb-md-0 mb-4">
                    <div class="icon bg-color-2 d-flex justify-content-center align-items-center mb-2">
                        <span class="bi bi-shield-check"></span>
                    </div>
                    <div class="media-body">
                        <h3 class="heading">Keamanan Terjaga</h3>
                        <span>Aman & Terpercaya</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services mb-md-0 mb-4">
                    <div class="icon bg-color-3 d-flex justify-content-center align-items-center mb-2">
                        <span class="flaticon-award"></span>
                    </div>
                    <div class="media-body">
                        <h3 class="heading">Kualitas Terbaik</h3>
                        <span>Kualitas dari Pertanian Terbaik</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services mb-md-0 mb-4">
                    <div class="icon bg-color-4 d-flex justify-content-center align-items-center mb-2">
                        <span class="flaticon-customer-service"></span>
                    </div>
                    <div class="media-body">


                        <h3 class="heading">Bantuan</h3>
                        <span>Bantuan 24/7 Selalu Online</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<script>
    document.querySelectorAll('.card').forEach(card => {
    let cooldown = false;

    card.addEventListener('mouseenter', () => {
        if (cooldown) return;

        cooldown = true;
        card.classList.add('card-flash');

        setTimeout(() => {
            card.classList.remove('card-flash');
        }, 120); // kilat cepat

        setTimeout(() => {
            cooldown = false;
        }, 700);
    });
});
/* =========================================
   ELECTRIC CARD — STOP SAAT SCROLL
   ========================================= */
document.querySelectorAll('.card').forEach(card => {
    let angle = 0;
    let rafId = null;
    let active = false;
    let scrolling = false;
    let scrollTimeout;

    const spin = () => {
        if (!active || scrolling) return;

        angle += 0.6; // kecepatan muter
        card.style.setProperty('--angle', angle + 'deg');
        rafId = requestAnimationFrame(spin);
    };

    card.addEventListener('mouseenter', () => {
        active = true;
        card.classList.add('electric');
        spin();
    });

    card.addEventListener('mouseleave', () => {
        active = false;
        card.classList.remove('electric');
        cancelAnimationFrame(rafId);
    });

    // 🔴 DETEKSI SCROLL
    window.addEventListener('scroll', () => {
        scrolling = true;
        cancelAnimationFrame(rafId);

        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            scrolling = false;
            if (active) spin(); // lanjut lagi setelah scroll berhenti
        }, 120);
    }, { passive: true });
});

</script>
<style>
    .card::before {
    content: "";
    position: absolute;
    inset: -2px;
    border-radius: inherit;
    background: linear-gradient(
        90deg,
        transparent 40%,
        rgba(0,255,255,.8) 50%,
        transparent 60%
    );
    opacity: 0;
    transform: rotate(var(--angle, 0deg));
    transition: opacity .2s ease;
}

.card.electric::before {
    opacity: 1;
}

/* ===============================
   ELECTRIC CARD SMOOTH ROTATE
   =============================== */
.card {
    position: relative;
    transition: transform .25s ease, box-shadow .25s ease;
    will-change: transform;
    overflow: hidden;
}

/* garis elektrik */
.card::before {
    content: "";
    position: absolute;
    inset: -2px;
    border-radius: inherit;
    pointer-events: none;

    background: linear-gradient(
        90deg,
        transparent 40%,
        rgba(0,255,255,.8) 50%,
        transparent 60%
    );

    opacity: 0;
    transform: rotate(0deg);
    transition: opacity .25s ease, transform .4s linear;
}

/* aktifkan elektrik */
.card.electric::before {
    opacity: 1;
}

/* hover tetap ringan */
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,.25);
}

    /* ===============================
   CARD EFFECT SUPER RINGAN
   =============================== */
.card {
    position: relative;
    transition: transform .25s ease, box-shadow .25s ease;
    will-change: transform;
}

/* Hover naik dikit (natural) */
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(0,0,0,.25);
}

/* =====================================
   HERO BREAD – SHADOW LEBIH TEBAL
   TETAP PREMIUM & AMAN
===================================== */

.hero-wrap.hero-bread::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(0,0,0,0.55) 0%,
        rgba(0,0,0,0.42) 30%,
        rgba(0,0,0,0.28) 55%,
        rgba(0,0,0,0.12) 75%,
        rgba(0,0,0,0.00) 100%
    );
    z-index: 1;
    pointer-events: none;
}

/* teks tetap paling atas */
.hero-wrap.hero-bread .slider-text {
    position: relative;
    z-index: 2;
}

/* shadow teks ikut ditebalkan sedikit */
.hero-wrap.hero-bread h1,
.hero-wrap.hero-bread .breadcrumbs {
    text-shadow:
        0 2px 6px rgba(0,0,0,0.55),
        0 10px 26px rgba(0,0,0,0.40);
}
.hero-wrap.hero-bread::after {
    content: "";
    position: absolute;
    inset: 0;
    background:
        radial-gradient(
            circle at 25% 50%,
            rgba(0,0,0,0.55) 0%,
            rgba(0,0,0,0.38) 35%,
            rgba(0,0,0,0.18) 60%,
            rgba(0,0,0,0.00) 75%
        ),
        linear-gradient(
            90deg,
            rgba(0,0,0,0.35) 0%,
            rgba(0,0,0,0.18) 40%,
            rgba(0,0,0,0.00) 70%
        );
    z-index: 1;
    pointer-events: none;
}
.hero-wrap.hero-bread .slider-text {
    position: relative;
    z-index: 2;
    padding: 2.5rem 3rem;
}

.hero-wrap.hero-bread .slider-text::before {
    content: "";
    position: absolute;
    inset: -15px -25px;
    background: rgba(0,0,0,0.18);
    filter: blur(35px);
    z-index: -1;
    border-radius: 24px;
}
/* =====================================
   HERO VIDEO BACKGROUND (AMAN & PREMIUM)
===================================== */

.video-hero {
    position: relative;
    height: 100vh;
    overflow: hidden;
}

/* video fullscreen */
.video-hero .hero-video {
    position: absolute;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    transform: translate(-50%, -50%);
    object-fit: cover;
    z-index: 0;
}

/* overlay agar teks terbaca */
.video-hero .video-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        rgba(0,0,0,0.65) 0%,
        rgba(0,0,0,0.45) 40%,
        rgba(0,0,0,0.20) 70%,
        rgba(0,0,0,0.05) 100%
    );
    z-index: 1;
    pointer-events: none;
}

/* teks selalu di atas video */
.video-hero .container,
.video-hero .slider-text {
    position: relative;
    z-index: 2;
}

/* mobile */
@media (max-width: 768px) {
    .video-hero {
        height: 70vh;
    }
}
/* ===============================
   HERO VIDEO – UKURAN LEBIH RINGKAS
   AMAN & RESPONSIVE
================================ */

/* batasi tinggi hero */
.hero-wrap.hero-bread {
    min-height: 55vh;
    max-height: 65vh;
    position: relative;
    overflow: hidden;
}

/* video mengikuti hero */
.hero-wrap.hero-bread video.hero-video {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transform: translate(-50%, -50%);
    z-index: 0;
}

/* overlay tetap */
.hero-wrap.hero-bread::after {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.45);
    z-index: 1;
}

/* teks tetap di atas */
.hero-wrap.hero-bread .container {
    position: relative;
    z-index: 2;
}
/* ===============================================
   HOME PAGE - BLACK THEME COMPLETE & FINAL
   =============================================== */

/* --------------- BACKGROUND HITAM --------------- */
body {
    background-color: #0d0d0d !important;
    color: #ffffff !important;
}

.ftco-section {
    background-color: #0d0d0d !important;
}

section {
    background-color: #0d0d0d !important;
}

#home-section.hero {
    background-color: #0d0d0d !important;
}

/* FORCE ALL TEXT TO WHITE */
h1, h2, h3, h4, h5, h6,
p, span, a, div,
.heading, .subheading,
.text, .name, .position {
    color: #ffffff !important;
}

/* ===============================================
   HERO SECTION
   =============================================== */

.hero .overlay {
    background: rgba(0, 0, 0, 0.65) !important;
}

.hero .slider-text h1 {
    color: #ffffff !important;
    text-shadow: 0 3px 10px rgba(0,0,0,0.65);
}

.hero .slider-text h2,
.hero .slider-text h2.subheading {
    color: #e0e0e0 !important;
    text-shadow: 0 2px 8px rgba(0,0,0,0.5);
}

.hero .slider-text .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
}

.hero .slider-text .btn-primary:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%) !important;
    color: #ffffff !important;
}
/* ===============================================
   DROPDOWN - TRANSPARENT BUTTON + GLASS MENU
   =============================================== */

/* Dropdown button - TRANSPARENT & SEJAJAR */
.dropdown-toggle,
.btn-group .dropdown-toggle,
.nav-item .dropdown-toggle,
.nav-link.dropdown-toggle {
    color: #ffffff !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    transition: all 0.3s ease;
    padding: 0 !important;
    margin: 0 !important;
    line-height: inherit !important;
    vertical-align: baseline !important;
}

.dropdown-toggle:hover,
.btn-group .dropdown-toggle:hover,
.nav-item .dropdown-toggle:hover,
.nav-link.dropdown-toggle:hover {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: #ffffff !important;
    opacity: 0.8;
}

.dropdown-toggle:focus,
.dropdown-toggle:active,
.dropdown-toggle.show {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: #ffffff !important;
}

/* Fix untuk navbar link agar sejajar dengan jarak yang bagus */
.navbar-nav .nav-link,
.navbar-nav .dropdown-toggle {
    padding: 0.5rem 1.2rem !important;
    margin: 0 !important;
    display: inline-block !important;
    vertical-align: middle !important;
}

/* Nav item dengan jarak */
.navbar-nav .nav-item {
    margin: 0 0.3rem !important;
}

/* Untuk mobile - jarak vertikal */
@media (max-width: 991px) {
    .navbar-nav .nav-link,
    .navbar-nav .dropdown-toggle {
        padding: 0.8rem 1rem !important;
    }
    
    .navbar-nav .nav-item {
        margin: 0.2rem 0 !important;
    }
}

/* Dropdown tetap muncul saat hover */
.dropdown:hover .dropdown-menu,
.nav-item.dropdown:hover .dropdown-menu {
    display: block;
}

.dropdown-menu {
    display: none;
}

.dropdown-menu.show {
    display: block !important;
}

/* Dropdown menu - GLASS EFFECT */
.dropdown-menu {
    background: rgba(255, 255, 255, 0.05) !important;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 2px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 16px !important;
    box-shadow: 
        0 8px 32px rgba(0, 0, 0, 0.6),
        0 0 0 1px rgba(255, 255, 255, 0.1) inset;
    padding: 10px !important;
    margin-top: 2px !important;
    overflow: hidden;
    position: relative;
}

/* Glow effect untuk dropdown */
.dropdown-menu::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.05) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
}

.dropdown-menu.show::before {
    opacity: 1;
}

/* White corner borders untuk dropdown */
.dropdown-menu::after {
    content: '';
    position: absolute;
    top: 8px;
    left: 8px;
    right: 8px;
    bottom: 8px;
    border: 2px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    pointer-events: none;
}

/* Dropdown item */
.dropdown-item {
    color: #ffffff !important;
    background: transparent !important;
    border-radius: 10px !important;
    padding: 10px 15px !important;
    margin: 3px 0 !important;
    transition: all 0.3s ease;
    position: relative;
    z-index: 1;
}

.dropdown-item:hover,
.dropdown-item:focus {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.15) !important;
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
    transform: translateX(5px);
}

.dropdown-item:active {
    background: rgba(255, 255, 255, 0.2) !important;
}

/* Dropdown divider */
.dropdown-divider {
    border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
    margin: 8px 0 !important;
}

/* Dropdown header */
.dropdown-header {
    color: #ffffff !important;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.75rem;
    padding: 10px 15px 5px !important;
}

/* Dropdown dengan icon */
.dropdown-item i,
.dropdown-item .icon {
    margin-right: 10px;
    color: #ffffff !important;
    opacity: 0.8;
    transition: opacity 0.3s ease;
}

.dropdown-item:hover i,
.dropdown-item:hover .icon {
    opacity: 1;
}

/* Dropdown animation */
.dropdown-menu {
    animation: dropdownFadeIn 0.3s ease;
}

@keyframes dropdownFadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===============================================
   BUTTONS
   =============================================== */

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%) !important;
    color: #ffffff !important;
}

.btn-info {
    background: #17a2b8 !important;
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    color: #ffffff !important;
}

.btn-info:hover {
    background: #138496 !important;
    color: #ffffff !important;
}

/* ===============================================
   SERVICES CARDS
   =============================================== */

.ftco-services .block-6.services {
    background: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

.ftco-services h3.heading {
    color: #ffffff !important;
}

.ftco-services .media-body span {
    color: #e0e0e0 !important;
}

/* ===============================================
   TESTIMONY SECTION
   =============================================== */

.testimony-section {
    background-color: #0d0d0d !important;
}

.testimony-section .subheading {
    color: #b0b0b0 !important;
}

.testimony-section .heading-section h2 {
    color: #ffffff !important;
}

.testimony-wrap {
    background: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    border-radius: 20px !important;
}

.testimony-wrap .text p.line {
    color: #ffffff !important;
}

.testimony-wrap p.name {
    color: #ffffff !important;
}

.testimony-wrap span.position {
    color: #d0d0d0 !important;
}

</style>