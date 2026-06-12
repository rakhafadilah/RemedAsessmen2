<?php $this->load->view('templates/header', ['title' => 'Register']); ?>

<style>
    body {
        background-color: #f0f2f5 !important;
        background-image: url('<?= base_url('assets/img/traffic_cam.jpg') ?>') !important;
        background-size: cover !important;
        background-position: center !important;
        background-attachment: fixed !important;
        background-repeat: no-repeat !important;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    }
    .login-page {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }
    .login-box {
        background: #fff !important;
        padding: 45px !important;
        border-radius: 16px !important;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2) !important;
        width: 100%;
        max-width: 420px;
        text-align: center;
    }
    .login-box h2 {
        font-weight: 800 !important;
        color: #2d3436 !important;
        margin-bottom: 30px !important;
        font-size: 26px !important;
    }
    .login-box input {
        width: 100% !important;
        padding: 14px !important;
        margin-bottom: 18px !important;
        border: 2px solid #e0e0e0 !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        box-sizing: border-box !important;
    }
    .login-box button {
        width: 100% !important;
        padding: 14px !important;
        background: #4a90e2 !important;
        color: white !important;
        border: none !important;
        border-radius: 10px !important;
        font-size: 16px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        box-shadow: 0 4px 12px rgba(74, 144, 226, 0.3) !important;
        cursor: pointer;
    }
    .login-box p a {
        text-decoration: none !important;
        color: #333 !important;
        font-weight: normal !important;
    }
</style>

<div class="login-page">
    <div class="login-box">
        <h2>Registrasi Operator</h2>
        <?= validation_errors('<p class="error" style="color: red;">', '</p>'); ?>

        <form action="<?= base_url('register'); ?>" method="post">
            <input type="text" name="username" placeholder="Username" value="<?= set_value('username'); ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= set_value('email'); ?>" required>
            <input type="password" name="password" placeholder="Password (min 6 karakter)" required>
            <button type="submit" name="register">Daftar</button>
        </form>
        <p><a href="<?= base_url('login'); ?>">Sudah punya akun? Login</a></p>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
