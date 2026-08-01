<?php helper('auth'); ?>
<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Thêm quảng cáo mới - Admin Panel
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Admin Navbar -->
    <?php if (hasAdminAccess()): ?>
        <?= $this->include('sections/admin_navbar') ?>
    <?php endif; ?>

    <div class="row mt-4">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">
                        <i class="bi bi-plus-circle text-success"></i> 
                        Thêm quảng cáo mới
                    </h2>
                    <p class="text-muted mt-1">Tạo quảng cáo hiển thị ở sidebar</p>
                </div>
                <div>
                    <a href="<?= base_url('admin/ads') ?>" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Quay lại
                    </a>
                </div>
            </div>

            <!-- Error Messages -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <h6><i class="bi bi-exclamation-triangle"></i> Có lỗi xảy ra:</h6>
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-form-text"></i> Thông tin quảng cáo
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/ads/store') ?>" method="POST" enctype="multipart/form-data" id="createAdForm">
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Tiêu đề -->
                                <div class="mb-3">
                                    <label for="title" class="form-label">
                                        <i class="bi bi-card-heading text-primary"></i> Tiêu đề quảng cáo
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="<?= old('title') ?>" required placeholder="Nhập tiêu đề quảng cáo">
                                    <div class="form-text">Tên hiển thị của quảng cáo</div>
                                </div>

                                <!-- Nội dung -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">
                                        <i class="bi bi-text-paragraph text-info"></i> Nội dung mô tả
                                    </label>
                                    <textarea class="form-control" id="content" name="content" rows="3" 
                                              placeholder="Mô tả ngắn về quảng cáo"><?= old('content') ?></textarea>
                                    <div class="form-text">Mô tả ngắn về quảng cáo (không bắt buộc)</div>
                                </div>

                                <!-- Link URL -->
                                <div class="mb-3">
                                    <label for="link_url" class="form-label">
                                        <i class="bi bi-link-45deg text-warning"></i> Link đích
                                    </label>
                                    <input type="url" class="form-control" id="link_url" name="link_url" 
                                           value="<?= old('link_url') ?>" placeholder="https://example.com">
                                    <div class="form-text">URL sẽ chuyển đến khi click vào quảng cáo</div>
                                </div>

                                <!-- Hình ảnh -->
                                <div class="mb-3">
                                    <label for="image" class="form-label">
                                        <i class="bi bi-image text-success"></i> Hình ảnh quảng cáo
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" class="form-control" id="image" name="image" 
                                           accept="image/*" required onchange="previewImage(this)">
                                    <div class="form-text">
                                        Chọn hình ảnh (JPG, PNG, GIF). Kích thước tối đa: 2MB
                                        <br>Khuyến nghị: 300x250px hoặc 300x600px
                                    </div>
                                    
                                    <!-- Image Preview -->
                                    <div id="imagePreview" class="mt-3" style="display: none;">
                                        <img id="previewImg" src="" alt="Preview" class="img-thumbnail" style="max-width: 200px;">
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Vị trí -->
                                <div class="mb-3">
                                    <label for="position" class="form-label">
                                        <i class="bi bi-layout-sidebar text-primary"></i> Vị trí hiển thị
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="position" name="position" required>
                                        <option value="">-- Chọn vị trí --</option>
                                        <option value="left_sidebar" <?= old('position') === 'left_sidebar' ? 'selected' : '' ?>>
                                            📱 Sidebar Trái
                                        </option>
                                        <option value="right_sidebar" <?= old('position') === 'right_sidebar' ? 'selected' : '' ?>>
                                            📱 Sidebar Phải
                                        </option>
                                    </select>
                                    <div class="form-text">Chọn sidebar để hiển thị quảng cáo</div>
                                </div>

                                <!-- Trạng thái -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">
                                        <i class="bi bi-toggle-on text-success"></i> Trạng thái
                                    </label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="active" <?= old('status', 'active') === 'active' ? 'selected' : '' ?>>
                                            ✅ Hoạt động
                                        </option>
                                        <option value="inactive" <?= old('status') === 'inactive' ? 'selected' : '' ?>>
                                            ⏸️ Tạm dừng
                                        </option>
                                    </select>
                                    <div class="form-text">Trạng thái hiển thị của quảng cáo</div>
                                </div>

                                <!-- Thứ tự hiển thị -->
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">
                                        <i class="bi bi-sort-numeric-up text-info"></i> Thứ tự hiển thị
                                    </label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?= old('display_order', 0) ?>" min="0" max="999">
                                    <div class="form-text">Số thứ tự hiển thị (0 = ưu tiên cao nhất)</div>
                                </div>

                                <!-- Thời gian hiển thị -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="start_date" class="form-label">
                                                <i class="bi bi-calendar-check text-success"></i> Ngày bắt đầu
                                            </label>
                                            <input type="datetime-local" class="form-control" id="start_date" name="start_date" 
                                                   value="<?= old('start_date') ?>">
                                            <div class="form-text">Để trống = hiển thị ngay</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="end_date" class="form-label">
                                                <i class="bi bi-calendar-x text-danger"></i> Ngày kết thúc
                                            </label>
                                            <input type="datetime-local" class="form-control" id="end_date" name="end_date" 
                                                   value="<?= old('end_date') ?>">
                                            <div class="form-text">Để trống = hiển thị vô thời hạn</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Preview Area -->
                                <div class="card bg">
                                    <div class="card-header">
                                        <h6 class="mb-0">
                                            <i class="bi bi-eye text-primary"></i> Xem trước
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="adPreview" class="text-center p-3 border rounded bg-white">
                                            <i class="bi bi-image text-muted fs-1"></i>
                                            <p class="text-muted mt-2">Xem trước quảng cáo sẽ hiển thị ở đây</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="<?= base_url('admin/ads') ?>" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Hủy
                                    </a>
                                    <div>
                                        <button type="submit" class="btn btn-success me-2">
                                            <i class="bi bi-check-circle"></i> Tạo quảng cáo
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-clockwise"></i> Làm mới
                                        </button>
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

<script>
// Preview image function
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            updateAdPreview();
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

// Update ad preview
function updateAdPreview() {
    const title = document.getElementById('title').value;
    const content = document.getElementById('content').value;
    const imagePreview = document.getElementById('previewImg').src;
    const linkUrl = document.getElementById('link_url').value;
    
    let previewHtml = '';
    
    if (imagePreview && imagePreview !== '') {
        previewHtml += `<img src="${imagePreview}" alt="Ad Preview" class="img-fluid mb-2" style="max-width: 100%;">`;
    }
    
    if (title) {
        previewHtml += `<h6 class="mb-1">${title}</h6>`;
    }
    
    if (content) {
        previewHtml += `<p class="text-muted small mb-1">${content}</p>`;
    }
    
    if (linkUrl) {
        previewHtml += `<small class="text-info"><i class="bi bi-link"></i> ${linkUrl}</small>`;
    }
    
    if (previewHtml === '') {
        previewHtml = '<i class="bi bi-image text-muted fs-1"></i><p class="text-muted mt-2">Xem trước quảng cáo sẽ hiển thị ở đây</p>';
    }
    
    document.getElementById('adPreview').innerHTML = previewHtml;
}

// Update preview when input changes
document.getElementById('title').addEventListener('input', updateAdPreview);
document.getElementById('content').addEventListener('input', updateAdPreview);
document.getElementById('link_url').addEventListener('input', updateAdPreview);

// Form validation
document.getElementById('createAdForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    const position = document.getElementById('position').value;
    const image = document.getElementById('image').files[0];
    
    if (!title) {
        e.preventDefault();
        alert('Vui lòng nhập tiêu đề quảng cáo');
        document.getElementById('title').focus();
        return;
    }
    
    if (!position) {
        e.preventDefault();
        alert('Vui lòng chọn vị trí hiển thị');
        document.getElementById('position').focus();
        return;
    }
    
    if (!image) {
        e.preventDefault();
        alert('Vui lòng chọn hình ảnh quảng cáo');
        document.getElementById('image').focus();
        return;
    }
    
    // Check image size (2MB = 2048KB)
    if (image.size > 2048 * 1024) {
        e.preventDefault();
        alert('Kích thước hình ảnh không được vượt quá 2MB');
        document.getElementById('image').focus();
        return;
    }
});

// Reset form
document.querySelector('button[type="reset"]').addEventListener('click', function() {
    document.getElementById('imagePreview').style.display = 'none';
    document.getElementById('adPreview').innerHTML = '<i class="bi bi-image text-muted fs-1"></i><p class="text-muted mt-2">Xem trước quảng cáo sẽ hiển thị ở đây</p>';
});
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.form-label {
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.form-label i {
    margin-right: 0.25rem;
}

#adPreview {
    min-height: 150px;
    background-color: #fff;
}

.text-danger {
    color: #dc3545 !important;
}

.img-thumbnail {
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
}

.alert {
    border: none;
    border-radius: 0.5rem;
}
</style>
<?= $this->endSection() ?>