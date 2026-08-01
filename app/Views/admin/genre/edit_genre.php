<?= $this->extend('templates/admin') ?>

<?= $this->section('title') ?>
<?= $title ?? 'Sửa thể loại' ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-pencil-square me-2"></i>
                        Sửa thể loại
                    </h4>
                    <a href="<?= base_url('admin/genre') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Quay lại
                    </a>
                </div>

                <div class="card-body">
                    <!-- Thông báo lỗi -->
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Có lỗi xảy ra:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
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

                    <!-- Form sửa thể loại -->
                    <form action="<?= base_url('admin/genre/update/' . $genre['id']) ?>" method="POST" id="editGenreForm">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        Tên thể loại <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control <?= session()->getFlashdata('errors')['name'] ?? '' ? 'is-invalid' : '' ?>" 
                                           id="name" 
                                           name="name" 
                                           value="<?= old('name') ?: esc($genre['name']) ?>" 
                                           required 
                                           maxlength="50">
                                    <div class="form-text">
                                        Tên thể loại từ 2-50 ký tự
                                    </div>
                                    <?php if (isset(session()->getFlashdata('errors')['name'])): ?>
                                        <div class="invalid-feedback">
                                            <?= session()->getFlashdata('errors')['name'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="slug" class="form-label">Slug</label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="slug" 
                                           value="<?= esc($genre['slug']) ?>" 
                                           readonly 
                                           disabled>
                                    <div class="form-text">
                                        Slug sẽ được tự động tạo từ tên thể loại
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Thông tin hiện tại -->
                        <div class="card bg">
                            <div class="card-body">
                                <h6 class="card-title">
                                    <i class="bi bi-info-circle text-info"></i>
                                    Thông tin hiện tại
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <strong>Ngày tạo:</strong><br>
                                            <?= date('d/m/Y H:i', strtotime($genre['created_at'])) ?>
                                        </small>
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <strong>Cập nhật lần cuối:</strong><br>
                                            <?= isset($genre['updated_at']) ? date('d/m/Y H:i', strtotime($genre['updated_at'])) : 'Chưa cập nhật' ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="<?= base_url('admin/genre') ?>" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i>
                                Hủy
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="bi bi-check-circle me-1"></i>
                                Cập nhật thể loại
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Thống kê thể loại -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-graph-up text-primary"></i>
                        Thống kê
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h4 class="text-primary mb-1" id="mangaCount">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </h4>
                                <small class="text-muted">Số truyện sử dụng</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h4 class="text-success mb-1">
                                    <?= strlen($genre['name']) ?>
                                </h4>
                                <small class="text-muted">Độ dài tên</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <h4 class="text-info mb-1">
                                    <?= strlen($genre['slug']) ?>
                                </h4>
                                <small class="text-muted">Độ dài slug</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.btn {
    border-radius: 6px;
}

.alert {
    border-radius: 8px;
}

.form-text {
    font-size: 0.875em;
}

#submitBtn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.border {
    transition: all 0.3s ease;
}

.border:hover {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    const form = document.getElementById('editGenreForm');
    const submitBtn = document.getElementById('submitBtn');

    // Auto-generate slug when typing name
    nameInput.addEventListener('input', function() {
        const name = this.value.toLowerCase()
            .replace(/[àáạảãâầấậẩẫăằắặẳẵ]/g, 'a')
            .replace(/[èéẹẻẽêềếệểễ]/g, 'e')
            .replace(/[ìíịỉĩ]/g, 'i')
            .replace(/[òóọỏõôồốộổỗơờớợởỡ]/g, 'o')
            .replace(/[ùúụủũưừứựửữ]/g, 'u')
            .replace(/[ỳýỵỷỹ]/g, 'y')
            .replace(/đ/g, 'd')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        
        slugInput.value = name;
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        const name = nameInput.value.trim();
        
        if (name.length < 2) {
            e.preventDefault();
            showAlert('danger', 'Tên thể loại phải có ít nhất 2 ký tự');
            nameInput.focus();
            return false;
        }
        
        if (name.length > 50) {
            e.preventDefault();
            showAlert('danger', 'Tên thể loại không được vượt quá 50 ký tự');
            nameInput.focus();
            return false;
        }

        // Disable submit button to prevent double submission
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang cập nhật...';
    });

    // Load manga count statistics
    loadMangaCount();

    function loadMangaCount() {
        fetch(`<?= base_url('admin/genre/getGenreStats') ?>`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    const genre = data.data.find(g => g.id == <?= $genre['id'] ?>);
                    document.getElementById('mangaCount').innerHTML = genre ? genre.manga_count : '0';
                } else {
                    document.getElementById('mangaCount').innerHTML = '?';
                }
            })
            .catch(error => {
                console.error('Error loading stats:', error);
                document.getElementById('mangaCount').innerHTML = '?';
            });
    }

    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="bi bi-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Insert alert at the top of card body
        const cardBody = document.querySelector('.card-body');
        cardBody.insertAdjacentHTML('afterbegin', alertHtml);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            const alert = cardBody.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }
});
</script>
<?= $this->endSection() ?>