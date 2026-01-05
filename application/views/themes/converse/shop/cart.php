<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="hero-wrap hero-bread" style="background-image: url('<?php echo get_theme_uri('images/background.jpg'); ?>');">
    <div class="container">
      <div class="row no-gutters slider-text align-items-center justify-content-center">
        <div class="col-md-9 ftco-animate text-center">
            <p class="breadcrumbs"><span class="mr-2"><?php echo anchor(base_url(), 'Home'); ?></span> <span>Keranjang Belanja</span></p>
          <h1 class="mb-0 bread">Keranjang Belanja Saya</h1>
        </div>
      </div>
    </div>
  </div>

  <section class="ftco-section ftco-Keranjang Belanja">
          <div class="container">
          <?php if ( count($carts) > 0) : ?>
            <form action="<?php echo site_url('shop/checkout'); ?>" method="POST">
              <div class="row">
              <div class="col-md-12 ftco-animate">
                  <div class="cart-list">
                      <table class="table">
                          <thead class="thead-primary">
                            <tr class="text-center">
                              <th>&nbsp;</th>
                              <th>&nbsp;</th>
                              <th>Produk</th>
                              <th>Harga</th>
                              <th>Kuantitas</th>
                              <th>Sub Total</th>
                            </tr>
                          </thead>
                          <tbody>
                              <?php foreach ($carts as $item) : ?>
                            <tr class="text-center cart-<?php echo $item['rowid']; ?>">
                              <td class="product-remove"><a href="#" class="remove-item" data-rowid="<?php echo $item['rowid']; ?>"><span class="ion-ios-close"></span></a></td>
                              
                              <td class="image-prod"><div class="img img-fluid rounded" style="background-image:url(<?php echo get_product_image($item['id']); ?>);"></div></td>
                              
                              <td class="product-name">
                                  <h3><?php echo $item['name']; ?></h3>
                              </td>
                              
                              <td class="price" style='color:#fff'>Rp <?php echo format_rupiah($item['price']); ?></td>
                              
                              <td class="quantity">
                                  <div class="input-group mb-3">
                                   <input type="number"
                                    class="quantity form-control input-number"
                                    data-rowid="<?php echo $item['rowid']; ?>"
                                    value="<?php echo $item['qty']; ?>"
                                    min="1" max="100">
                                </div>
                            </td>
                              
                              <td class="total subtotal-<?php echo $item['rowid']; ?>" style="color:#fff">
                               Rp <?php echo format_rupiah($item['subtotal']); ?>
                              </td>
                            </tr><!-- END TR-->
                              <?php endforeach; ?>
                          </tbody>
                        </table>
                    </div>
              </div>
          </div>
          <div class="row justify-content-end">
              <div class="col-lg-4 mt-5 cart-wrap ftco-animate">
                  <div class="cart-total mb-3">
                      <h3>Kode Kupon</h3>
                      <p>Punya kode kupon? Gunakan kupon kamu untuk mendapatkan potongan harga menarik</p>
                        
                <div class="form-group">
                    <label for="code">Kode:</label>
                  <input id="code" name="coupon_code" type="text" class="form-control text-left px-3" placeholder="">
                </div>
              
                  </div>
                  
              </div>
              
              <div class="col-lg-4 mt-5 cart-wrap ftco-animate">
                  <div class="cart-total mb-3">
                      <h3>Rincian Keranjang</h3>
                      <p class="d-flex">
                          <span>Subtotal</span>
                          <span class="n-subtotal font-weight-bold" id="cart-subtotal">
    Rp <?php echo format_rupiah($total_cart); ?>
</span>
                      </p>
                      <p class="d-flex">
                          <span>Biaya pengiriman</span>
                          <?php if ( $total_cart >= get_settings('min_shop_to_free_shipping_cost')) : ?>
                          <span class="n-ongkir font-weight-bold" id="cart-ongkir">
                          <?php else : ?>
                            <span class="n-ongkir font-weight-bold">Rp <?php echo format_rupiah(get_settings('shipping_cost')); ?></span>
                          <?php endif; ?>
                      </p>
                      <hr>
                      <p class="d-flex total-price">
                          <span>Total</span>
                          <span class="n-total font-weight-bold" id="cart-total">Rp <?php echo format_rupiah($total_price); ?></span>
                      </p>
                  </div>
                  <p><button type="submit" class="btn btn-primary py-3 px-4">Checkout</button></p>
              </div>
          </div>
          </form>
          <?php else : ?>
           <div class="empty-cart-card">
    <h4>Tidak ada barang dalam keranjang.</h4>
    <p><?php echo anchor('#produk', 'Jelajahi produk kami'); ?> dan mulailah berbelanja!</p>
</div>


          <?php endif; ?>
          </div>
      </section>

<script>
  $('.remove-item').click(function(e) {
    e.preventDefault();

    var rowid = $(this).data('rowid');
    var tr = $('.cart-'+ rowid);

    $('.product-name', tr).html('<i class="fa fa-spin fa-spinner"></i> Menghapus...');

    $.ajax({
      method: 'POST',
      url: '<?php echo site_url('shop/cart_api?action=remove_item'); ?>',
      data: { rowid: rowid },
      success: function (res) {
        if (res.code == 204) {
          tr.addClass('alert alert-danger');

          setTimeout(function(e) {
            tr.hide('fade');

            $('.n-subtotal').text(res.total.subtotal);
            $('.n-ongkir').text(res.total.ongkir);
            $('.n-total').text(res.total.total);
          }, 2000);
        }
      }
    })
  })

  document.querySelectorAll('.quantity').forEach(input => {
    input.addEventListener('change', function () {
        const rowid = this.dataset.rowid;
        const qty   = this.value;

        fetch("<?= site_url('shop/update_qty'); ?>", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: `rowid=${rowid}&qty=${qty}`
        })
        .then(res => res.json())
        .then(data => {
            if (!data.status) return;

            // subtotal per item
            document.querySelector('.subtotal-' + rowid).innerHTML = data.subtotal_item;

            // rincian keranjang
            document.getElementById('cart-subtotal').innerHTML = data.subtotal_cart;
            document.getElementById('cart-ongkir').innerHTML   = data.ongkir;
            document.getElementById('cart-total').innerHTML    = data.total;
        });
    });
});
</script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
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
/* Card container untuk keranjang kosong */
.empty-cart-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    max-width: 400px; /* Ukuran minimal */
    margin: 50px auto; /* Tengah halaman */
    padding: 20px 25px;
    background: rgba(255, 255, 255, 0.1); /* Transparan glass */
    backdrop-filter: blur(10px); /* Efek glassmorphism */
    -webkit-backdrop-filter: blur(10px);
    border-radius: 15px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3); /* Garis bawah */
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease;
}

/* Hover effect untuk sedikit interaktivitas */
.empty-cart-card:hover {
    transform: translateY(-5px);
}

/* Judul */
.empty-cart-card h4 {
    font-size: 1.2rem;
    color: #fff;
    margin-bottom: 10px;
    font-weight: 600;
}

/* Link jelajahi produk */
.empty-cart-card a {
    text-decoration: none;
    color: #fff;
    border-bottom: 1px solid #fff; /* Garis bawah pada link */
    padding-bottom: 2px;
    transition: all 0.3s ease;
}

.empty-cart-card a:hover {
    color: #f0f0f0;
    border-bottom-color: #f0f0f0;
}

/* Optional: List item jika ada tambahan info */
.empty-cart-card ul {
    list-style: none;
    padding: 0;
    margin-top: 10px;
}

.empty-cart-card ul li {
    margin-bottom: 5px;
    color: #e0e0e0;
    font-size: 0.95rem;
}
/* Card container untuk keranjang kosong */
.empty-cart-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    max-width: 400px;
    margin: 50px auto;
    padding: 20px 25px;
    background: rgba(255, 255, 255, 0.1); /* Transparan glass */
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 15px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease;
}

/* Hover effect untuk sedikit interaktivitas */
.empty-cart-card:hover {
    transform: translateY(-5px);
}

/* Judul dengan cahaya halus */
.empty-cart-card h4 {
    font-size: 1.2rem;
    color: #fff;
    margin-bottom: 10px;
    font-weight: 600;
    text-shadow: 0 0 6px rgba(255, 255, 255, 0.5); /* efek cahaya */
}

/* Link jelajahi produk */
.empty-cart-card a {
    text-decoration: none;
    color: #fff;
    border-bottom: 1px solid #fff;
    padding-bottom: 2px;
    transition: all 0.3s ease;
    text-shadow: 0 0 4px rgba(255, 255, 255, 0.5);
}

.empty-cart-card a:hover {
    color: #f0f0f0;
    border-bottom-color: #f0f0f0;
}

/* List item dengan cahaya halus */
.empty-cart-card ul {
    list-style: none;
    padding: 0;
    margin-top: 10px;
}

.empty-cart-card ul li {
    margin-bottom: 5px;
    color: #e0e0e0;
    font-size: 0.95rem;
    text-shadow: 0 0 3px rgba(255, 255, 255, 0.4);
}
/* Card container untuk keranjang kosong */
.empty-cart-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    max-width: 400px;
    margin: 50px auto;
    padding: 20px 25px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 15px;
    border-bottom: 2px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

/* Hover effect ringan */
.empty-cart-card:hover {
    transform: translateY(-5px);
}

/* Efek garis bawah bergerak */
.empty-cart-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, rgba(255,255,255,0.5) 0%, rgba(255,255,255,0.2) 50%, rgba(255,255,255,0.5) 100%);
    background-size: 200% 100%;
    animation: slide-line 2s linear infinite;
}

@keyframes slide-line {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}

/* Judul dengan cahaya halus */
.empty-cart-card h4 {
    font-size: 1.2rem;
    color: #fff;
    margin-bottom: 10px;
    font-weight: 600;
    text-shadow: 0 0 6px rgba(255, 255, 255, 0.5);
}

/* Link jelajahi produk dengan cahaya */
.empty-cart-card a {
    text-decoration: none;
    color: #fff;
    padding-bottom: 2px;
    transition: all 0.3s ease;
    text-shadow: 0 0 4px rgba(255, 255, 255, 0.5);
}

.empty-cart-card a:hover {
    color: #f0f0f0;
}
/* Header checkout / subtotal card */
.cart-total {
    background: rgba(20, 20, 30, 0.7); /* Dark glassmorphism */
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 15px;
    padding: 20px;
    color: #fff; /* Ubah teks menjadi putih */
    box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    border-bottom: 2px solid rgba(255,255,255,0.2); /* Garis bawah tipis */
    transition: all 0.3s ease;
}

/* Judul di header checkout */
.cart-total h3 {
    color: #fff; /* Putih untuk judul*


</style>
