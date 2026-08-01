<?= $this->extend('templates/admin') ?>

<?= $this->section('title') ?>
<?= $title ?? 'Quản lý thể loại' ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-tags me-2"></i>
                        Quản lý thể loại
                    </h4>
                    <a href="<?= base_url('admin/genre/create') ?>" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Thêm thể loại mới
                    </a>
                </div>

                <div class="card-body">
                    <!-- Thông báo -->
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle me-2"></i>
                            <?= session()->getFlashdata('success') ?>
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

                    <!-- Bảng thể loại -->
                    <?php if (empty($genres)): ?>
                        <div class="text-center py-5">
                            <i class="bi bi-inbox display-1 text-muted"></i>
                            <h4 class="text-muted mt-3">Chưa có thể loại nào</h4>
                            <p class="text-muted">Hãy tạo thể loại đầu tiên để bắt đầu.</p>
                            <a href="<?= base_url('admin/genre/create') ?>" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i>
                                Thêm thể loại đầu tiên
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="20%">Tên thể loại</th>
                                        <th width="20%">Slug</th>
                                        <th width="10%">Số truyện</th>
                                        <th width="10%">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($genres as $index => $genre): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <strong><?= esc($genre['name']) ?></strong>
                                            </td>
                                            <td>
                                                <code><?= esc($genre['slug']) ?></code>
                                            </td>
                                            <td>
                                                <span class="badge bg-info genre-count" data-genre-id="<?= $genre['id'] ?>">
                                                    <i class="bi bi-book me-1"></i>
                                                    <span class="count-text">--</span>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="<?= base_url('admin/genre/edit/' . $genre['id']) ?>" 
                                                       class="btn btn-outline-primary" 
                                                       title="Sửa">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger delete-genre" 
                                                            data-id="<?= $genre['id'] ?>"
                                                            data-name="<?= esc($genre['name']) ?>"
                                                            title="Xóa">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal xác nhận xóa -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận xóa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa thể loại <strong id="genreName"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Hành động này không thể hoàn tác!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Xóa</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?php $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let genreIdToDelete = null;
    
    // Load genre statistics
    loadGenreStats();
    
    // Xử lý nút xóa
    document.querySelectorAll('.delete-genre').forEach(button => {
        button.addEventListener('click', function() {
            genreIdToDelete = this.dataset.id;
            const genreName = this.dataset.name;
            
            console.log('Delete button clicked - ID:', genreIdToDelete, 'Name:', genreName); // DEBUG
            
            document.getElementById('genreName').textContent = genreName;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        });
    });
    
    // Xác nhận xóa
    document.getElementById('confirmDelete').addEventListener('click', function() {
        if (!genreIdToDelete) {
            console.error('No genre ID to delete');
            return;
        }
        
        console.log('Confirming delete for genre ID:', genreIdToDelete); // DEBUG
        
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xóa...';
        
        const deleteUrl = '<?= base_url("admin/genre/delete") ?>/' + genreIdToDelete;
        console.log('Delete URL:', deleteUrl); // DEBUG
        
        fetch(deleteUrl, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            console.log('Response status:', response.status); // DEBUG
            console.log('Response headers:', response.headers); // DEBUG
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data); // DEBUG
            
            if (data.status === 'success') {
                showAlert('success', data.message);
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showAlert('danger', data.message || 'Có lỗi xảy ra khi xóa thể loại');
            }
        })
        .catch(error => {
            console.error('Fetch error:', error); // DEBUG
            showAlert('danger', 'Có lỗi xảy ra: ' + error.message);
        })
        .finally(() => {
            // Đóng modal
            const modalElement = document.getElementById('deleteModal');
            const modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (modalInstance) {
                modalInstance.hide();
            }
            
            // Reset button
            this.disabled = false;
            this.innerHTML = 'Xóa';
            genreIdToDelete = null;
        });
    });
    
    function loadGenreStats() {
        fetch('<?= base_url("admin/genre/getGenreStats") ?>')
        .then(response => {
            console.log('Stats response status:', response.status); // DEBUG
            
            if (!response.ok) {
                throw new Error('Failed to load stats');
            }
            return response.json();
        })
        .then(data => {
            console.log('Stats data:', data); // DEBUG
            
            if (data.status === 'success' && data.data) {
                data.data.forEach(genre => {
                    const countElement = document.querySelector(`[data-genre-id="${genre.id}"] .count-text`);
                    if (countElement) {
                        countElement.textContent = genre.manga_count || '0';
                        
                        // Đổi màu badge theo số lượng
                        const badge = countElement.closest('.badge');
                        if (badge) {
                            badge.className = `badge ${genre.manga_count > 0 ? 'bg-primary' : 'bg-secondary'}`;
                        }
                    }
                });
            }
        })
        .catch(error => {
            console.error('Error loading stats:', error);
            // Set default values
            document.querySelectorAll('.count-text').forEach(el => {
                el.textContent = '0';
            });
        });
    }
    
    function showAlert(type, message) {
        // Remove existing alerts
        document.querySelectorAll('.alert').forEach(alert => {
            if (alert.classList.contains('alert-success') || alert.classList.contains('alert-danger')) {
                alert.remove();
            }
        });
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const cardBody = document.querySelector('.card-body');
        if (cardBody) {
            cardBody.insertBefore(alertDiv, cardBody.firstChild);
        }
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alertDiv && alertDiv.parentNode) {
                const alert = new bootstrap.Alert(alertDiv);
                alert.close();
            }
        }, 5000);
    }
});
</script>
<?= $this->endSection() ?>