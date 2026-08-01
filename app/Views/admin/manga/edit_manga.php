<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Chỉnh sửa manga: <?= esc($manga['title']) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Thông báo lỗi -->
            <?php if (session()->has('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Có lỗi xảy ra:</strong>
                    <ul class="mb-0 mt-2">
                        <?php foreach (session('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Chỉnh sửa manga: <?= esc($manga['title']) ?>
                    </h4>
                </div>
                
                <div class="card-body">
                    <form action="<?= base_url('admin/manga/update/' . $manga['id']) ?>" 
                          method="post" 
                          enctype="multipart/form-data"
                          id="editMangaForm">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <!-- Left column -->
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">
                                        <i class="bi bi-book me-1"></i>
                                        Tiêu đề <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="title" 
                                           name="title" 
                                           value="<?= esc(old('title', $manga['title'])) ?>" 
                                           placeholder="Nhập tiêu đề manga..."
                                           required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="author" class="form-label">
                                                <i class="bi bi-person me-1"></i>
                                                Tác giả
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="author" 
                                                   name="author" 
                                                   value="<?= esc(old('author', $manga['author'] ?? '')) ?>"
                                                   placeholder="Nhập tên tác giả...">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="status" class="form-label">
                                                <i class="bi bi-flag me-1"></i>
                                                Trạng thái
                                            </label>
                                            <select class="form-select" id="status" name="status">
                                                <option value="ongoing" <?= (old('status', $manga['status'] ?? 'ongoing') == 'ongoing') ? 'selected' : '' ?>>
                                                    <i class="bi bi-play-circle"></i> Đang tiến hành
                                                </option>
                                                <option value="completed" <?= (old('status', $manga['status'] ?? '') == 'completed') ? 'selected' : '' ?>>
                                                    <i class="bi bi-check-circle"></i> Đã hoàn thành
                                                </option>
                                                <option value="hiatus" <?= (old('status', $manga['status'] ?? '') == 'hiatus') ? 'selected' : '' ?>>
                                                    <i class="bi bi-pause-circle"></i> Tạm ngưng
                                                </option>
                                                <option value="dropped" <?= (old('status', $manga['status'] ?? '') == 'dropped') ? 'selected' : '' ?>>
                                                    <i class="bi bi-x-circle"></i> Đã dừng
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">
                                        <i class="bi bi-text-paragraph me-1"></i>
                                        Mô tả <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control" 
                                             id="description" 
                                             name="description" 
                                             rows="6" 
                                             placeholder="Nhập mô tả cho manga..."
                                             required><?= esc(old('description', $manga['description'] ?? '')) ?></textarea>
                                    <div class="form-text">
                                        <span id="charCount">0</span>/1000 ký tự
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">
                                        <i class="bi bi-tags me-1"></i>
                                        Thể loại <span class="text-danger">*</span>
                                    </label>
                                    <div class="form-text mb-2">Chọn ít nhất một thể loại</div>
                                    
                                    <?php 
                                    // Lấy danh sách ID của các thể loại đã chọn
                                    $selectedGenreIds = [];
                                    if (isset($manga['genres']) && !empty($manga['genres'])) {
                                        $selectedGenreIds = array_column($manga['genres'], 'genre_id');
                                    }
                                    
                                    // Nếu có old input từ form validation failed
                                    $oldGenres = old('genres');
                                    if ($oldGenres) {
                                        $selectedGenreIds = $oldGenres;
                                    }
                                    ?>
                                    
                                    <div class="row g-2">
                                        <?php foreach ($genres as $genre): ?>
                                            <div class="col-md-4 col-sm-6">
                                                <div class="form-check">
                                                    <input class="form-check-input" 
                                                           type="checkbox" 
                                                           name="genres[]" 
                                                           value="<?= $genre['id'] ?>" 
                                                           id="genre<?= $genre['id'] ?>"
                                                           <?= in_array($genre['id'], $selectedGenreIds) ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="genre<?= $genre['id'] ?>">
                                                        <span class="badge me-1" style="background-color: <?= $genre['color'] ?? '#007bff' ?>;">
                                                            <i class="bi bi-tag me-1"></i>
                                                        </span>
                                                        <?= esc($genre['name']) ?>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <span id="selectedCount">0</span> thể loại đã chọn
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Right column -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="cover_image" class="form-label">
                                        <i class="bi bi-image me-1"></i>
                                        Ảnh bìa
                                    </label>
                                    
                                    <?php if (!empty($manga['cover_image'])): ?>
                                        <div class="mb-3 text-center">
                                            <img src="<?= base_url($manga['cover_image']) ?>" 
                                                 alt="<?= esc($manga['title']) ?>"
                                                 class="img-thumbnail"
                                                 style="max-height: 300px; max-width: 100%;"
                                                 id="currentCover">
                                            <div class="mt-2">
                                                <small class="text-muted">Ảnh bìa hiện tại</small>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="mb-3 text-center">
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="height: 200px;">
                                                <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                            </div>
                                            <div class="mt-2">
                                                <small class="text-muted">Chưa có ảnh bìa</small>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <input type="file" 
                                           class="form-control" 
                                           id="cover_image" 
                                           name="cover_image"
                                           accept="image/*">
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Để trống nếu không muốn thay đổi ảnh bìa. 
                                        Chấp nhận: JPG, PNG, GIF (tối đa 4MB)
                                    </div>
                                    
                                    <!-- Preview new image -->
                                    <div id="imagePreview" class="mt-3" style="display: none;">
                                        <img id="previewImg" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">
                                        <div class="mt-2">
                                            <small class="text-success">Ảnh mới sẽ được cập nhật</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Thông tin metadata -->
                                <div class="card bg">
                                    <div class="card-header py-2">
                                        <h6 class="card-title mb-0">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Thông tin
                                        </h6>
                                    </div>
                                    <div class="card-body py-2">
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <small class="text-muted">ID:</small>
                                                <div class="fw-bold">#<?= $manga['id'] ?></div>
                                            </div>
                                            <div class="col-12">
                                                <small class="text-muted">Slug:</small>
                                                <div class="fw-bold"><?= esc($manga['slug'] ?? '') ?></div>
                                            </div>
                                            <div class="col-12">
                                                <small class="text-muted">Ngày tạo:</small>
                                                <div class="fw-bold">
                                                    <?= isset($manga['created_at']) ? date('d/m/Y H:i', strtotime($manga['created_at'])) : 'N/A' ?>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <small class="text-muted">Cập nhật cuối:</small>
                                                <div class="fw-bold">
                                                    <?= isset($manga['updated_at']) ? date('d/m/Y H:i', strtotime($manga['updated_at'])) : 'N/A' ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/manga/list') ?>" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Quay lại danh sách
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>
                                Cập nhật manga
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editMangaForm');
    const descriptionTextarea = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    const selectedCount = document.getElementById('selectedCount');
    const coverImageInput = document.getElementById('cover_image');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');
    
    // Character counter for description
    function updateCharCount() {
        const length = descriptionTextarea.value.length;
        charCount.textContent = length;
        
        if (length > 1000) {
            charCount.classList.add('text-danger');
            descriptionTextarea.classList.add('is-invalid');
        } else {
            charCount.classList.remove('text-danger');
            descriptionTextarea.classList.remove('is-invalid');
        }
    }
    
    // Update selected genres count
    function updateSelectedCount() {
        const checkedGenres = document.querySelectorAll('input[name="genres[]"]:checked');
        selectedCount.textContent = checkedGenres.length;
        
        if (checkedGenres.length === 0) {
            selectedCount.classList.add('text-danger');
        } else {
            selectedCount.classList.remove('text-danger');
        }
    }
    
    // Image preview
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            
            reader.readAsDataURL(input.files[0]);
        } else {
            imagePreview.style.display = 'none';
        }
    }
    
    // Event listeners
    descriptionTextarea.addEventListener('input', updateCharCount);
    
    document.querySelectorAll('input[name="genres[]"]').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    
    coverImageInput.addEventListener('change', function() {
        previewImage(this);
    });
    
    // Form validation
    form.addEventListener('submit', function(e) {
        const title = document.getElementById('title').value.trim();
        const description = descriptionTextarea.value.trim();
        const genres = document.querySelectorAll('input[name="genres[]"]:checked');
        
        let isValid = true;
        let errorMessage = '';
        
        if (title.length < 3) {
            isValid = false;
            errorMessage += '• Tiêu đề phải có ít nhất 3 ký tự\n';
        }
        
        if (description.length === 0) {
            isValid = false;
            errorMessage += '• Mô tả không được để trống\n';
        }
        
        if (description.length > 1000) {
            isValid = false;
            errorMessage += '• Mô tả không được vượt quá 1000 ký tự\n';
        }
        
        if (genres.length === 0) {
            isValid = false;
            errorMessage += '• Vui lòng chọn ít nhất một thể loại\n';
        }
        
        if (!isValid) {
            e.preventDefault();
            alert('Vui lòng kiểm tra lại:\n\n' + errorMessage);
            return false;
        }
    });
    
    // Initialize counters
    updateCharCount();
    updateSelectedCount();
    
    // Auto-generate slug from title
    document.getElementById('title').addEventListener('input', function() {
        // This could be enhanced to show preview slug if needed
    });
});
</script>
<?= $this->endSection() ?>