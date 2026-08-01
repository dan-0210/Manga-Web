<?= $this->extend('templates/admin') ?>

<?= $this->section('title') ?>
Quản lý Chapter - <?= esc($manga['title']) ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Quản lý Chapter - <?= esc($manga['title']) ?></h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/manga/list') ?>">Manga</a></li>
                    <li class="breadcrumb-item active">Chapters</li>
                </ol>
            </nav>
        </div>
        <a href="<?= base_url("admin/manga/{$manga['id']}/chapter/create") ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Thêm Chapter
        </a>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Chapter List -->
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col">
                    <i class="bi bi-list-ul me-1"></i> Danh sách Chapter
                </div>
                <div class="col-auto">
                    Tổng: <span class="badge bg-secondary"><?= count($chapters) ?></span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($chapters)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-journal-x display-1 text-muted"></i>
                    <p class="mt-3 text-muted">Chưa có chapter nào.</p>
                    <a href="<?= base_url("admin/manga/{$manga['id']}/chapter/create") ?>" 
                       class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Thêm Chapter đầu tiên
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table">
                            <tr>
                                <th>Chapter</th>
                                <th>Tiêu đề</th>
                                <th>Số trang</th>
                                <th>Lượt xem</th>
                                <th>Ngày tạo</th>
                                <th style="width: 120px">Thao tác</th>
                            </tr>
                        </thead>
                            <tbody>
                            <?php foreach ($chapters as $chapter): ?>
                            <tr>
                                <td>
                                    <strong>Chapter <?= number_format($chapter['chapter_number'], 1) ?></strong>
                                </td>
                                <td>
                                    <?php if (!empty($chapter['title'])): ?>
                                        <?= esc($chapter['title']) ?>
                                    <?php else: ?>
                                        <span class="text-muted fst-italic">Không có tiêu đề</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-images me-1"></i><?= $chapter['page_count'] ?? 0 ?> trang
                                    </span>
                                </td>
                                <td>
                                    <i class="bi bi-eye me-1"></i><?= number_format($chapter['views']) ?>
                                </td>
                                <td>
                                    <small><?= date('d/m/Y H:i', strtotime($chapter['created_at'])) ?></small>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <!-- Xem chapter -->
                                        <a href="<?= base_url("manga/{$manga['slug']}/chapter/{$chapter['chapter_number']}") ?>" 
                                           class="btn btn-outline-info"
                                           title="Xem chapter"
                                           target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <!-- Sửa chapter -->
                                        <a href="<?= base_url("admin/manga/{$manga['id']}/chapter/edit/{$chapter['id']}") ?>" 
                                           class="btn btn-outline-primary"
                                           title="Sửa chapter">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <!-- Xóa chapter -->
                                        <button type="button" 
                                                class="btn btn-outline-danger"
                                                onclick="confirmDelete(<?= $chapter['id'] ?>, <?= $chapter['chapter_number'] ?>)"
                                                title="Xóa chapter">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if (isset($pager)): ?>
                    <div class="mt-4 d-flex justify-content-center">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                    Xác nhận xóa Chapter
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Cảnh báo:</strong> Hành động này không thể hoàn tác!
                </div>
                <p class="mb-2">Bạn có chắc chắn muốn xóa:</p>
                <p class="mb-0"><strong>Chapter <span id="chapterNumber"></span></strong></p>
                <small class="text-muted">Tất cả ảnh và dữ liệu liên quan sẽ bị xóa vĩnh viễn.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Hủy
                </button>
                <form id="deleteForm" action="" method="POST" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Xóa Chapter
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function confirmDelete(id, number) {
        // Cập nhật thông tin trong modal
        document.getElementById('chapterNumber').textContent = number;
        document.getElementById('deleteForm').action = 
            `<?= base_url("admin/manga/{$manga['id']}/chapter/delete") ?>/${id}`;
        
        // Hiển thị modal
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
    }

    // Auto hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-warning)');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });

    // Confirm before leaving page if there are unsaved changes
    let hasUnsavedChanges = false;
    
    window.addEventListener('beforeunload', function(e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
</script>
<?= $this->endSection() ?>