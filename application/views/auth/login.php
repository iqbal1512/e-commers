<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="id-ID">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo get_store_name(); ?></title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap");

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
            text-decoration: none;
            list-style: none;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(90deg, #e2e2e2, #c9d6ff);
            padding: 20px 0;
        }

        .container {
            position: relative;
            width: 900px;
            min-height: 650px;
            background: #fff;
            margin: 20px;
            border-radius: 30px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            opacity: 0;
        }

        .container.loaded {
            opacity: 1;
            transition: opacity 0.4s ease;
        }

        .container h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .container p {
            font-size: 14px;
            margin: 12px 0;
            color: #666;
        }

        form {
            width: 100%;
        }

        .form-box {
            position: absolute;
            right: 0;
            width: 50%;
            height: 100%;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            text-align: center;
            padding: 50px 45px;
            z-index: 1;
            /* Update: Gunakan cubic-bezier agar akselerasi lebih smooth */
            transition: transform 0.8s cubic-bezier(0.645, 0.045, 0.355, 1), opacity 0.5s ease;
            overflow-y: auto;
        }

        .form-content {
            width: 100%;
            max-width: 380px;
        }

        .container.active .form-box.login {
            transform: translateX(100%);
            opacity: 0;
        }

        .form-box.register {
            visibility: hidden;
            right: 0;
            opacity: 0;
            transform: translateX(-20px); /* Efek sedikit geser saat muncul */
        }

        .container.active .form-box.register {
            visibility: visible;
            opacity: 1;
            transform: translateX(0);
            transition: transform 0.8s cubic-bezier(0.645, 0.045, 0.355, 1) 0.2s, opacity 0.5s ease 0.2s;
        }

        .input-box {
            position: relative;
            margin: 18px 0;
        }

        .input-box input {
            width: 100%;
            padding: 12px 45px 12px 18px;
            background: #f5f5f5;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            outline: none;
            font-size: 15px;
            color: #333;
            font-weight: 400;
            transition: all 0.3s ease;
        }

        .input-box input:focus {
            background: #fff;
            border-color: #7494ec;
        }

        .input-box input::placeholder {
            color: #999;
            font-weight: 400;
        }

        .input-box i {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #666;
        }

        .form-box.login .input-box {
            margin: 30px 0;
        }

        .form-box.login .input-box input {
            padding: 13px 50px 13px 20px;
            background: #eee;
            border: none;
        }

        .form-box.login .input-box i {
            right: 20px;
            font-size: 20px;
        }

        .forgot-link {
            margin: -15px 0 15px;
            text-align: left;
        }

        .forgot-link label {
            font-size: 14.5px;
            color: #333;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .row-space {
            display: flex;
            gap: 12px;
            margin: 18px 0;
        }

        .row-space .input-box {
            flex: 1;
            margin: 0;
        }

        .btn {
            width: 100%;
            height: 46px;
            background: #7494ec;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(116, 148, 236, 0.3);
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #fff;
            font-weight: 600;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #5a7ad9;
            box-shadow: 0 4px 15px rgba(116, 148, 236, 0.4);
        }

        .form-box.login .btn {
            height: 48px;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            margin-top: 12px;
        }

        .social-icons a {
            display: inline-flex;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 20px;
            color: #555;
            margin: 0 6px;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            border-color: #7494ec;
            color: #7494ec;
        }

        .toggle-box {
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .toggle-box::before {
            content: "";
            position: absolute;
            left: -250%;
            width: 300%;
            height: 100%;
            background: #7494ec;
            border-radius: 150px;
            z-index: 2;
            /* Update: Gerakan slider biru lebih halus */
            transition: all 1.1s cubic-bezier(0.645, 0.045, 0.355, 1);
        }

        .container.active .toggle-box::before {
            left: 50%;
        }

        .toggle-panel {
            position: absolute;
            width: 50%;
            height: 100%;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 2;
            transition: all 1.1s cubic-bezier(0.645, 0.045, 0.355, 1);
        }

        .toggle-panel h1 {
            color: #fff;
            font-size: 36px;
            margin-bottom: 15px;
        }

        .toggle-panel p {
            margin-bottom: 25px;
            font-size: 15px;
            color: rgba(255, 255, 255, 0.95);
        }

        .toggle-panel.toggle-left {
            left: 0;
        }

        .container.active .toggle-panel.toggle-left {
            transform: translateX(-100%);
            opacity: 0;
        }

        .toggle-panel.toggle-right {
            right: -50%;
        }

        .container.active .toggle-panel.toggle-right {
            right: 0;
        }

        .toggle-panel .btn {
            width: 180px;
            height: 48px;
            background: transparent;
            border: 2px solid #fff;
            box-shadow: none;
            margin-top: 0;
        }

        .toggle-panel .btn:hover {
            background: #fff;
            color: #7494ec;
        }

        .flash-message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            font-size: 14px;
            transition: opacity 0.5s ease;
        }

        .flash-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .flash-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .error {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
            text-align: left;
            padding-left: 5px;
        }

        @media screen and (max-width: 768px) {
            .container {
                min-height: calc(100vh - 40px);
                width: 95%;
            }

            .form-box {
                bottom: 0;
                width: 100%;
                height: 70%;
                right: 0;
            }

            .container.active .form-box {
                right: 0;
                bottom: 30%;
            }

            .toggle-box::before {
                left: 0;
                top: -270%;
                width: 100%;
                height: 300%;
                border-radius: 20vw;
            }

            .container.active .toggle-box::before {
                left: 0;
                top: 70%;
            }

            .container.active .toggle-panel.toggle-left {
                left: 0;
                top: -30%;
            }

            .toggle-panel {
                width: 100%;
                height: 30%;
            }

            .toggle-panel.toggle-left {
                top: 0;
            }

            .toggle-panel.toggle-right {
                right: 0;
                bottom: -30%;
            }

            .container.active .toggle-panel.toggle-right {
                bottom: 0;
            }

            .row-space {
                flex-direction: column;
                gap: 0;
            }

            .row-space .input-box {
                margin: 18px 0;
            }
        }
    </style>
</head>
<body>
    
    <div class="container <?php echo (validation_errors()) ? 'active' : ''; ?>">
        <div class="form-box login">
            <div class="form-content">
            <?php echo form_open('auth/login/do_login'); ?>
                <h1>Login</h1>
                
                <?php if ($this->session->flashdata('success_message')): ?>
                <div class="flash-message success">
                    <?php echo $this->session->flashdata('success_message'); ?>
                </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error_message')): ?>
                <div class="flash-message error">
                    <?php echo $this->session->flashdata('error_message'); ?>
                </div>
                <?php endif; ?>

                <?php if (isset($flash_message) && $flash_message): ?>
                <div class="flash-message error">
                    <?php echo $flash_message; ?>
                </div>
                <?php endif; ?>

                <?php if (isset($redirection) && $redirection): ?>
                <div class="flash-message error">
                    Silahkan login untuk melanjutkan...
                </div>
                <?php endif; ?>

                <div class="input-box">
                    <input type="text" name="username" value="<?php echo set_value('username', isset($old_username) ? $old_username : ''); ?>" placeholder="Username" minlength="4" maxlength="16" required />
                    <i class="bx bxs-user"></i>
                </div>

                <div class="input-box">
                    <input type="password" name="password" placeholder="Password" required />
                    <i class="bx bxs-lock-alt"></i>
                </div>

                <div class="forgot-link">
                    <label>
                        <input type="checkbox" name="remember_me" value="1"> Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn">Login</button>
                <p>atau login dengan social platform</p>
                <div class="social-icons">
                    <a href="#"><i class="bx bxl-google"></i></a>
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-github"></i></a>
                    <a href="#"><i class="bx bxl-linkedin"></i></a>
                </div>
            <?php echo form_close(); ?>
            </div>
        </div>

        <div class="form-box register">
            <div class="form-content">
            <?php echo form_open('auth/register/verify'); ?>
                <h1>Registrasi</h1>
                
                <div class="row-space">
                    <div class="input-box">
                        <input type="text" name="username" value="<?php echo set_value('username'); ?>" placeholder="Username" minlength="4" maxlength="16" required />
                        <i class="bx bxs-user"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" name="password" placeholder="Password" required />
                        <i class="bx bxs-lock-alt"></i>
                    </div>
                </div>
                <?php if (form_error('username') || form_error('password')): ?>
                <div class="row-space">
                    <?php echo form_error('username', '<div class="error">', '</div>'); ?>
                    <?php echo form_error('password', '<div class="error">', '</div>'); ?>
                </div>
                <?php endif; ?>

                <div class="input-box">
                    <input type="text" name="name" value="<?php echo set_value('name'); ?>" placeholder="Nama Lengkap" required />
                    <i class="bx bxs-user-detail"></i>
                </div>
                <?php echo form_error('name', '<div class="error">', '</div>'); ?>

                <div class="row-space">
                    <div class="input-box">
                        <input type="text" name="phone_number" value="<?php echo set_value('phone_number'); ?>" placeholder="No. HP" minlength="9" maxlength="15" required />
                        <i class="bx bxs-phone"></i>
                    </div>
                    <div class="input-box">
                        <input type="email" name="email" value="<?php echo set_value('email'); ?>" placeholder="Email" required />
                        <i class="bx bxs-envelope"></i>
                    </div>
                </div>
                <?php if (form_error('phone_number') || form_error('email')): ?>
                <div class="row-space">
                    <?php echo form_error('phone_number', '<div class="error">', '</div>'); ?>
                    <?php echo form_error('email', '<div class="error">', '</div>'); ?>
                </div>
                <?php endif; ?>

                <div class="input-box">
                    <input type="text" name="address" value="<?php echo set_value('address'); ?>" placeholder="Alamat" required />
                    <i class="bx bxs-map"></i>
                </div>
                <?php echo form_error('address', '<div class="error">', '</div>'); ?>

                <button type="submit" class="btn">Daftar</button>
                <p>atau daftar dengan social platform</p>
                <div class="social-icons">
                    <a href="#"><i class="bx bxl-google"></i></a>
                    <a href="#"><i class="bx bxl-facebook"></i></a>
                    <a href="#"><i class="bx bxl-github"></i></a>
                    <a href="#"><i class="bx bxl-linkedin"></i></a>
                </div>
            <?php echo form_close(); ?>
            </div>
        </div>

        <div class="toggle-box">
            <div class="toggle-panel toggle-left">
                <h1>Halo, Selamat Datang!</h1>
                <p>Belum punya akun?</p>
                <button class="btn register-btn">Daftar</button>
            </div>

            <div class="toggle-panel toggle-right">
                <h1>Selamat Datang Kembali!</h1>
                <p>Sudah punya akun?</p>
                <button class="btn login-btn">Login</button>
            </div>
        </div>
    </div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('.container');
    const registerBtn = document.querySelector('.register-btn');
    const loginBtn = document.querySelector('.login-btn');

    // Paksa state login jika dari parameter register (jika diperlukan)
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('from') === 'register') {
        container.classList.remove('active');
    }

    // Tampilkan container secara halus setelah DOM siap
    setTimeout(() => {
        container.classList.add('loaded');
    }, 100);

    // Navigasi ke Daftar
    if (registerBtn) {
        registerBtn.addEventListener('click', function (e) {
            e.preventDefault();
            container.classList.add('active'); // Aktifkan animasi CSS

            // Redirect setelah animasi menutup (sekitar 700ms - 800ms)
            // Ini membuat transisi terasa seperti satu kesatuan
            setTimeout(() => {
                window.location.href = '<?php echo site_url("auth/register"); ?>';
            }, 850); 
        });
    }

    // Navigasi kembali ke Login
    if (loginBtn) {
        loginBtn.addEventListener('click', function (e) {
            e.preventDefault();
            container.classList.remove('active');
        });
    }

    // Auto-hide flash message
    const flashMessages = document.querySelectorAll('.flash-message');
    if (flashMessages.length > 0) {
        setTimeout(() => {
            flashMessages.forEach(msg => {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            });
        }, 5000);
    }
});
</script>

</body>
</html>