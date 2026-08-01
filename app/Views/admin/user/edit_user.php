<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
<?= isset($user) ? 'Sửa thông tin: ' . esc($user['name']) : 'Thêm người dùng mới' ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-<?= isset($user) ? 'pencil' : 'person-plus' ?> me-2"></i>
                        <?= isset($user) ? 'Sửa thông tin: ' . esc($user['name']) : 'Thêm người dùng mới' ?>
                    </h4>
                </div>

                <div class="card-body">
                    <!-- Thông báo lỗi -->
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Có lỗi xảy ra:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" 
                          action="<?= isset($user) ? base_url('admin/users/update/' . $user['id']) : base_url('admin/users/store') ?>" 
                          id="userForm">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        <i class="bi bi-person me-1"></i>
                                        Tên hiển thị <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="name" 
                                           name="name" 
                                           value="<?= old('name', isset($user) ? esc($user['name']) : '') ?>"
                                           placeholder="Nhập tên hiển thị..."
                                           >
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="bi bi-envelope me-1"></i>
                                        Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" 
                                           class="form-control" 
                                           id="email" 
                                           name="email" 
                                           value="<?= old('email', isset($user) ? esc($user['email']) : '') ?>"
                                           placeholder="Nhập địa chỉ email..."
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="bi bi-lock me-1"></i>
                                        <?= isset($user) ? 'Mật khẩu mới' : 'Mật khẩu' ?> 
                                        <?= isset($user) ? '' : '<span class="text-danger">*</span>' ?>
                                    </label>
                                    <input type="password" 
                                           class="form-control" 
                                           id="password" 
                                           name="password"
                                           placeholder="<?= isset($user) ? 'Để trống nếu không đổi mật khẩu' : 'Nhập mật khẩu...' ?>"
                                           <?= isset($user) ? '' : 'required' ?>>
                                    <div class="form-text">
                                        <?= isset($user) ? 'Để trống nếu không muốn thay đổi mật khẩu' : 'Mật khẩu phải có ít nhất 6 ký tự' ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">
                                        <i class="bi bi-toggle-on me-1"></i>
                                        Trạng thái
                                    </label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active" <?= (old('status', isset($user) ? ($user['status'] ?? 'active') : 'active') === 'active') ? 'selected' : '' ?>>
                                            <i class="bi bi-check-circle"></i> Hoạt động
                                        </option>
                                        <option value="inactive" <?= (old('status', isset($user) ? ($user['status'] ?? 'active') : 'active') === 'inactive') ? 'selected' : '' ?>>
                                            <i class="bi bi-pause-circle"></i> Tạm dừng
                                        </option>
                                        <option value="banned" <?= (old('status', isset($user) ? ($user['status'] ?? 'active') : 'active') === 'banned') ? 'selected' : '' ?>>
                                            <i class="bi bi-x-circle"></i> Bị cấm
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>


                        <!-- Thông tin metadata cho edit -->
                        <?php if (isset($user)): ?>
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label class="form-label text-muted">Ngày tạo:</label>
                                    <p class="text-muted mb-0">
                                        <?= isset($user['created_at']) ? date('d/m/Y H:i', strtotime($user['created_at'])) : 'N/A' ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted">Cập nhật lần cuối:</label>
                                    <p class="text-muted mb-0">
                                        <?= isset($user['updated_at']) ? date('d/m/Y H:i', strtotime($user['updated_at'])) : 'N/A' ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted">Đăng nhập cuối:</label>
                                    <p class="text-muted mb-0">
                                        <?= isset($user['last_login']) && $user['last_login'] ? date('d/m/Y H:i', strtotime($user['last_login'])) : 'Chưa đăng nhập' ?>
                                    </p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                <?= isset($user) ? 'Cập nhật người dùng' : 'Thêm người dùng' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Thông tin thống kê cho edit -->
            <?php if (isset($user)): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-bar-chart me-2"></i>
                            Thống kê hoạt động
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center">
                                    <div class="display-6 text-primary">
                                        <?php
                                        $commentModel = new \App\Models\CommentModel();
                                        $commentCount = $commentModel->where('user_id', $user['id'])->countAllResults();
                                        echo $commentCount;
                                        ?>
                                    </div>
                                    <p class="text-muted mb-0">Bình luận</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <div class="display-6 text-success">
                                        <?= ($user['status'] ?? 'active') === 'active' ? 'Hoạt động' : 'Không hoạt động' ?>
                                    </div>
                                    <p class="text-muted mb-0">Trạng thái</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <div class="display-6 text-warning">
                                        <?= $user['is_admin'] ? 'Admin' : 'User' ?>
                                    </div>
                                    <p class="text-muted mb-0">Vai trò</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Validate form
    document.getElementById('userForm').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const isEdit = <?= isset($user) ? 'true' : 'false' ?>;
        
        if (name.length < 2) {
            e.preventDefault();
            showAlert('danger', 'Tên hiển thị phải có ít nhất 2 ký tự');
            document.getElementById('name').focus();
            return;
        }
        
        if (!isValidEmail(email)) {
            e.preventDefault();
            showAlert('danger', 'Email không hợp lệ');
            document.getElementById('email').focus();
            return;
        }
        
        // Validate password - required for new user, optional for edit
        if (!isEdit && password.length < 6) {
            e.preventDefault();
            showAlert('danger', 'Mật khẩu phải có ít nhất 6 ký tự');
            document.getElementById('password').focus();
            return;
        }
        
        if (isEdit && password && password.length < 6) {
            e.preventDefault();
            showAlert('danger', 'Mật khẩu phải có ít nhất 6 ký tự');
            document.getElementById('password').focus();
            return;
        }
    });
    
    // Real-time validation
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value.trim();
        if (name.length > 0 && name.length < 2) {
            this.classList.add('is-invalid');
        } else {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });
    
    document.getElementById('email').addEventListener('input', function() {
        const email = this.value.trim();
        if (email.length > 0) {
            if (isValidEmail(email)) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            }
        } else {
            this.classList.remove('is-invalid', 'is-valid');
        }
    });
    
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const isEdit = <?= isset($user) ? 'true' : 'false' ?>;
        
        if (!isEdit) {
            // Required for new user
            if (password.length >= 6) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            }
        } else {
            // Optional for edit
            if (password.length === 0) {
                this.classList.remove('is-invalid', 'is-valid');
            } else if (password.length >= 6) {
                this.classList.remove('is-invalid');
                this.classList.add('is-valid');
            } else {
                this.classList.add('is-invalid');
                this.classList.remove('is-valid');
            }
        }
    });
    
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function showAlert(type, message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.querySelector('.card-body').insertBefore(alertDiv, document.querySelector('.card-body').firstChild);
        
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
});
</script>
<?= $this->endSection() ?>