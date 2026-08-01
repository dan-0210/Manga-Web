<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Đăng nhập - Manga7
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('css/authen/login-register.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="login-page">
    <div class="container-fluid" id="login-register-container">
        <div class="login-wrapper">
            <h2>Chào mừng trở lại!</h2>
            <!-- Thông báo lỗi -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Thông báo thành công -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <!-- Validation errors -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <div><?= esc($error) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Người tuyết SVG -->
            <div class="icon">
                <img src="<?= base_url('images/manga7-logo.png') ?>" alt="Manga7 Logo" height="70">
            </div>
            <!-- Form đăng nhập -->
            <form id="login-form" action="<?= base_url('auth/login/authenticate') ?>" method="post" class="login-form">
                <?= csrf_field() ?>

                <div class="input-group">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Email của bạn" 
                        value="<?= old('email') ?>" 
                        required
                        autocomplete="email"
                    >
                    <i class="input-icon fas fa-envelope"></i>
                </div>

                <div class="input-group">
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Mật khẩu" 
                            required
                            autocomplete="current-password"
                        >
                        <i class="input-icon fas fa-lock"></i>
                        <span id="togglePassword" class="toggle-password" tabindex="0" role="button" aria-label="Hiện/ẩn mật khẩu">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        <span class="checkmark"></span>
                        Ghi nhớ đăng nhập
                    </label>
                    <a href="<?= base_url('auth/forgot-password') ?>" class="forgot-password">
                        Quên mật khẩu?
                    </a>
                </div>

                <button type="submit" class="login-btn">
                    Đăng nhập
                </button>

                <p class="register-link">
                    Chưa có tài khoản? 
                    <a href="<?= base_url('auth/register') ?>">Đăng ký ngay</a>
                </p>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/authen/login.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<?= $this->endSection() ?>