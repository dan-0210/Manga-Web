<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($chapter) ? 'Chỉnh sửa' : 'Thêm mới' ?> Chapter - <?= esc($manga['title']) ?></title>
    
    <link rel="stylesheet" href="<?= base_url('css/bootstraps/bootstrap.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css">
    <link rel="stylesheet" href="<?= base_url('css/admin/chapter/chapter-form.css') ?>">
</head>

<body>
    <div class="wrapper">
        <div class="main">
            <div class="container-fluid px-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2 class="mb-0"><?= isset($chapter) ? 'Chỉnh sửa' : 'Thêm mới' ?> Chapter</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('admin/manga/list') ?>">Manga</a></li>
                                <li class="breadcrumb-item">
                                    <a href="<?= base_url("admin/manga/{$manga['id']}/chapters") ?>">
                                        <?= esc($manga['title']) ?>
                                    </a>
                                </li>
                                <li class="breadcrumb-item active">
                                    <?= isset($chapter) ? 'Chỉnh sửa Chapter' : 'Thêm Chapter' ?>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if (session()->has('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i><?= session('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->has('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i><?= session('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Form Card -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="<?= isset($chapter) ? 
                            base_url("admin/manga/{$manga['id']}/chapter/update/{$chapter['id']}") : 
                            base_url("admin/manga/{$manga['id']}/chapter/save") ?>" 
                            method="POST" 
                            enctype="multipart/form-data"
                            id="chapterForm"
                            data-manga-id="<?= $manga['id'] ?>"
                            <?= isset($chapter) ? 'data-chapter-id="' . $chapter['id'] . '"' : '' ?>>
                            
                            <!-- Alert container for error messages -->
                            <div class="alert-container"></div>
                            
                            <!-- Loading overlay -->
                            <div class="loading-overlay d-none">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>

                            <!-- Hidden container for image inputs -->
                            <!-- SỬA Ở ĐÂY: Thêm hỗ trợ lưu trữ hình ảnh đã tồn tại -->
                            <div id="imageInputs">
                                <?php if (isset($chapter) && !empty($chapter['images'])): ?>
                                    <?php foreach ($chapter['images'] as $image): ?>
                                        <input type="hidden" name="images[]" value="<?= $image['image_url'] ?>" class="existing-image-input" data-id="<?= $image['id'] ?>">
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <!-- Chapter Info -->
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="chapter_number" class="form-label required">Số Chapter</label>
                                        <input type="number" 
                                               step="0.1" 
                                               class="form-control <?= session('errors.chapter_number') ? 'is-invalid' : '' ?>" 
                                               id="chapter_number" 
                                               name="chapter_number"
                                               value="<?= old('chapter_number', isset($chapter) ? $chapter['chapter_number'] : '') ?>"
                                               required>
                                        <?php if (session('errors.chapter_number')): ?>
                                            <div class="invalid-feedback"><?= session('errors.chapter_number') ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="title" class="form-label">Tiêu đề (không bắt buộc)</label>
                                        <input type="text" 
                                               class="form-control <?= session('errors.title') ? 'is-invalid' : '' ?>" 
                                               id="title" 
                                               name="title"
                                               value="<?= old('title', isset($chapter) ? $chapter['title'] : '') ?>">
                                        <?php if (session('errors.title')): ?>
                                            <div class="invalid-feedback"><?= session('errors.title') ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Chapter Images -->
                            <div class="mb-4">
                                <label class="form-label required">Ảnh Chapter</label>
                                <div class="dropzone" id="chapterImages">
                                    <div class="dz-message">
                                        <h5>Kéo thả ảnh vào đây hoặc click để chọn</h5>
                                        <p class="text-muted mb-0">Hỗ trợ: JPG, PNG, WebP. Tối đa: 2MB/ảnh</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Image Preview -->
                            <div class="image-preview mb-4">
                                <h6 class="mb-3">Ảnh đã tải lên</h6>
                                <div class="row" id="existingImages">
                                    <?php if (isset($chapter) && !empty($chapter['images'])): ?>
                                        <?php foreach ($chapter['images'] as $index => $image): ?>
                                            <div class="col-md-3 col-sm-6 preview-card" 
                                                 id="image-<?= $image['id'] ?>" 
                                                 data-order="<?= $index ?>"
                                                 data-image-url="<?= $image['image_url'] ?>">
                                                <div class="card">
                                                    <div class="position-relative">
                                                        <img src="<?= base_url($image['image_url']) ?>" 
                                                            class="card-img-top" 
                                                            alt="Page <?= $index + 1 ?>">
                                                        <div class="page-number">Trang <?= $index + 1 ?></div>
                                                        <div class="preview-actions">
                                                            <span class="drag-handle">
                                                                <i class="bi bi-grip-vertical"></i>
                                                            </span>
                                                            <button type="button" 
                                                                    class="btn btn-sm btn-danger delete-image"
                                                                    data-image-id="<?= $image['id'] ?>">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Publishing Options -->
                            <div class="mb-4">
                                <label class="form-label d-block">Trạng thái</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="status" 
                                           id="statusPublished" 
                                           value="published"
                                           <?= old('status', isset($chapter) ? $chapter['status'] : '') === 'published' ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="statusPublished">Đăng ngay</label>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i>
                                    <?= isset($chapter) ? 'Cập nhật' : 'Thêm mới' ?>
                                </button>
                                <a href="<?= base_url("admin/manga/{$manga['id']}/chapters") ?>" 
                                   class="btn btn-secondary">
                                    <i class="bi bi-x-circle me-1"></i>Hủy
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const base_url = '<?= rtrim(base_url(), '/') ?>/';
        const csrfToken = '<?= csrf_hash() ?>';
        const csrfName = '<?= csrf_token() ?>';
    </script>
    <!-- Scripts -->
    <script src="<?= base_url('js/bootstraps/bootstrap.min.js') ?>"></script>
    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="<?= base_url('js/admin/chapter/chapter-form.js') ?>"></script>
    
    <!-- Thêm script xử lý hình ảnh -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Khởi tạo Sortable cho existingImages
            const existingImagesContainer = document.getElementById('existingImages');
            if (existingImagesContainer) {
                const sortable = new Sortable(existingImagesContainer, {
                    handle: '.drag-handle',
                    animation: 150,
                    onEnd: function() {
                        updateImageOrder();
                    }
                });
            }
            
            // Cập nhật thứ tự hình ảnh khi kéo thả
            function updateImageOrder() {
                const cards = document.querySelectorAll('#existingImages .preview-card');
                const imageInputs = document.getElementById('imageInputs');
                
                // Xóa tất cả input ẩn cũ
                const oldInputs = document.querySelectorAll('.existing-image-input');
                oldInputs.forEach(input => input.remove());
                
                // Thêm input mới theo thứ tự đã sắp xếp
                cards.forEach((card, index) => {
                    card.setAttribute('data-order', index);
                    const pageNumber = card.querySelector('.page-number');
                    if (pageNumber) {
                        pageNumber.textContent = `Trang ${index + 1}`;
                    }
                    
                    // Tạo input ẩn mới
                    const imageUrl = card.getAttribute('data-image-url');
                    if (imageUrl) {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'images[]';
                        input.value = imageUrl;
                        input.className = 'existing-image-input';
                        input.setAttribute('data-id', card.id.replace('image-', ''));
                        imageInputs.appendChild(input);
                    }
                });
                
                // Gửi cập nhật thứ tự lên server (nếu cần)
                if (cards.length > 0) {
                    const orderData = {
                        order: Array.from(cards).map((card, index) => {
                            return {
                                id: card.id.replace('image-', ''),
                                order: index + 1
                            };
                        })
                    };
                    
                    // Gửi AJAX request để cập nhật thứ tự (nếu cần)
                    // ...
                }
            }
            
            // Xử lý xóa hình ảnh
           document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-image')) {
                    e.preventDefault();
                    
                    const button = e.target.closest('.delete-image');
                    const imageId = button.getAttribute('data-image-id');
                    const card = document.getElementById(`image-${imageId}`);
                    
                    console.log('Delete image clicked. Image ID:', imageId); // Debug
                    
                    if (!imageId) {
                        console.error('No image ID found');
                        return;
                    }
                    
                    if (confirm('Bạn có chắc chắn muốn xóa ảnh này?')) {
                        // Hiển thị loading
                        button.disabled = true;
                        button.innerHTML = '<i class="bi bi-spinner-border"></i>';
                        
                        console.log('Sending delete request to:', `${base_url}admin/manga/chapter/delete-image/${imageId}`); // Debug
                        
                        // ✅ SỬA FETCH REQUEST
                        fetch(`${base_url}admin/manga/chapter/delete-image/${imageId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': csrfToken
                            },
                            body: JSON.stringify({
                                [csrfName]: csrfToken
                            })
                        })
                        .then(response => {
                            console.log('Response status:', response.status); // Debug
                            return response.json();
                        })
                        .then(data => {
                            console.log('Response data:', data); // Debug
                            
                            if (data.success) {
                                // Xóa card khỏi giao diện
                                if (card) {
                                    card.remove();
                                    updateImageOrder(); // Cập nhật thứ tự sau khi xóa
                                    
                                    // Hiển thị thông báo thành công
                                    showAlert('success', 'Xóa ảnh thành công');
                                }
                            } else {
                                console.error('Delete failed:', data.message);
                                showAlert('danger', data.message || 'Có lỗi xảy ra khi xóa ảnh');
                                
                                // Khôi phục button
                                button.disabled = false;
                                button.innerHTML = '<i class="bi bi-trash"></i>';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showAlert('danger', 'Có lỗi xảy ra khi kết nối đến server');
                            
                            // Khôi phục button
                            button.disabled = false;
                            button.innerHTML = '<i class="bi bi-trash"></i>';
                        });
                    }
                }
            });
            
            // Xử lý gửi form
            const form = document.getElementById('chapterForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Đảm bảo cập nhật lại thứ tự ảnh trước khi gửi
                    updateImageOrder();
                    
                    // Kiểm tra xem có ít nhất một ảnh hay không
                    const images = document.querySelectorAll('input[name="images[]"]');
                    if (images.length === 0) {
                        alert('Vui lòng tải lên ít nhất một ảnh cho chapter');
                        return false;
                    }
                    
                    // Hiển thị loading overlay
                    const loadingOverlay = document.querySelector('.loading-overlay');
                    if (loadingOverlay) {
                        loadingOverlay.classList.remove('d-none');
                    }
                    
                    // Gửi form bằng AJAX
                    const formData = new FormData(form);
                    
                    fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Ẩn loading overlay
                        if (loadingOverlay) {
                            loadingOverlay.classList.add('d-none');
                        }
                        
                        if (data.success) {
                            // Chuyển hướng sau khi thành công
                            const mangaId = form.getAttribute('data-manga-id');
                            window.location.href = `${base_url}admin/manga/${mangaId}/chapters`;
                        } else {
                            // Hiển thị lỗi
                            const alertContainer = document.querySelector('.alert-container');
                            if (alertContainer) {
                                alertContainer.innerHTML = `
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="bi bi-exclamation-circle me-2"></i>${data.message}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                `;
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        // Ẩn loading overlay
                        if (loadingOverlay) {
                            loadingOverlay.classList.add('d-none');
                        }
                        
                        // Hiển thị lỗi
                        const alertContainer = document.querySelector('.alert-container');
                        if (alertContainer) {
                            alertContainer.innerHTML = `
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-circle me-2"></i>Có lỗi xảy ra, vui lòng thử lại sau
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            `;
                        }
                    });
                });
            }
            
            // Đảm bảo thứ tự ảnh được cập nhật ngay khi trang tải
            updateImageOrder();
        });
    </script>
</body>
</html>