<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
<?= $title ?? 'Thêm thể loại mới' ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-tags me-2"></i>
                        <?= isset($genre) ? 'Sửa thể loại: ' . esc($genre['name']) : 'Thêm thể loại mới' ?>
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

                    <!-- Form thêm/sửa thể loại -->
                    <form method="POST" 
                          action="<?= isset($genre) ? base_url('admin/genres/update/' . $genre['id']) : base_url('admin/genre/save') ?>" 
                          id="genreForm">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        <i class="bi bi-tag me-1"></i>
                                        Tên thể loại <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="name" 
                                           name="name" 
                                           value="<?= old('name', isset($genre) ? $genre['name'] : '') ?>"
                                           placeholder="Nhập tên thể loại..."
                                           required>
                                    <div class="form-text">Tên thể loại phải từ 2-50 ký tự và chưa tồn tại</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="slug" class="form-label">
                                        <i class="bi bi-link me-1"></i>
                                        Slug (URL thân thiện)
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="slug" 
                                           name="slug" 
                                           value="<?= old('slug', isset($genre) ? $genre['slug'] : '') ?>"
                                           placeholder="tu-dong-tao-tu-ten-the-loai"
                                           readonly>
                                    <div class="form-text">Slug sẽ được tự động tạo từ tên thể loại</div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color" class="form-label">
                                        <i class="bi bi-palette me-1"></i>
                                        Màu sắc đại diện
                                    </label>
                                    <div class="input-group">
                                        <input type="color" 
                                               class="form-control form-control-color" 
                                               id="color" 
                                               name="color" 
                                               value="<?= old('color', isset($genre) ? $genre['color'] : '#007bff') ?>"
                                               style="width: 56px;">
                                        <input type="text" 
                                               class="form-control" 
                                               id="colorText" 
                                               value="<?= old('color', isset($genre) ? $genre['color'] : '#007bff') ?>"
                                               readonly>
                                    </div>
                                    <div class="form-text">Màu sắc để hiển thị badge thể loại</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">
                                        <i class="bi bi-toggle-on me-1"></i>
                                        Trạng thái
                                    </label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="active" <?= (old('status', isset($genre) ? $genre['status'] : 'active') === 'active') ? 'selected' : '' ?>>
                                            <i class="bi bi-check-circle"></i> Hoạt động
                                        </option>
                                        <option value="inactive" <?= (old('status', isset($genre) ? $genre['status'] : 'active') === 'inactive') ? 'selected' : '' ?>>
                                            <i class="bi bi-pause-circle"></i> Tạm dừng
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Preview badge -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-eye me-1"></i>
                                Xem trước
                            </label>
                            <div class="p-3 bg rounded">
                                <span class="badge me-2" id="previewBadge" style="background-color: #007bff;">
                                    <i class="bi bi-tag me-1"></i>
                                    <span id="previewText">Thể loại mới</span>
                                </span>
                                <small class="text-muted">Đây là cách thể loại sẽ hiển thị trên website</small>
                            </div>
                        </div>

                        <!-- Thông tin metadata cho edit -->
                        <?php if (isset($genre)): ?>
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <label class="form-label text-muted">Ngày tạo:</label>
                                    <p class="text-muted mb-0">
                                        <?= isset($genre['created_at']) ? date('d/m/Y H:i', strtotime($genre['created_at'])) : 'N/A' ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted">Cập nhật lần cuối:</label>
                                    <p class="text-muted mb-0">
                                        <?= isset($genre['updated_at']) ? date('d/m/Y H:i', strtotime($genre['updated_at'])) : 'N/A' ?>
                                    </p>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label text-muted">Số manga sử dụng:</label>
                                    <p class="text-muted mb-0">
                                        <?php
                                        $mangaGenreModel = new \App\Models\GenreModel();
                                        $count = $mangaGenreModel->where('genre_id', $genre['id'])->countAllResults();
                                        echo $count . ' manga';
                                        ?>
                                    </p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/genre') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Quay lại
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                <?= isset($genre) ? 'Cập nhật thể loại' : 'Thêm thể loại' ?>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Thông tin hướng dẫn -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        Hướng dẫn
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Quy tắc đặt tên:
                            </h6>
                            <ul class="list-unstyled">
                                <li><i class="bi bi-dot"></i> Tên thể loại từ 2-50 ký tự</li>
                                <li><i class="bi bi-dot"></i> Không được trùng với thể loại đã có</li>
                                <li><i class="bi bi-dot"></i> Nên sử dụng tên phổ biến, dễ hiểu</li>
                                <li><i class="bi bi-dot"></i> Viết hoa chữ cái đầu</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-success">
                                <i class="bi bi-lightbulb me-1"></i>
                                Gợi ý thể loại phổ biến:
                            </h6>
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge bg-secondary">Action</span>
                                <span class="badge bg-secondary">Adventure</span>
                                <span class="badge bg-secondary">Comedy</span>
                                <span class="badge bg-secondary">Drama</span>
                                <span class="badge bg-secondary">Fantasy</span>
                                <span class="badge bg-secondary">Romance</span>
                                <span class="badge bg-secondary">Sci-Fi</span>
                                <span class="badge bg-secondary">Horror</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const colorInput = document.getElementById('color');
    const colorTextInput = document.getElementById('colorText');
    const previewBadge = document.getElementById('previewBadge');
    const previewText = document.getElementById('previewText');
    
    // Auto generate slug from name
    nameInput.addEventListener('input', function() {
        const name = this.value.trim();
        const slug = generateSlug(name);
        slugInput.value = slug;
        
        // Update preview
        previewText.textContent = name || 'Thể loại mới';
        
        // Real-time validation
        if (name.length > 0 && name.length < 2) {
            this.classList.add('is-invalid');
        } else if (name.length >= 2) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-invalid', 'is-valid');
        }
    });
    
    // Sync color inputs and update preview
    colorInput.addEventListener('input', function() {
        const color = this.value;
        colorTextInput.value = color;
        previewBadge.style.backgroundColor = color;
    });
    
    colorTextInput.addEventListener('input', function() {
        const color = this.value;
        if (isValidColor(color)) {
            colorInput.value = color;
            previewBadge.style.backgroundColor = color;
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
        }
    });
    
    // Form validation
    document.getElementById('genreForm').addEventListener('submit', function(e) {
        const name = nameInput.value.trim();
        
        if (name.length < 2) {
            e.preventDefault();
            showAlert('danger', 'Tên thể loại phải có ít nhất 2 ký tự');
            nameInput.focus();
            return;
        }
        
        if (name.length > 50) {
            e.preventDefault();
            showAlert('danger', 'Tên thể loại không được vượt quá 50 ký tự');
            nameInput.focus();
            return;
        }
    });
    
    // Description character counter
    const descriptionTextarea = document.getElementById('description');
    if (descriptionTextarea) {
        const maxLength = 500;
        const counterDiv = document.createElement('div');
        counterDiv.className = 'form-text text-end';
        counterDiv.innerHTML = `<span id="charCount">0</span>/${maxLength} ký tự`;
        descriptionTextarea.parentNode.appendChild(counterDiv);
        
        const charCount = document.getElementById('charCount');
        
        descriptionTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = length;
            
            if (length > maxLength) {
                charCount.parentNode.classList.add('text-danger');
                this.classList.add('is-invalid');
            } else {
                charCount.parentNode.classList.remove('text-danger');
                this.classList.remove('is-invalid');
            }
        });
    }
    
    function generateSlug(text) {
        return text
            .toLowerCase()
            .trim()
            .replace(/[àáạảãâầấậẩẫăằắặẳẵ]/g, 'a')
            .replace(/[èéẹẻẽêềếệểễ]/g, 'e')
            .replace(/[ìíịỉĩ]/g, 'i')
            .replace(/[òóọỏõôồốộổỗơờớợởỡ]/g, 'o')
            .replace(/[ùúụủũưừứựửữ]/g, 'u')
            .replace(/[ỳýỵỷỹ]/g, 'y')
            .replace(/đ/g, 'd')
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
    }
    
    function isValidColor(color) {
        const colorRegex = /^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/;
        return colorRegex.test(color);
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