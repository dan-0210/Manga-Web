<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Quên mật khẩu
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-5" style="max-width: 500px;">
    <h2 class="text-center mb-4">Khôi phục mật khẩu</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('/auth/process-forgot') ?>" method="post">
        <div class="mb-3">
            <label for="email" class="form-label">Email của bạn:</label>
            <input type="email" name="email" id="email" class="form-control" required placeholder="Nhập email đã đăng ký">
        </div>

        <button type="submit" class="btn btn-primary w-100">Gửi liên kết đặt lại mật khẩu</button>
    </form>

    <div class="text-center mt-3">
        <a href="<?= site_url('/auth/login') ?>" class="text-decoration-none">Quay lại đăng nhập</a>

    </div>
</div>

<?= $this->endSection() ?>
