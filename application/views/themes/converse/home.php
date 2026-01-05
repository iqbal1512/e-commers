<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Hero Slider Section -->
<section id="home-section" class="hero">
    <div class="home-slider owl-carousel">
        <div class="slider-item" style="background-image: url(<?php echo get_theme_uri('images/background.jpg'); ?>);">
            <div class="overlay"></div>
            <div class="container">
                <div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">
                    <div class="col-md-12 ftco-animate text-center">
                        <h1 class="mb-2">Performa Maksimal untuk PC Gaming Anda</h1>
                        <h2 class="subheading mb-4">Bahan Yang Terbuat Dari Material Berkualitas Tinggi</h2>
                        <p><a href="#products" class="btn btn-primary">Belanja Sekarang!</a></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="slider-item" style="background-image: url(<?php echo get_theme_uri('images/komputer1.jpg'); ?>);">
            <div class="overlay"></div>
            <div class="container">
                <div class="row slider-text justify-content-center align-items-center" data-scrollax-parent="true">
                    <div class="col-sm-12 ftco-animate text-center">
                        <h1 class="mb-2">100% Gratis Ongkir Pembelian Pertama</h1>
                        <h2 class="subheading mb-4">Bahan Yang Terbuat Dari Material Berkualitas Tinggi</h2>
                        <p><a href="#products" class="btn btn-primary">Belanja Sekarang!</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="ftco-section" id="products">
    <div class="container">
        <div class="row no-gutters ftco-services">
            <div class="col-md-3 text-center d-flex align-self-stretch ftco-animate">
                <div class="media block-6 services mb-md-0 mb-4">
                    <div class="icon bg-color-1 active d-flex justify-content-center align-items-center mb-2">
                        <span class="flaticon-shipped"></span>
                    </div>
                    <div class="media-body">
                        <h3 class="heading">Gratis Ongkir</h3>
                        <span>Belanja minimal Rp <?php echo format_rupiah(get_settings('min_shop_to_free_shipping_cost')); ?></span>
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
                        <span>Kualitas dari Bahan Terbaik</span>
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

<!-- Products Section -->
<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center mb-3 pb-3">
            <div class="col-md-12 heading-section text-center ftco-animate">
                <span class="subheading">Produk Terbaru</span>
                <h2 class="mb-4"><?php echo get_store_name(); ?></h2>
                <p><?php echo get_settings('store_tagline'); ?></p>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="row">
            <?php if (count($products) > 0) : ?>
            <?php foreach ($products as $product) : ?>
            <div class="col-md-6 col-lg-3 ftco-animate">
                <div class="product">
                    <a href="<?php echo site_url('shop/product/' . $product->id . '/' . $product->sku . '/'); ?>" class="img-prod">
                        <img class="img-fluid" src="<?php echo base_url('assets/uploads/products/' . $product->picture_name); ?>" alt="<?php echo $product->name; ?>">
                        <?php if ($product->current_discount > 0) : ?>
                        <span class="status"><?php echo count_percent_discount($product->current_discount, $product->price, 0); ?>%</span>
                        <?php endif; ?>
                        <div class="overlay"></div>
                    </a>
                    <div class="text py-3 pb-4 px-3 text-center">
                        <h3><a href="<?php echo site_url('shop/product/' . $product->id . '/' . $product->sku . '/'); ?>"><?php echo $product->name; ?></a></h3>
                        <div class="d-flex">
                            <div class="pricing">
                                <p class="price">
                                    <?php if ($product->current_discount > 0) : ?>
                                    <span class="mr-2 price-dc">Rp <?php echo format_rupiah($product->price); ?></span>
                                    <span class="price-sale">Rp <?php echo format_rupiah($product->price - $product->current_discount); ?></span>
                                    <?php else : ?>
                                    <span class="price-sale">Rp <?php echo format_rupiah($product->price); ?></span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="bottom-area d-flex px-3">
                            <div class="m-auto d-flex">
                                <a href="<?php echo site_url('shop/product/' . $product->id . '/' . $product->sku . '/'); ?>" class="buy-now d-flex justify-content-center align-items-center text-center">
                                    <span><i class="ion-ios-menu"></i></span>
                                </a>
                                <a href="#" class="add-to-chart add-cart d-flex justify-content-center align-items-center mx-1" data-sku="<?php echo $product->sku; ?>" data-name="<?php echo $product->name; ?>" data-price="<?php echo ($product->current_discount > 0) ? ($product->price - $product->current_discount) : $product->price; ?>" data-id="<?php echo $product->id; ?>">
                                    <span><i class="ion-ios-cart"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Deal of the Day Section -->
<section class="ftco-section img" style="background-image: url(<?php echo get_theme_uri('images/Xiaomi1.jpg'); ?>);">
    <div class="container">
        <div class="row justify-content-end">
            <div class="col-md-6 heading-section ftco-animate deal-of-the-day ftco-animate">
                <span class="subheading">Produk dengan Harga Terbaik</span>
                <h2 class="mb-4">Deal of the day</h2>
                <p><?php echo $best_deal->description; ?></p>
                <h3><a href="#"><?php echo $best_deal->name; ?></a></h3>
                <span class="price">Rp <?php echo format_rupiah($best_deal->price); ?> <a href="#">sekarang hanya Rp <?php echo format_rupiah($best_deal->price - $best_deal->current_discount); ?></a></span>
                <div id="timer" class="d-flex mt-5">
                    <div class="time pl-3">
                        <a href="#" class="btn btn-primary add-cart" data-sku="<?php echo $best_deal->sku; ?>" data-name="<?php echo $best_deal->name; ?>" data-price="<?php echo ($best_deal->current_discount > 0) ? ($best_deal->price - $best_deal->current_discount) : $best_deal->price; ?>" data-id="<?php echo $best_deal->id; ?>">
                            <i class="ion-ios-cart"></i>
                        </a>
                    </div>
                    <div class="time pl-3">
                        <a class="btn btn-info" href="<?php echo site_url('shop/product/' . $best_deal->id . '/' . $best_deal->sku . '/'); ?>">
                            <span><i class="ion-ios-menu text-white"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimony Section -->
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
                            <div class="user-img mb-5" style="background-image: url(<?php echo base_url('assets/uploads/users/' . $review->profile_picture); ?>)">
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
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ========== HERO SLIDER ========== */
#home-section .slider-text { display: flex; justify-content: flex-start !important; align-items: center !important; }
#home-section .slider-text .col-md-12, #home-section .slider-text .col-sm-12 { max-width: 480px; padding-left: 80px; }
#home-section .slider-text .ftco-animate { display: grid; grid-template-columns: 1fr; row-gap: 14px; align-items: start; justify-items: start; text-align: left !important; }
#home-section h1 { margin: 0; font-family: 'Poppins', sans-serif; font-weight: 500; font-size: 36px; line-height: 1.3; color: #fff; text-shadow: 0 2px 4px rgba(0,0,0,.95), 0 6px 10px rgba(0,0,0,.85), 0 14px 24px rgba(0,0,0,.65), 0 28px 46px rgba(0,0,0,.5); }
#home-section .subheading { margin: 0; font-family: 'Poppins', sans-serif; font-size: 15px; font-weight: 400; color: rgba(255,255,255,.92); text-shadow: 0 2px 4px rgba(0,0,0,.9), 0 6px 10px rgba(0,0,0,.8), 0 14px 22px rgba(0,0,0,.6); }
#home-section .btn-primary { margin-top: 6px; padding: 10px 26px; font-size: 14px; border-radius: 28px; box-shadow: 0 10px 28px rgba(0,0,0,.45), 0 0 26px rgba(0,0,0,.25); }
#home-section .slider-item .overlay { background: linear-gradient(90deg, rgba(0,0,0,.92) 0%, rgba(0,0,0,.7) 28%, rgba(0,0,0,.4) 55%, rgba(0,0,0,.15) 72%, rgba(0,0,0,0) 100%); }

@media (max-width: 768px) {
    #home-section .slider-text { justify-content: center !important; }
    #home-section .slider-text .col-md-12, #home-section .slider-text .col-sm-12 { max-width: 100%; padding: 0 20px; }
    #home-section .slider-text .ftco-animate { justify-items: center; text-align: center !important; }
    #home-section h1 { font-size: 28px; }
}

/* ========== DROPDOWN NAVBAR ========== */
.dropdown-toggle, .btn-group .dropdown-toggle, .nav-item .dropdown-toggle, .nav-link.dropdown-toggle { color: #fff !important; background: transparent !important; border: none !important; box-shadow: none !important; transition: all .3s ease; padding: 0 !important; margin: 0 !important; }
.dropdown-toggle:hover, .dropdown-toggle:focus, .dropdown-toggle:active, .dropdown-toggle.show { background: transparent !important; border: none !important; box-shadow: none !important; color: #fff !important; opacity: .8; }
.navbar-nav .nav-link, .navbar-nav .dropdown-toggle { padding: .5rem 1.2rem !important; margin: 0 !important; display: inline-block !important; }
.navbar-nav .nav-item { margin: 0 .3rem !important; }
@media (max-width: 991px) {
    .navbar-nav .nav-link, .navbar-nav .dropdown-toggle { padding: .8rem 1rem !important; }
    .navbar-nav .nav-item { margin: .2rem 0 !important; }
}
.dropdown:hover .dropdown-menu, .nav-item.dropdown:hover .dropdown-menu { display: block; }
.dropdown-menu { display: none; }
.dropdown-menu.show { display: block !important; }
.dropdown-menu { background: rgba(255,255,255,.05) !important; backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 2px solid rgba(255,255,255,.1) !important; border-radius: 16px !important; box-shadow: 0 8px 32px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.1) inset; padding: 10px !important; margin-top: 2px !important; overflow: hidden; position: relative; animation: dropdownFadeIn .3s ease; }
@keyframes dropdownFadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
.dropdown-item { color: #fff !important; background: transparent !important; border-radius: 10px !important; padding: 10px 15px !important; margin: 3px 0 !important; transition: all .3s ease; }
.dropdown-item:hover, .dropdown-item:focus { color: #fff !important; background: rgba(255,255,255,.15) !important; box-shadow: 0 4px 15px rgba(255,255,255,.2); transform: translateX(5px); }

/* ========== BUTTONS ========== */
.btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important; border: 1px solid rgba(255,255,255,.3) !important; color: #fff !important; }
.btn-primary:hover { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%) !important; color: #fff !important; }
.btn-info { background: #17a2b8 !important; border: 1px solid rgba(255,255,255,.3) !important; color: #fff !important; }
.btn-info:hover { background: #138496 !important; }

/* ========== BACKGROUND & TYPOGRAPHY ========== */
body { background-color: #0d0d0d !important; color: #fff !important; }
.ftco-section, section, #home-section.hero { background-color: #0d0d0d !important; }
h1, h2, h3, h4, h5, h6, p, span, a, div, .heading, .subheading, .text, .name, .position { color: #fff !important; }
.hero .overlay { background: rgba(0,0,0,.65) !important; }

/* ========== GLASS MORPHISM PRODUCT CARD (LEBIH KECIL & RAPI) ========== */
.product { position: relative !important; width: 100% !important; max-width: 240px !important; min-height: 380px !important; display: flex !important; flex-direction: column !important; background: rgba(255,255,255,.03) !important; backdrop-filter: blur(20px) !important; -webkit-backdrop-filter: blur(20px) !important; border: 1px solid rgba(255,255,255,.08) !important; border-radius: 16px !important; box-shadow: 0 8px 32px rgba(0,0,0,.4), inset 0 0 0 1px rgba(255,255,255,.05) !important; overflow: hidden !important; transition: all .4s cubic-bezier(.4,0,.2,1) !important; z-index: 1 !important; }
.product::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,.05) 0%, transparent 50%, rgba(255,255,255,.02) 100%); pointer-events: none; z-index: 1; }
.product:hover { transform: translateY(-6px) !important; border-color: rgba(255,255,255,.15) !important; box-shadow: 0 16px 48px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.1) inset, 0 0 60px rgba(99,72,221,.2) !important; }
.product:hover::before { background: linear-gradient(135deg, rgba(255,255,255,.08) 0%, transparent 50%, rgba(99,72,221,.05) 100%); }
.product .img-prod { position: relative !important; width: 100% !important; height: 180px !important; overflow: hidden !important; border-radius: 16px 16px 0 0 !important; background: rgba(0,0,0,.3) !important; z-index: 2 !important; }
.product .img-prod img { width: 100% !important; height: 100% !important; object-fit: cover !important; transition: transform .6s cubic-bezier(.4,0,.2,1) !important; filter: brightness(.95) !important; }
.product:hover .img-prod img { transform: scale(1.08) !important; filter: brightness(1.05) !important; }
.product .img-prod .overlay { position: absolute; inset: 0; background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,.2) 60%, rgba(0,0,0,.6) 100%); opacity: .7; transition: opacity .3s ease; }
.product:hover .img-prod .overlay { opacity: .9; }

/* ========== STOCK BADGE ========== */
.stock-badge-premium {
    position: absolute;
    bottom: 14px;
    left: 14px;
    background: rgba(255, 152, 0, 0.95);
    backdrop-filter: blur(10px);
    color: #fff;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 0.7rem;
    font-weight: 700;
    box-shadow: 0 3px 10px rgba(255, 152, 0, 0.4);
    z-index: 10;
}

/* ========== PRODUCT INFO ========== */
.product-info-premium {
    padding: 20px;
    background: rgba(255, 255, 255, 0.02);
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-category-premium {
    color: rgba(255, 255, 255, 0.5);
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
    font-weight: 600;
}

.product-name-premium {
    color: #fff;
    font-size: 1.05rem;
    font-weight: 600;
    margin-bottom: 14px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
    min-height: 44px;
}


.product .text { padding: 14px !important; flex: 1 !important; display: flex !important; flex-direction: column !important; gap: 8px !important; background: rgba(255,255,255,.02) !important; z-index: 2 !important; }
.product .text h3 { margin: 0 !important; padding: 0 !important; }
.product .text h3 a { color: #fff !important; font-size: .9rem !important; font-weight: 600 !important; line-height: 1.3 !important; height: 38px !important; display: -webkit-box !important; -webkit-line-clamp: 2 !important; -webkit-box-orient: vertical !important; overflow: hidden !important; text-overflow: ellipsis !important; transition: all .3s ease !important; text-shadow: 0 2px 8px rgba(0,0,0,.3) !important; }
.product:hover .text h3 a { color: #f0f0ff !important; text-shadow: 0 2px 12px rgba(138,110,255,.4) !important; }
.product .pricing { margin: 6px 0 !important; }
.product .price { display: flex !important; align-items: center !important; gap: 8px !important; flex-wrap: wrap !important; }
.product .price-sale { color: #fff !important; font-weight: 800 !important; font-size: 1.1rem !important; line-height: 1 !important; text-shadow: 0 2px 8px rgba(99,72,221,.4), 0 0 20px rgba(76,58,168,.2) !important; }
.product .price-dc { color: rgba(255,255,255,.5) !important; font-size: .8rem !important; text-decoration: line-through !important; line-height: 1 !important; }
.product .bottom-area { padding: 12px !important; margin-top: auto !important; border-top: 1px solid rgba(255,255,255,.08) !important; background: rgba(255,255,255,.03) !important; backdrop-filter: blur(10px) !important; }
.product .bottom-area .m-auto { display: flex !important; gap: 8px !important; }
.product .buy-now, .product .add-to-chart, .product .add-cart { width: 38px !important; height: 38px !important; background: rgba(255,255,255,.08) !important; backdrop-filter: blur(10px) !important; -webkit-backdrop-filter: blur(10px) !important; border: 1.5px solid rgba(255,255,255,.15) !important; border-radius: 10px !important; display: flex !important; align-items: center !important; justify-content: center !important; color: #fff !important; font-size: 1rem !important; box-shadow: 0 4px 12px rgba(0,0,0,.3), inset 0 0 10px rgba(255,255,255,.05) !important; transition: all .3s cubic-bezier(.4,0,.2,1) !important; cursor: pointer !important; }
.product .buy-now:hover, .product .add-to-chart:hover, .product .add-cart:hover { background: rgba(122,95,255,.2) !important; border-color: rgba(138,110,255,.5) !important; transform: translateY(-3px) scale(1.05) !important; box-shadow: 0 8px 20px rgba(99,72,221,.4), 0 0 25px rgba(122,95,255,.3), inset 0 0 15px rgba(255,255,255,.1) !important; }
.product .buy-now i, .product .add-to-chart i, .product .add-cart i { font-size: 1.1rem !important; filter: drop-shadow(0 2px 4px rgba(0,0,0,.3)) !important; }

/* ========== RESPONSIVE ========== */
@media (max-width: 1199px) { .product { max-width: 230px !important; min-height: 370px !important; } .product .img-prod { height: 170px !important; } }
@media (max-width: 991px) { .ftco-section .row .col-md-6.col-lg-3.ftco-animate { flex: 0 0 50% !important; max-width: 50% !important; } .product { max-width: 100% !important; min-height: 360px !important; } .product .img-prod { height: 160px !important; } .product .text { padding: 12px !important; } }
@media (max-width: 767px) { .ftco-section .row .col-md-6.col-lg-3.ftco-animate { flex: 0 0 100% !important; max-width: 100% !important; padding: 8px 15px !important; } .product { min-height: 350px !important; max-width: 280px !important; margin: 0 auto !important; } .product .img-prod { height: 160px !important; } .product:hover { transform: translateY(-5px) !important; } }
@media (max-width: 576px) { .product { max-width: 100% !important; min-height: 340px !important; } .product .img-prod { height: 150px !important; } .product .text { padding: 12px !important; } .product .text h3 a { font-size: .85rem !important; height: 36px !important; } .product .price-sale { font-size: 1rem !important; } .product .buy-now, .product .add-to-chart, .product .add-cart { width: 36px !important; height: 36px !important; } .product .status { padding: 5px 10px !important; font-size: .7rem !important; } }
</style>