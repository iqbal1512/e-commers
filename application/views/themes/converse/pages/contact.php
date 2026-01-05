<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!-- ================= HERO VIDEO ================= -->
<div class="hero-wrap hero-bread video-hero">

    <!-- VIDEO BACKGROUND -->
    <video class="hero-video" autoplay muted loop playsinline>
        <source src="<?php echo get_theme_uri('images/vidio2.mp4'); ?>" type="video/mp4">
    </video>

    <!-- OVERLAY GELAP -->
    <div class="video-overlay"></div>

    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs">
                    <span class="mr-2"><?php echo anchor(base_url(), 'images'); ?></span>
                    <span>hubungi kami </span>
                </p>
                <h1 class="mb-0 bread">hubungi kami </h1>
            </div>
        </div>
    </div>
</div>
<!-- =============== END HERO VIDEO =============== -->

<section class="ftco-section contact-section bg-light">
    <div class="container">
        <div class="row d-flex mb-5 contact-info">
            <div class="w-100"></div>
            <div class="col-md-3 d-flex">
                <div class="info bg-white p-4">
                    <p><span>Alamat</span> <?php echo get_settings('store_address'); ?></p>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="info bg-white p-4">
                    <p><span>No. HP</span> <?php echo get_settings('store_phone_number'); ?></p>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="info bg-white p-4">
                    <p><span>Email:</span> <?php echo get_settings('store_email'); ?></p>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="info bg-white p-4">
                    <p><span>Website</span> www.electro.com</p>
                </div>
            </div>
        </div>
        <div class="row block-9">
            <div class="col-md-6 order-md-last d-flex">
                <form action="<?php echo site_url('pages/send_message'); ?>" class="bg-white p-5 contact-form"
                    method="POST">
                    <?php if ($flash) : ?>
                    <div class="text-success text-center" style="margin-bottom: 25px;"><?php echo $flash; ?></div>
                    <?php endif; ?>

                    <div class="form-group">
                        <input type="text" name="name" class="form-control"
                            value="<?php echo set_value('name', (is_login() ? get_user_name() : '')); ?>"
                            placeholder="Nama" required>
                        <?php echo form_error('name'); ?>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" class="form-control"
                            value="<?php echo set_value('email', (is_login() ? $user->email : '')); ?>"
                            placeholder="Email" required>
                        <?php echo form_error('email'); ?>
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" class="form-control"
                            value="<?php echo set_value('subject'); ?>" placeholder="Subjek pesan" required>
                        <?php echo form_error('subject'); ?>
                    </div>
                    <div class="form-group">
                        <textarea name="message" id="" cols="30" rows="7" class="form-control" placeholder="Pesan"
                            required><?php echo set_value('message'); ?></textarea>
                        <?php echo form_error('message'); ?>
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Kirim Pesan" class="btn btn-primary py-3 px-5">
                    </div>
                </form>

            </div>

            <div class="col-md-6 d-flex">

                <div style="width: 100%">
                    <iframe width="100%" height="600"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126646.20902684463!2d112.64264280250396!3d-7.27561407200986!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbf8381ac47f%3A0x3027a76e352be40!2sSurabaya%2C%20Kota%20SBY%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1669687153290!5m2!1sid!2sid"
                        frameborder="0" scrolling="no" marginheight="0" marginwidth="0">
                        <a href="https://goo.gl/maps/wKX5EJtYqdx2o3A16">find my coordinates</a>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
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

/* =========================================
   CONTACT PAGE – GLASS CARD (FIXED)
========================================= */

/* override bg-white bootstrap */
.contact-section .bg-white {
    background: rgba(20, 20, 20, 0.35) !important;
    backdrop-filter: blur(18px) saturate(130%);
    -webkit-backdrop-filter: blur(18px) saturate(130%);
    border-radius: 22px;
    box-shadow:
        0 25px 60px rgba(0,0,0,0.45),
        inset 0 0 0 1px rgba(255,255,255,0.08);
}

/* glow lembut (BUKAN KOTAK KASAR) */
.contact-section .bg-white::before {
    content: "";
    position: absolute;
    inset: -25px;
    background: radial-gradient(
        circle at 20% 40%,
        rgba(0,0,0,0.55),
        rgba(0,0,0,0.18) 55%,
        transparent 75%
    );
    filter: blur(40px);
    z-index: -1;
    border-radius: 30px;
}

/* pastikan posisi aman */
.contact-section .info,
.contact-section .contact-form {
    position: relative;
    overflow: hidden;
}

/* text tetap kebaca */
.contact-section .info p,
.contact-section .contact-form label,
.contact-section .contact-form input,
.contact-section .contact-form textarea {
    color: #ffffff !important;
}

/* input glass */
.contact-section .contact-form .form-control {
    background: rgba(255,255,255,0.08) !important;
    border: 1px solid rgba(255,255,255,0.15) !important;
    color: #ffffff !important;
}

.contact-section .contact-form .form-control::placeholder {
    color: rgba(255,255,255,0.6);
}

/* tombol */
.contact-section .contact-form .btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2) !important;
    border: none;
    box-shadow: 0 10px 30px rgba(0,0,0,0.4);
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
</style>