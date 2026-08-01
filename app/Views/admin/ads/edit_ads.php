<?php helper('auth'); ?>
<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Sửa quảng cáo - Admin Panel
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
                        <i class="bi bi-pencil text-warning"></i> 
                        Sửa quảng cáo: <?= esc($ad['title']) ?>
                    </h2>
                    <p class="text-muted mt-1">Chỉnh sửa thông tin quảng cáo</p>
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

            <!-- Current Ad Info -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle"></i> Thông tin hiện tại
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <?php if ($ad['image_url']): ?>
                                <img src="<?= base_url($ad['image_url']) ?>" alt="Current Ad" 
                                     class="img-fluid border rounded">
                            <?php else: ?>
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center" 
                                     style="height: 150px;">
                                    <i class="bi bi-image text-muted fs-1"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-9">
                            <h5><?= esc($ad['title']) ?></h5>
                            <?php if ($ad['content']): ?>
                                <p class="text-muted"><?= esc($ad['content']) ?></p>
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <small><strong>Vị trí:</strong> 
                                        <?php if ($ad['position'] === 'left_sidebar'): ?>
                                            <span class="badge bg-primary">Sidebar Trái</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Sidebar Phải</span>
                                        <?php endif; ?>
                                    </small><br>
                                    
                                    <small><strong>Trạng thái:</strong> 
                                        <?php if ($ad['status'] === 'active'): ?>
                                            <span class="badge bg-success">Hoạt động</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Tạm dừng</span>
                                        <?php endif; ?>
                                    </small><br>
                                    
                                    <small><strong>Thứ tự:</strong> <?= $ad['display_order'] ?></small>
                                </div>
                                <div class="col-md-6">
                                    <small><strong>Lượt xem:</strong> <?= number_format($ad['view_count']) ?></small><br>
                                    <small><strong>Lượt click:</strong> <?= number_format($ad['click_count']) ?></small><br>
                                    <small><strong>Tạo lúc:</strong> <?= date('d/m/Y H:i', strtotime($ad['created_at'])) ?></small>
                                </div>
                            </div>
                            
                            <?php if ($ad['link_url']): ?>
                                <div class="mt-2">
                                    <small><strong>Link:</strong> 
                                        <a href="<?= esc($ad['link_url']) ?>" target="_blank" class="text-info">
                                            <?= esc($ad['link_url']) ?>
                                        </a>
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="bi bi-pencil-square"></i> Chỉnh sửa thông tin
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/ads/update/' . $ad['id']) ?>" method="POST" enctype="multipart/form-data" id="editAdForm">
                        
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
                                           value="<?= old('title', $ad['title']) ?>" required placeholder="Nhập tiêu đề quảng cáo">
                                </div>

                                <!-- Nội dung -->
                                <div class="mb-3">
                                    <label for="content" class="form-label">
                                        <i class="bi bi-text-paragraph text-info"></i> Nội dung mô tả
                                    </label>
                                    <textarea class="form-control" id="content" name="content" rows="3" 
                                              placeholder="Mô tả ngắn về quảng cáo"><?= old('content', $ad['content']) ?></textarea>
                                </div>

                                <!-- Link URL -->
                                <div class="mb-3">
                                    <label for="link_url" class="form-label">
                                        <i class="bi bi-link-45deg text-warning"></i> Link đích
                                    </label>
                                    <input type="url" class="form-control" id="link_url" name="link_url" 
                                           value="<?= old('link_url', $ad['link_url']) ?>" placeholder="https://example.com">
                                </div>

                                <!-- Hình ảnh -->
                                <div class="mb-3">
                                    <label for="image" class="form-label">
                                        <i class="bi bi-image text-success"></i> Hình ảnh quảng cáo
                                    </label>
                                    <input type="file" class="form-control" id="image" name="image" 
                                           accept="image/*" onchange="previewImage(this)">
                                    <div class="form-text">
                                        Để trống nếu không muốn thay đổi hình ảnh hiện tại
                                        <br>Chọn hình ảnh mới (JPG, PNG, GIF). Kích thước tối đa: 2MB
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
                                        <option value="left_sidebar" <?= old('position', $ad['position']) === 'left_sidebar' ? 'selected' : '' ?>>
                                            📱 Sidebar Trái
                                        </option>
                                        <option value="right_sidebar" <?= old('position', $ad['position']) === 'right_sidebar' ? 'selected' : '' ?>>
                                            📱 Sidebar Phải
                                        </option>
                                    </select>
                                </div>

                                <!-- Trạng thái -->
                                <div class="mb-3">
                                    <label for="status" class="form-label">
                                        <i class="bi bi-toggle-on text-success"></i> Trạng thái
                                    </label>
                                    <select class="form-control" id="status" name="status">
                                        <option value="active" <?= old('status', $ad['status']) === 'active' ? 'selected' : '' ?>>
                                            ✅ Hoạt động
                                        </option>
                                        <option value="inactive" <?= old('status', $ad['status']) === 'inactive' ? 'selected' : '' ?>>
                                            ⏸️ Tạm dừng
                                        </option>
                                    </select>
                                </div>

                                <!-- Thứ tự hiển thị -->
                                <div class="mb-3">
                                    <label for="display_order" class="form-label">
                                        <i class="bi bi-sort-numeric-up text-info"></i> Thứ tự hiển thị
                                    </label>
                                    <input type="number" class="form-control" id="display_order" name="display_order" 
                                           value="<?= old('display_order', $ad['display_order']) ?>" min="0" max="999">
                                </div>

                                <!-- Thời gian hiển thị -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="start_date" class="form-label">
                                                <i class="bi bi-calendar-check text-success"></i> Ngày bắt đầu
                                            </label>
                                            <input type="datetime-local" class="form-control" id="start_date" name="start_date" 
                                                   value="<?= old('start_date', $ad['start_date'] ? date('Y-m-d\TH:i', strtotime($ad['start_date'])) : '') ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="end_date" class="form-label">
                                                <i class="bi bi-calendar-x text-danger"></i> Ngày kết thúc
                                            </label>
                                            <input type="datetime-local" class="form-control" id="end_date" name="end_date" 
                                                   value="<?= old('end_date', $ad['end_date'] ? date('Y-m-d\TH:i', strtotime($ad['end_date'])) : '') ?>">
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
                                            <?php if ($ad['image_url']): ?>
                                                <img src="<?= base_url($ad['image_url']) ?>" alt="Current Ad" class="img-fluid mb-2" style="max-width: 100%;">
                                            <?php endif; ?>
                                            <h6 class="mb-1"><?= esc($ad['title']) ?></h6>
                                            <?php if ($ad['content']): ?>
                                                <p class="text-muted small mb-1"><?= esc($ad['content']) ?></p>
                                            <?php endif; ?>
                                            <?php if ($ad['link_url']): ?>
                                                <small class="text-info"><i class="bi bi-link"></i> <?= esc($ad['link_url']) ?></small>
                                            <?php endif; ?>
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
                                        <button type="submit" class="btn btn-warning me-2">
                                            <i class="bi bi-check-circle"></i> Cập nhật quảng cáo
                                        </button>
                                        <button type="reset" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-clockwise"></i> Khôi phục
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
    const linkUrl = document.getElementById('link_url').value;
    
    // Get current image or new preview
    let imageSrc = '';
    const previewImg = document.getElementById('previewImg');
    if (previewImg && previewImg.src && document.getElementById('imagePreview').style.display !== 'none') {
        imageSrc = previewImg.src;
    } else {
        // Use current image if no new preview
        const currentImg = document.querySelector('#adPreview img');
        if (currentImg) {
            imageSrc = currentImg.src;
        }
    }
    
    let previewHtml = '';
    
    if (imageSrc) {
        previewHtml += `<img src="${imageSrc}" alt="Ad Preview" class="img-fluid mb-2" style="max-width: 100%;">`;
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
    
    document.getElementById('adPreview').innerHTML = previewHtml;
}

// Update preview when input changes
document.getElementById('title').addEventListener('input', updateAdPreview);
document.getElementById('content').addEventListener('input', updateAdPreview);
document.getElementById('link_url').addEventListener('input', updateAdPreview);

// Form validation
document.getElementById('editAdForm').addEventListener('submit', function(e) {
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
    
    // Check image size if new image uploaded
    if (image && image.size > 2048 * 1024) {
        e.preventDefault();
        alert('Kích thước hình ảnh không được vượt quá 2MB');
        document.getElementById('image').focus();
        return;
    }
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

.badge {
    font-size: 0.75em;
}
</style>
<?= $this->endSection() ?>