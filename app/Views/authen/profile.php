<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Thông tin cá nhân - Manga7
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('css/authen/profile.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Alert Messages -->
            <?php if (session()->has('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= session('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->has('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?= session('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->has('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Có lỗi xảy ra:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Profile Header Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center">
                            <!-- Avatar Section -->
                            <div class="position-relative d-inline-block mb-3" id="avatar-container">
                                <?php if (!empty($user['avatar'])): ?>
                                    <img src="<?= base_url($user['avatar']) ?>" 
                                        alt="Avatar" 
                                        class="rounded-circle border shadow-sm avatar-main"
                                        id="current-avatar"
                                        style="width: 120px; height: 120px; object-fit: cover;"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="rounded-circle border shadow-sm d-flex align-items-center justify-content-center bg-light avatar-main"
                                        style="width: 120px; height: 120px; display: none;">
                                        <i class="fas fa-user" style="font-size: 3rem; color: #6c757d;"></i>
                                    </div>
                                <?php else: ?>
                                    <div class="rounded-circle border shadow-sm d-flex align-items-center justify-content-center bg-light avatar-main"
                                        id="current-avatar"
                                        style="width: 120px; height: 120px;">
                                        <i class="fas fa-user" style="font-size: 3rem; color: #6c757d;"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Avatar Change Button -->
                                <button type="button" 
                                        class="btn btn-primary btn-sm rounded-circle position-absolute"
                                        style="bottom: 5px; right: 5px; width: 36px; height: 36px; border: 2px solid white;"
                                        onclick="openAvatarModal()"
                                        title="Thay đổi avatar">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-8">
                                    <h2 class="mb-2 text-primary"><?= esc($user['username'] ?? 'N/A') ?></h2>
                                    <p class="text-muted mb-3">
                                        <i class="fas fa-envelope me-2"></i><?= esc($user['email'] ?? 'N/A') ?>
                                    </p>
                                    
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-primary py-2 px-3">
                                            <i class="fas fa-user-shield me-1"></i>
                                            <?= isset($user['is_admin']) && $user['is_admin'] ? 'Quản trị viên' : 'Thành viên' ?>
                                        </span>
                                        <span class="badge bg-success py-2 px-3">
                                            <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                            Hoạt động
                                        </span>
                                        <?php if (isset($user['comment_count'])): ?>
                                            <span class="badge bg-info py-2 px-3">
                                                <i class="fas fa-comments me-1"></i>
                                                <?= $user['comment_count'] ?> bình luận
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="text-md-end">
                                        <div class="mb-2">
                                            <small class="text-muted d-block">Tham gia:</small>
                                            <span class="fw-medium">
                                                <?php
                                                if (isset($user['created_at']) && !empty($user['created_at'])) {
                                                    echo date('d/m/Y', strtotime($user['created_at']));
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Đăng nhập cuối:</small>
                                            <span class="fw-medium">
                                                <?php
                                                if (isset($user['last_login']) && !empty($user['last_login'])) {
                                                    echo date('d/m/Y H:i', strtotime($user['last_login']));
                                                } else {
                                                    echo 'Chưa có';
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Settings Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <ul class="nav nav-pills nav-fill" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" 
                                    data-bs-toggle="pill" 
                                    data-bs-target="#profile-tab">
                                <i class="fas fa-user-edit me-2"></i>Thông tin cá nhân
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" 
                                    data-bs-toggle="pill" 
                                    data-bs-target="#security-tab">
                                <i class="fas fa-shield-alt me-2"></i>Bảo mật
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content">
                        <!-- Profile Tab -->
                        <div class="tab-pane fade show active" id="profile-tab">
                            <form action="<?= base_url('user/update-profile') ?>" method="POST" id="profileForm">
                                <?= csrf_field() ?>
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-4">
                                            <label for="username" class="form-label fw-medium">
                                                <i class="fas fa-user me-2"></i>Tên hiển thị <span class="text-danger">*</span>
                                            </label>
                                            <input type="text" 
                                                   class="form-control form-control-lg" 
                                                   id="username" 
                                                   name="username" 
                                                   value="<?= esc(old('username', $user['username'] ?? '')) ?>"
                                                   placeholder="Nhập tên hiển thị..."
                                                   required>
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Tên này sẽ hiển thị khi bạn bình luận truyện
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="email" class="form-label fw-medium">
                                                <i class="fas fa-envelope me-2"></i>Email
                                            </label>
                                            <input type="email" 
                                                   class="form-control form-control-lg" 
                                                   id="email" 
                                                   value="<?= esc($user['email'] ?? '') ?>" 
                                                   readonly>
                                            <div class="form-text text-warning">
                                                <i class="fas fa-lock me-1"></i>
                                                Email không thể thay đổi vì lý do bảo mật
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-lg px-4">
                                            <i class="fas fa-save me-2"></i>Lưu thay đổi
                                        </button>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card bg border-0">
                                            <div class="card-header bg-primary text-white">
                                                <h6 class="card-title mb-0">
                                                    <i class="fas fa-chart-bar me-2"></i>Thống kê tài khoản
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-muted">Vai trò:</span>
                                                            <span class="fw-bold text-primary">
                                                                <?= isset($user['is_admin']) && $user['is_admin'] ? 'Admin' : 'User' ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-muted">Trạng thái:</span>
                                                            <span class="fw-bold text-success">
                                                                <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                                                Online
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <?php if (isset($user['comment_count'])): ?>
                                                        <div class="col-12">
                                                            <div class="d-flex justify-content-between">
                                                                <span class="text-muted">Bình luận:</span>
                                                                <span class="fw-bold text-info"><?= $user['comment_count'] ?></span>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Security Tab -->
                        <div class="tab-pane fade" id="security-tab">
                            <form action="<?= base_url('user/change-password') ?>" method="POST" id="passwordForm">
                                <?= csrf_field() ?>
                                
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="mb-4">
                                            <label for="current_password" class="form-label fw-medium">
                                                <i class="fas fa-lock me-2"></i>Mật khẩu hiện tại <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="password" 
                                                       class="form-control form-control-lg" 
                                                       id="current_password" 
                                                       name="current_password" 
                                                       placeholder="Nhập mật khẩu hiện tại..."
                                                       required>
                                                <button class="btn btn-outline-secondary" 
                                                        type="button" 
                                                        onclick="togglePassword('current_password')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="new_password" class="form-label fw-medium">
                                                <i class="fas fa-key me-2"></i>Mật khẩu mới <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="password" 
                                                       class="form-control form-control-lg" 
                                                       id="new_password" 
                                                       name="new_password" 
                                                       placeholder="Nhập mật khẩu mới..."
                                                       required>
                                                <button class="btn btn-outline-secondary" 
                                                        type="button" 
                                                        onclick="togglePassword('new_password')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="form-text">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Mật khẩu phải có ít nhất 6 ký tự, bao gồm chữ và số
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="confirm_password" class="form-label fw-medium">
                                                <i class="fas fa-shield-check me-2"></i>Xác nhận mật khẩu mới <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="password" 
                                                       class="form-control form-control-lg" 
                                                       id="confirm_password" 
                                                       name="confirm_password" 
                                                       placeholder="Nhập lại mật khẩu mới..."
                                                       required>
                                                <button class="btn btn-outline-secondary" 
                                                        type="button" 
                                                        onclick="togglePassword('confirm_password')">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-warning btn-lg px-4">
                                            <i class="fas fa-key me-2"></i>Đổi mật khẩu
                                        </button>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="card bg-warning bg-opacity-10 border-warning">
                                            <div class="card-header bg-warning text-dark">
                                                <h6 class="card-title mb-0">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>Lưu ý bảo mật
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <ul class="list-unstyled mb-0">
                                                    <li class="mb-2">
                                                        <i class="fas fa-check text-success me-2"></i>
                                                        <small>Sử dụng mật khẩu mạnh với ít nhất 8 ký tự</small>
                                                    </li>
                                                    <li class="mb-2">
                                                        <i class="fas fa-check text-success me-2"></i>
                                                        <small>Kết hợp chữ hoa, chữ thường và số</small>
                                                    </li>
                                                    <li class="mb-2">
                                                        <i class="fas fa-check text-success me-2"></i>
                                                        <small>Không sử dụng thông tin cá nhân</small>
                                                    </li>
                                                    <li class="mb-2">
                                                        <i class="fas fa-check text-success me-2"></i>
                                                        <small>Không chia sẻ với bất kỳ ai</small>
                                                    </li>
                                                    <li>
                                                        <i class="fas fa-check text-success me-2"></i>
                                                        <small>Thay đổi định kỳ để bảo mật</small>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Avatar Upload Modal -->
<div class="modal fade" id="avatarModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-camera me-2"></i>Cập nhật Avatar
                </h5>
                <button type="button" class="btn-close btn-close-white" onclick="closeAvatarModal()"></button>
            </div>
            <div class="modal-body">
                <form id="avatarForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <!-- Avatar Preview -->
                    <div class="text-center mb-4">
                        <div class="avatar-preview-wrapper">
                            <?php if (!empty($user['avatar'])): ?>
                                <img src="<?= base_url($user['avatar']) ?>" 
                                     alt="Avatar Preview" 
                                     class="rounded-circle border shadow-sm"
                                     id="avatar-preview"
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            <?php else: ?>
                                <div class="rounded-circle border shadow-sm d-flex align-items-center justify-content-center bg-light"
                                     id="avatar-preview"
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-user" style="font-size: 4rem; color: #6c757d;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <p class="text-muted mt-2 mb-0">Kích thước khuyến nghị: 300x300px</p>
                    </div>

                    <!-- File Input -->
                    <div class="mb-4">
                        <label for="avatar" class="form-label fw-medium">
                            <i class="fas fa-image me-2"></i>Chọn ảnh avatar mới
                        </label>
                        <input type="file" 
                               class="form-control form-control-lg" 
                               id="avatar" 
                               name="avatar" 
                               accept="image/jpeg,image/jpg,image/png,image/gif">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Chỉ chấp nhận file JPG, PNG, GIF. Kích thước tối đa 2MB.
                        </div>
                    </div>

                    <!-- Upload Progress -->
                    <div class="progress mb-4" id="upload-progress" style="display: none; height: 25px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                             role="progressbar" 
                             style="width: 0%">
                            <span class="progress-text fw-medium">0%</span>
                        </div>
                    </div>

                    <!-- Current Avatar Actions -->
                    <?php if (!empty($user['avatar'])): ?>
                    <div class="mb-3">
                        <button type="button" 
                                class="btn btn-outline-danger" 
                                id="removeAvatarBtn">
                            <i class="fas fa-trash me-2"></i>Xóa avatar hiện tại
                        </button>
                    </div>
                    <?php endif; ?>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeAvatarModal()">
                    <i class="fas fa-times me-2"></i>Hủy
                </button>
                <button type="button" class="btn btn-primary" id="uploadAvatarBtn">
                    <i class="fas fa-upload me-2"></i>Tải lên
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.avatar-main {
    transition: all 0.3s ease;
    cursor: pointer;
}

.avatar-main:hover {
    transform: scale(1.05);
}

.avatar-preview-wrapper {
    position: relative;
    display: inline-block;
}

#avatar-preview {
    transition: all 0.3s ease;
}

#avatar-preview:hover {
    transform: scale(1.02);
}

.progress-text {
    position: absolute;
    width: 100%;
    text-align: center;
    line-height: 25px;
    color: white;
}

.nav-pills .nav-link {
    border-radius: 10px;
    margin: 0 5px;
    transition: all 0.3s ease;
}

.nav-pills .nav-link:hover {
    transform: translateY(-2px);
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.btn {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.form-control {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.badge {
    border-radius: 20px;
    font-size: 0.9em;
}

/* Modal backdrop fix */
.modal-backdrop {
    z-index: 1040;
}

.modal {
    z-index: 1050;
}

body.modal-open {
    overflow: hidden;
    padding-right: 0 !important;
}

/* Loading animation */
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.loading {
    animation: pulse 1.5s infinite;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let avatarModal;

document.addEventListener('DOMContentLoaded', function() {
    // Initialize modal
    avatarModal = new bootstrap.Modal(document.getElementById('avatarModal'));
    
    // Form validation
    initializeFormValidation();
    
    // Avatar functionality
    initializeAvatarFunctionality();
    
    // Tab functionality
    initializeTabFunctionality();
});

// Form validation
function initializeFormValidation() {
    const profileForm = document.getElementById('profileForm');
    const passwordForm = document.getElementById('passwordForm');

    if (profileForm) {
        profileForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            
            if (username.length < 3) {
                e.preventDefault();
                showNotification('Tên hiển thị phải có ít nhất 3 ký tự', 'error');
                return;
            }
            
            if (username.length > 50) {
                e.preventDefault();
                showNotification('Tên hiển thị không được vượt quá 50 ký tự', 'error');
                return;
            }
        });
    }

    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword.length < 6) {
                e.preventDefault();
                showNotification('Mật khẩu mới phải có ít nhất 6 ký tự', 'error');
                return;
            }
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                showNotification('Mật khẩu xác nhận không khớp', 'error');
                return;
            }
        });
    }
}

// Avatar functionality
function initializeAvatarFunctionality() {
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatar-preview');
    const uploadBtn = document.getElementById('uploadAvatarBtn');
    const removeBtn = document.getElementById('removeAvatarBtn');
    const uploadProgress = document.getElementById('upload-progress');

    // Preview selected image
    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (!validateAvatarFile(file)) return;
                previewAvatar(file);
            }
        });
    }

    // Upload avatar
    if (uploadBtn) {
        uploadBtn.addEventListener('click', function() {
            const file = avatarInput.files[0];
            if (!file) {
                showNotification('Vui lòng chọn file ảnh', 'error');
                return;
            }
            uploadAvatar(file);
        });
    }

    // Remove avatar
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            if (confirm('Bạn có chắc chắn muốn xóa avatar hiện tại?')) {
                removeAvatar();
            }
        });
    }
}

// Tab functionality
function initializeTabFunctionality() {
    // Keep active tab after form submission
    const activeTab = localStorage.getItem('activeProfileTab');
    if (activeTab) {
        const tabButton = document.querySelector(`[data-bs-target="${activeTab}"]`);
        if (tabButton) {
            const tab = new bootstrap.Tab(tabButton);
            tab.show();
        }
    }

    // Store active tab
    document.querySelectorAll('[data-bs-toggle="pill"]').forEach(function(triggerEl) {
        triggerEl.addEventListener('shown.bs.tab', function (e) {
            localStorage.setItem('activeProfileTab', e.target.getAttribute('data-bs-target'));
        });
    });
}

// Avatar functions
function openAvatarModal() {
    if (avatarModal) {
        avatarModal.show();
    }
}

function closeAvatarModal() {
    if (avatarModal) {
        avatarModal.hide();
        
        // Clean up manually
        setTimeout(() => {
            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('padding-right');
            document.body.style.removeProperty('overflow');
            
            // Reset form
            document.getElementById('avatarForm').reset();
            document.getElementById('upload-progress').style.display = 'none';
            resetUploadButton();
        }, 300);
    }
}

function validateAvatarFile(file) {
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    
    if (!allowedTypes.includes(file.type)) {
        showNotification('Chỉ chấp nhận file ảnh JPG, PNG, GIF', 'error');
        return false;
    }

    if (file.size > 2 * 1024 * 1024) {
        showNotification('Kích thước file không được vượt quá 2MB', 'error');
        return false;
    }

    return true;
}

function previewAvatar(file) {
    const reader = new FileReader();
    const avatarPreview = document.getElementById('avatar-preview');
    
    reader.onload = function(e) {
        if (avatarPreview.tagName === 'IMG') {
            avatarPreview.src = e.target.result;
        } else {
            // Replace div with img
            const newImg = document.createElement('img');
            newImg.src = e.target.result;
            newImg.alt = 'Avatar Preview';
            newImg.className = 'rounded-circle border shadow-sm';
            newImg.id = 'avatar-preview';
            newImg.style.cssText = 'width: 150px; height: 150px; object-fit: cover;';
            avatarPreview.parentNode.replaceChild(newImg, avatarPreview);
        }
    };
    reader.readAsDataURL(file);
}

function uploadAvatar(file) {
    const uploadBtn = document.getElementById('uploadAvatarBtn');
    const uploadProgress = document.getElementById('upload-progress');
    const progressBar = uploadProgress.querySelector('.progress-bar');
    const progressText = uploadProgress.querySelector('.progress-text');

    // Show progress
    uploadProgress.style.display = 'block';
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang tải lên...';

    const formData = new FormData();
    formData.append('avatar', file);
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    const xhr = new XMLHttpRequest();
    
    // Upload progress
    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            const percentComplete = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percentComplete + '%';
            progressText.textContent = percentComplete + '%';
        }
    });

    // Upload complete
    xhr.addEventListener('load', function() {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    showNotification(response.message || 'Cập nhật avatar thành công!', 'success');
                    
                    // Update avatar in page
                    updateCurrentAvatar(response.avatar_url);
                    
                    // Close modal after delay
                    setTimeout(() => {
                        closeAvatarModal();
                    }, 0);
                    
                } else {
                    showNotification(response.message || 'Có lỗi xảy ra khi tải lên', 'error');
                }
            } catch (e) {
                showNotification('Có lỗi xảy ra khi xử lý phản hồi', 'error');
            }
        } else {
            showNotification('Có lỗi xảy ra khi tải lên (HTTP ' + xhr.status + ')', 'error');
        }

        // Reset UI
        uploadProgress.style.display = 'none';
        resetUploadButton();
    });

    xhr.addEventListener('error', function() {
        showNotification('Có lỗi mạng xảy ra', 'error');
        uploadProgress.style.display = 'none';
        resetUploadButton();
    });

    xhr.open('POST', '<?= base_url('user/upload-avatar') ?>');
    xhr.send(formData);
}

function removeAvatar() {
    const removeBtn = document.getElementById('removeAvatarBtn');
    
    removeBtn.disabled = true;
    removeBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang xóa...';

    const formData = new FormData();
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= base_url('user/remove-avatar') ?>', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message || 'Xóa avatar thành công!', 'success');
            
            // Update to default avatar
            updateCurrentAvatar(null);
            
            // Close modal after delay
            setTimeout(() => {
                closeAvatarModal();
            }, 0);
            
        } else {
            showNotification(data.message || 'Có lỗi xảy ra khi xóa avatar', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Có lỗi xảy ra khi xóa avatar', 'error');
    })
    .finally(() => {
        removeBtn.disabled = false;
        removeBtn.innerHTML = '<i class="fas fa-trash me-2"></i>Xóa avatar hiện tại';
    });
}

function updateCurrentAvatar(avatarUrl) {
    console.log('🔄 Updating profile avatar:', avatarUrl);
    
    const currentAvatar = document.getElementById('current-avatar');
    const avatarContainer = currentAvatar.parentNode;
    
    // ✅ Xóa tất cả avatar elements cũ trước
    const existingAvatars = avatarContainer.querySelectorAll('#current-avatar, .avatar-main');
    existingAvatars.forEach(el => {
        if (el.id !== 'current-avatar' || existingAvatars.length > 1) {
            el.remove();
        }
    });
    
    // Lấy lại current avatar sau khi cleanup
    const cleanCurrentAvatar = document.getElementById('current-avatar');
    
    if (avatarUrl) {
        if (cleanCurrentAvatar && cleanCurrentAvatar.tagName === 'IMG') {
            // Nếu đã là IMG, chỉ cần update src
            cleanCurrentAvatar.src = avatarUrl + '?v=' + new Date().getTime();
        } else {
            // Thay thế bằng IMG mới
            const newImg = document.createElement('img');
            newImg.src = avatarUrl + '?v=' + new Date().getTime();
            newImg.alt = 'Avatar';
            newImg.className = 'rounded-circle border shadow-sm avatar-main';
            newImg.id = 'current-avatar';
            newImg.style.cssText = 'width: 120px; height: 120px; object-fit: cover;';
            newImg.onerror = function() {
                this.style.display = 'none';
                // Tìm fallback div
                const fallback = this.parentNode.querySelector('.bg-light');
                if (fallback) fallback.style.display = 'flex';
            };
            
            if (cleanCurrentAvatar) {
                cleanCurrentAvatar.parentNode.replaceChild(newImg, cleanCurrentAvatar);
            }
        }
    } else {
        // Update to default avatar
        if (cleanCurrentAvatar && cleanCurrentAvatar.tagName === 'IMG') {
            const newDiv = document.createElement('div');
            newDiv.className = 'rounded-circle border shadow-sm d-flex align-items-center justify-content-center bg-light avatar-main';
            newDiv.id = 'current-avatar';
            newDiv.style.cssText = 'width: 120px; height: 120px;';
            newDiv.innerHTML = '<i class="fas fa-user" style="font-size: 3rem; color: #6c757d;"></i>';
            cleanCurrentAvatar.parentNode.replaceChild(newDiv, cleanCurrentAvatar);
        }
    }
    
    // Rest of the function remains same...
    console.log('📢 Dispatching avatar update event');
    
    if (typeof window.updateHeaderAvatar === 'function') {
        console.log('📞 Calling updateHeaderAvatar directly');
        window.updateHeaderAvatar(avatarUrl);
    }
    
    const avatarUpdateEvent = new CustomEvent('avatarUpdated', {
        detail: { avatarUrl: avatarUrl },
        bubbles: true
    });
    document.dispatchEvent(avatarUpdateEvent);
    
    localStorage.setItem('avatar_updated', avatarUrl || 'null');
    
    console.log('✅ Avatar update completed');
}

function resetUploadButton() {
    const uploadBtn = document.getElementById('uploadAvatarBtn');
    uploadBtn.disabled = false;
    uploadBtn.innerHTML = '<i class="fas fa-upload me-2"></i>Tải lên';
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const button = input.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'fas fa-eye';
    }
}

function showNotification(message, type) {
    // Remove existing notifications
    document.querySelectorAll('.notification-alert').forEach(el => el.remove());
    
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed notification-alert`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; max-width: 400px;';
    notification.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification && notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}
</script>
<?= $this->endSection() ?>