<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $title; ?> | <?php echo get_store_name(); ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">

    <!-- Logo sites -->
    <link rel="icon" href="<?php echo base_url('assets/uploads/sites/Logo.jpg'); ?>">

    <link rel="stylesheet" href="<?php echo get_theme_uri('css/open-iconic-bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/animate.css'); ?>">

    <link rel="stylesheet" href="<?php echo get_theme_uri('css/owl.carousel.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/owl.theme.default.min.css'); ?>">
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/magnific-popup.css'); ?>">
    <!-- bottstrap icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <!-- aos animation -->
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/aos.css'); ?>">
    <!-- ionicons -->
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/ionicons.min.css'); ?>">
    <link rel="stylesheet"
        href="<?php echo get_theme_uri('js/plugins/@fortawesome/fontawesome-free/css/all.min.css', 'argon'); ?>">

    <link rel="stylesheet" href="<?php echo get_theme_uri('css/bootstrap-datepicker.css'); ?>">
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/jquery.timepicker.css'); ?>">

    <link rel="stylesheet" href="<?php echo get_theme_uri('css/flaticon.css'); ?>">
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/icomoon.css'); ?>">
    <link rel="stylesheet" href="<?php echo get_theme_uri('css/style.css'); ?>">
    <!-- toastr notification -->
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/toastr/toastr.min.css'); ?>">
    <!-- jquery -->
    <script src="<?php echo get_theme_uri('js/jquery.min.js'); ?>"></script>
    <script src="<?php echo get_theme_uri('js/jquery-migrate-3.0.1.min.js'); ?>"></script>
</head>

<body class="goto-here">
    <div class="py-1 bg-primary">
        <div class="container">
            <div class="row no-gutters d-flex align-items-start align-items-center px-md-0">
                <div class="col-lg-12 d-block">
                    <div class="row d-flex">
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span
                                    class="icon-phone2"></span></div>
                            <span class="text"><?php echo get_settings('store_phone_number'); ?></span>
                        </div>
                        <div class="col-md pr-4 d-flex topper align-items-center">
                            <div class="icon mr-2 d-flex justify-content-center align-items-center"><span
                                    class="icon-paper-plane"></span></div>
                            <span class="text"><?php echo get_settings('store_email'); ?></span>
                        </div>
                        <div class="col-md-5 pr-4 d-flex topper align-items-center text-lg-right">
                            <span class="text"><?php echo get_settings('store_tagline'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
        <div class="container">
            <a class="navbar-brand" href="<?php echo base_url(); ?>"><?php echo get_store_name(); ?></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav"
                aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="oi oi-menu"></span> Menu
            </button>

            <div class="collapse navbar-collapse" id="ftco-nav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active"><a href="<?php echo base_url(); ?>" class="nav-link">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">Shop</a>
                        <div class="dropdown-menu" aria-labelledby="dropdown04">
                            <a class="dropdown-item" href="<?php echo site_url('shop/cart'); ?>">Keranjang Belanja</a>
                            <a class="dropdown-item"
                                href="<?php echo site_url('customer/payments/confirm'); ?>">Konfirmasi Pembayaran</a>
                        </div>
                    </li>
                    <li class="nav-item"><a href="<?php echo site_url('pages/about'); ?>" class="nav-link">Tentang
                            Kami</a></li>
                    <li class="nav-item"><a href="<?php echo site_url('pages/contact'); ?>" class="nav-link">Kontak</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="dropdown05" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">Akun</a>
                        <div class="dropdown-menu" aria-labelledby="dropdown05">
                            <?php if (is_login() && is_customer()) : ?>
                            <a class="dropdown-item" href="<?php echo site_url('customer'); ?>">Akun saya</a>
                            <a class="dropdown-item" href="<?php echo site_url('customer/orders'); ?>">Order</a>
                            <div class="divider"></div>
                            <a class="dropdown-item" href="<?php echo site_url('auth/logout'); ?>">Logout</a>
                            <?php elseif (is_login() && is_admin()) : ?>
                            <a class="dropdown-item" href="<?php echo site_url('admin'); ?>">Dasbor</a>
                            <div class="divider"></div>
                            <a class="dropdown-item" href="<?php echo site_url('auth/logout'); ?>">Logout</a>
                            <?php else : ?>
                            <a class="dropdown-item" href="<?php echo site_url('auth/login'); ?>">Masuk Log</a>
                            <a class="dropdown-item" href="<?php echo site_url('auth/register'); ?>">Daftar</a>
                            <?php endif; ?>

                        </div>
                    </li>
                    <li class="nav-item cta cta-colored"><a href="<?php echo site_url('shop/cart'); ?>"
                            class="nav-link"><span class="icon-shopping_cart"></span>[<span
                                class="cart-item-total">0</span>]</a></li>

                </ul>
            </div>
        </div>
    </nav>
    <!-- END nav -->
<style>
/* ======================================
   HEADER PREMIUM CLEAN (NO GREEN)
   TANPA UBAH FUNGSI
====================================== */

/* ---------- TOP BAR ---------- */
.py-1.bg-primary {
    background: #f4f5f7 !important; /* abu cerah */
}

.py-1 .text,
.py-1 span {
    color: #555 !important;
    font-size: 13px;
    font-family: 'Poppins', sans-serif;
}

.py-1 .icon span {
    color: #777 !important;
}

/* ---------- NAVBAR ---------- */
#ftco-navbar {
    background: #0f0f0f !important; /* hitam premium */
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

.navbar-brand {
    font-family: 'Lora', serif !important;
    font-size: 22px;
    font-weight: 700;
    color: #ffffff !important;
    letter-spacing: 0.5px;
}

/* ---------- MENU ITEM ---------- */
.navbar-nav .nav-link {
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 500;
    color: rgba(255,255,255,0.85) !important;
    padding: 12px 16px;
    transition: all 0.25s ease;
}

.navbar-nav .nav-link:hover {
    color: #ffffff !important;
}

/* hilangkan efek hijau */
.navbar-nav .nav-item.active > .nav-link {
    color: #ffffff !important;
}

/* ---------- CART ---------- */
.nav-item.cta-colored .nav-link {
    background: #1a1a1a !important;
    border-radius: 6px;
    padding: 8px 14px !important;
}

.nav-item.cta-colored .icon-shopping_cart {
    font-size: 16px;
    margin-right: 4px;
}

/* ---------- DROPDOWN ---------- */
.dropdown-menu {
    background: #ffffff;
    border-radius: 10px;
    border: none;
    box-shadow: 0 20px 40px rgba(0,0,0,0.18);
    padding: 8px;
}

.dropdown-item {
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    padding: 10px 14px;
    color: #333;
    border-radius: 6px;
    transition: 0.2s;
}

.dropdown-item:hover {
    background: #f1f3f5;
    color: #000;
}

/* divider */
.dropdown-menu .divider {
    height: 1px;
    background: #e5e5e5;
    margin: 6px 0;
}

/* ---------- ICONS ---------- */
.icon-phone2,
.icon-paper-plane {
    font-size: 14px;
}

/* akun icon dropdown */
.nav-link.dropdown-toggle::after {
    margin-left: 6px;
    opacity: 0.6;
}
/* =========================================
   ULTRA SUBTLE TEXT SHADOW (PREMIUM)
   - halus
   - natural
   - tidak lebay
   - tidak blur
========================================= */

/* menu utama (Tentang Kami, Kontak, Shop) */
#ftco-navbar .navbar-nav > .nav-item > .nav-link {
    text-shadow:
        0 1px 1px rgba(0,0,0,0.28);
}

/* hover tetap elegan, naik dikit */
#ftco-navbar .navbar-nav > .nav-item > .nav-link:hover {
    text-shadow:
        0 1px 2px rgba(0,0,0,0.38);
}

/* keranjang */
#ftco-navbar .nav-item.cta-colored > a,
#ftco-navbar .nav-item.cta-colored span {
    text-shadow:
        0 1px 1px rgba(0,0,0,0.35);
}

/* dropdown text */
#ftco-navbar .dropdown-menu .dropdown-item {
    text-shadow:
        0 1px 1px rgba(0,0,0,0.18);
}

/* hover dropdown */
#ftco-navbar .dropdown-menu .dropdown-item:hover {
    text-shadow:
        0 1px 2px rgba(0,0,0,0.30);
}
/* ===============================================
   DROPDOWN - WHITE TEXT & GLOW EFFECT
   =============================================== */

/* Dropdown button */
.dropdown-toggle,
.btn-group .dropdown-toggle,
.nav-item .dropdown-toggle {
    color: #ffffff !important;
    background: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    transition: all 0.3s ease;
}

.dropdown-toggle:hover,
.btn-group .dropdown-toggle:hover,
.nav-item .dropdown-toggle:hover {
    background: rgba(255, 255, 255, 0.1) !important;
    border-color: rgba(255, 255, 255, 0.3) !important;
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
}

/* Dropdown menu - CARD GLOW EFFECT */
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
    margin-top: 10px !important;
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

/* White corner borders untuk dropdown - 4 sudut */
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

/* Navbar dropdown khusus */
.navbar .dropdown-menu {
    min-width: 200px;
}

/* Mega menu dropdown */
.dropdown-menu.mega-menu {
    min-width: 500px;
    padding: 20px !important;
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

/* Responsive dropdown */
@media (max-width: 768px) {
    .dropdown-menu {
        border-radius: 12px !important;
        margin-top: 5px !important;
    }
    
    .dropdown-menu.mega-menu {
        min-width: 100%;
        max-width: 100%;
    }
}

</style>
