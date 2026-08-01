<?= $this->extend('templates/admin') ?>

<?= $this->section('content') ?>
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Danh sách truyện</h2>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/manga/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Thêm truyện
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search and Filter Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="" method="GET" id="searchForm" class="row g-3 align-items-end">
                <!-- Search Input -->
                <div class="col-md-4">
                    <label class="form-label"><i class="bi bi-search me-1"></i>Tìm kiếm</label>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           value="<?= esc($search ?? '') ?>" 
                           placeholder="Tên truyện, tác giả...">
                </div>

                <!-- Status Filter -->
                <div class="col-md-2">
                    <label class="form-label"><i class="bi bi-flag me-1"></i>Trạng thái</label>
                    <select name="status" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="ongoing" <?= ($status ?? '') === 'ongoing' ? 'selected' : '' ?>>Đang tiến hành</option>
                        <option value="completed" <?= ($status ?? '') === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                        <option value="hiatus" <?= ($status ?? '') === 'hiatus' ? 'selected' : '' ?>>Tạm ngừng</option>
                    </select>
                </div>

                <!-- Genre Filter -->
                <div class="col-md-2">
                    <label class="form-label"><i class="bi bi-tags me-1"></i>Thể loại</label>
                    <select name="genre" class="form-select">
                        <option value="">Tất cả</option>
                        <?php foreach ($genres ?? [] as $genre): ?>
                            <option value="<?= $genre['id'] ?>" <?= ($selectedGenre ?? '') == $genre['id'] ? 'selected' : '' ?>>
                                <?= esc($genre['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Sort Order -->
                <div class="col-md-2">
                    <label class="form-label"><i class="bi bi-sort-alpha-down me-1"></i>Sắp xếp</label>
                    <select name="sort" class="form-select">
                        <option value="newest" <?= ($sort ?? '') === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                        <option value="oldest" <?= ($sort ?? '') === 'oldest' ? 'selected' : '' ?>>Cũ nhất</option>
                        <option value="title" <?= ($sort ?? '') === 'title' ? 'selected' : '' ?>>Theo tên</option>
                        <option value="views" <?= ($sort ?? '') === 'views' ? 'selected' : '' ?>>Lượt xem</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="col-md-2">
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Tìm kiếm
                        </button>
                        <button type="button" class="btn btn-outline-secondary" onclick="resetSearch()">
                            <i class="bi bi-x-circle me-1"></i> Xóa bộ lọc
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Manga List Card -->
    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col">
                    <i class="bi bi-list-ul me-1"></i> Danh sách truyện
                </div>
                <div class="col-auto">
                    Tổng: <span class="badge bg-secondary"><?= count($mangas) ?></span>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($mangas)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <p class="mt-3 text-muted">Không tìm thấy truyện nào.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table">
                            <tr>
                                <th style="width: 80px">Ảnh bìa</th>
                                <th>Tiêu đề</th>
                                <th>Tác giả</th>
                                <th>Thể loại</th>
                                <th>Thống kê</th>
                                <th>Trạng thái</th>
                                <th style="width: 180px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mangas as $manga): ?>
                                <tr>
                                    <td>
                                        <?php if ($manga['cover_image']): ?>
                                            <img src="<?= base_url($manga['cover_image']) ?>" 
                                                 alt="<?= esc($manga['title']) ?>"
                                                 class="img-thumbnail" 
                                                 style="height: 80px; width: 60px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                                 style="height: 80px; width: 60px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= esc($manga['title']) ?></div>
                                        <small class="text-muted"><?= esc($manga['slug']) ?></small>
                                    </td>
                                    <td>
                                        <?php if ($manga['author']): ?>
                                            <i class="bi bi-person me-1"></i><?= esc($manga['author']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Chưa cập nhật</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($manga['genres'])): ?>
                                            <div class="d-flex flex-wrap gap-1">
                                                <?php foreach ($manga['genres'] as $genre): ?>
                                                    <span class="badge bg-info">
                                                        <?= esc($genre['name']) ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted">Chưa phân loại</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="small">
                                            <div><i class="bi bi-eye me-1"></i><?= number_format($manga['views'] ?? 0) ?> lượt xem</div>
                                            <div><i class="bi bi-book me-1"></i><?= number_format($manga['chapter_count'] ?? 0) ?> chapter</div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClasses = [
                                            'ongoing' => 'bg-primary',
                                            'completed' => 'bg-success',
                                            'hiatus' => 'bg-warning text-dark'
                                        ];
                                        $statusLabels = [
                                            'ongoing' => 'Đang tiến hành',
                                            'completed' => 'Hoàn thành',
                                            'hiatus' => 'Tạm ngừng'
                                        ];
                                        $status = $manga['status'] ?? 'ongoing';
                                        ?>
                                        <span class="badge <?= $statusClasses[$status] ?>">
                                            <?= $statusLabels[$status] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?= base_url('manga/' . $manga['slug']) ?>" 
                                               class="btn btn-sm btn-outline-primary" 
                                               target="_blank"
                                               title="Xem">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/manga/' . $manga['id'] . '/chapters') ?>" 
                                               class="btn btn-sm btn-outline-info"
                                               title="Quản lý Chapter">
                                                <i class="bi bi-list-check"></i>
                                            </a>
                                            <a href="<?= base_url('admin/manga/edit/' . $manga['id']) ?>" 
                                               class="btn btn-sm btn-outline-warning"
                                               title="Sửa">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="confirmDelete(<?= $manga['id'] ?>, '<?= esc($manga['title']) ?>')"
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

                <!-- Pagination -->
                <?php if (isset($pager)): ?>
                    <div class="mt-4">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                    Xác nhận xóa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Bạn có chắc chắn muốn xóa manga "<strong id="mangaTitle"></strong>"?</p>
                <small class="text-danger">Lưu ý: Hành động này không thể hoàn tác.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Hủy
                </button>
                <form id="deleteForm" action="" method="post">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Xóa
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(id, title) {
    document.getElementById('mangaTitle').textContent = title;
    document.getElementById('deleteForm').action = `<?= base_url('admin/manga/delete/') ?>/${id}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function resetSearch() {
    window.location.href = '<?= current_url() ?>';
}

// Auto-submit form when select fields change
document.querySelectorAll('#searchForm select').forEach(select => {
    select.addEventListener('change', () => {
        document.getElementById('searchForm').submit();
    });
});
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>