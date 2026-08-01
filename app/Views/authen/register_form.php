<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Đăng ký - Manga7
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('css/authen/login-register.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="login-page">
    <div class="container-fluid" id="login-register-container">
        <div class="login-wrapper">
            <h2>Tạo tài khoản mới</h2>
            <p class="text-muted text-center mb-4">Tham gia cộng đồng đọc manga!</p>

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

            <!-- Dynamic alerts for AJAX -->
            <div id="register-error" class="alert alert-danger d-none">
                <div id="error-messages"></div>
            </div>

            <div id="register-success" class="alert alert-success d-none">
                <div id="success-message"></div>
            </div>

            <!-- Form đăng ký -->
            <form id="register-form" action="<?= base_url('auth/register') ?>" method="post" class="login-form register-form">
                <?= csrf_field() ?>

                <div class="input-group">
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        placeholder="Tên người dùng" 
                        value="<?= old('name') ?>" 
                        required
                        autocomplete="name"
                        class="<?= session()->getFlashdata('errors') && isset(session()->getFlashdata('errors')['name']) ? 'is-invalid' : '' ?>"
                    >
                    <i class="input-icon fas fa-user"></i>
                </div>

                <div class="input-group">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        placeholder="Email của bạn" 
                        value="<?= old('email') ?>" 
                        required
                        autocomplete="email"
                        class="<?= session()->getFlashdata('errors') && isset(session()->getFlashdata('errors')['email']) ? 'is-invalid' : '' ?>"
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
                            autocomplete="new-password"
                            class="<?= session()->getFlashdata('errors') && isset(session()->getFlashdata('errors')['password']) ? 'is-invalid' : '' ?>"
                        >
                        <i class="input-icon fas fa-lock"></i>
                        <span id="togglePassword" class="toggle-password" tabindex="0" role="button" aria-label="Hiện/ẩn mật khẩu">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    
                    <!-- Password strength indicator -->
                    <div class="password-strength d-none">
                        <div class="password-strength-bar">
                            <div class="password-strength-fill" id="strengthBar"></div>
                        </div>
                        <small id="strengthText">Độ mạnh mật khẩu</small>
                    </div>

                    <!-- Password requirements -->
                    <div class="password-requirements d-none" id="passwordRequirements">
                        <div class="requirement" id="req-length">
                            <i class="fas fa-times"></i>
                            <span>Ít nhất 6 ký tự</span>
                        </div>
                        <div class="requirement" id="req-uppercase">
                            <i class="fas fa-times"></i>
                            <span>Nên có ít nhất 1 chữ hoa</span>
                        </div>
                        <div class="requirement" id="req-lowercase">
                            <i class="fas fa-times"></i>
                            <span>Nên có ít nhất 1 chữ thường</span>
                        </div>
                        <div class="requirement" id="req-number">
                            <i class="fas fa-times"></i>
                            <span>Nên có ít nhất 1 số</span>
                        </div>
                    </div>
                </div>

                <div class="input-group">
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            id="password_confirm" 
                            name="password_confirm" 
                            placeholder="Nhập lại mật khẩu" 
                            required
                            autocomplete="new-password"
                            class="<?= session()->getFlashdata('errors') && isset(session()->getFlashdata('errors')['password_confirm']) ? 'is-invalid' : '' ?>"
                        >
                        <i class="input-icon fas fa-lock"></i>
                        <span id="togglePasswordConfirm" class="toggle-password" tabindex="0" role="button" aria-label="Hiện/ẩn mật khẩu">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <div id="passwordMatch" class="password-match d-none">
                        <small class="text-danger">
                            <i class="fas fa-times me-1"></i>Mật khẩu không khớp
                        </small>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="terms" id="terms" required>
                        <span class="checkmark"></span>
                        Tôi đồng ý với&nbsp;<a href="<?= base_url('auth/terms') ?>" target="_blank">Điều khoản sử dụng</a>
                    </label>
                </div>

                <button type="submit" class="login-btn" id="register-submit">
                    <span id="register-spinner" class="spinner d-none"></span>
                    <span id="register-text">Đăng ký tài khoản</span>
                </button>

                <p class="register-link">
                    Đã có tài khoản? 
                    <a href="<?= base_url('auth/login') ?>">Đăng nhập ngay</a>
                </p>
            </form>
        </div>
    </div>
</div>
<script src="<?= base_url('js/authen/register.js') ?>"></script>
<?= $this->endSection() ?>
