<?php helper('auth'); ?>
<?= $this->extend('templates/main') ?>

<?= $this->section('title') ?>
Quản lý quảng cáo - Admin Panel
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Admin Navbar -->
    <?php if (hasAdminAccess()): ?>
        <?= $this->include('sections/admin_navbar') ?>
    <?php endif; ?>

    <div class="row mt-4">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">
                        <i class="bi bi-megaphone text-info"></i> 
                        Quản lý quảng cáo
                    </h2>
                    <p class="text-muted mt-1">Quản lý quảng cáo hiển thị ở sidebar trái và phải</p>
                </div>
                <div>
                    <a href="<?= base_url('admin/ads/create') ?>" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Thêm quảng cáo mới
                    </a>
                </div>
            </div>

            <!-- Success/Error Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0"><?= $stats['total'] ?></h4>
                                    <p class="mb-0">Tổng quảng cáo</p>
                                </div>
                                <i class="bi bi-megaphone fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0"><?= $stats['active'] ?></h4>
                                    <p class="mb-0">Đang hoạt động</p>
                                </div>
                                <i class="bi bi-check-circle fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0"><?= number_format($stats['total_clicks']) ?></h4>
                                    <p class="mb-0">Tổng clicks</p>
                                </div>
                                <i class="bi bi-mouse fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0"><?= number_format($stats['total_views']) ?></h4>
                                    <p class="mb-0">Tổng views</p>
                                </div>
                                <i class="bi bi-eye fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Vị trí</label>
                            <select class="form-control" name="position">
                                <option value="">Tất cả vị trí</option>
                                <option value="left_sidebar" <?= ($filter_position ?? '') === 'left_sidebar' ? 'selected' : '' ?>>
                                    📱 Sidebar Trái
                                </option>
                                <option value="right_sidebar" <?= ($filter_position ?? '') === 'right_sidebar' ? 'selected' : '' ?>>
                                    📱 Sidebar Phải
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Trạng thái</label>
                            <select class="form-control" name="status">
                                <option value="">Tất cả</option>
                                <option value="active" <?= ($filter_status ?? '') === 'active' ? 'selected' : '' ?>>
                                    ✅ Hoạt động
                                </option>
                                <option value="inactive" <?= ($filter_status ?? '') === 'inactive' ? 'selected' : '' ?>>
                                    ⏸️ Tạm dừng
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Lọc
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ads Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Danh sách quảng cáo</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="60">#</th>
                                    <th width="100">Hình ảnh</th>
                                    <th>Thông tin</th>
                                    <th width="120">Vị trí</th>
                                    <th width="100">Trạng thái</th>
                                    <th width="80">Thứ tự</th>
                                    <th width="100">Thống kê</th>
                                    <th width="200">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($ads)): ?>
                                    <?php foreach ($ads as $index => $ad): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <?php if ($ad['image_url']): ?>
                                                    <img src="<?= base_url($ad['image_url']) ?>" 
                                                         alt="Ad Image" class="img-thumbnail" 
                                                         style="width: 60px; height: 60px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 60px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong><?= esc($ad['title']) ?></strong>
                                                    <?php if ($ad['content']): ?>
                                                        <br><small class="text-muted"><?= esc(substr($ad['content'], 0, 50)) ?>...</small>
                                                    <?php endif; ?>
                                                    <?php if ($ad['link_url']): ?>
                                                        <br><small><a href="<?= base_url('ads/click/' . $ad['id']) ?>" target="_blank" class="text-info">
                                                            <i class="bi bi-link-45deg"></i> <?= esc(substr($ad['link_url'], 0, 30)) ?>...
                                                        </a></small>
                                                    <?php endif; ?>
                                                    <br><small class="text-muted">
                                                        <i class="bi bi-calendar"></i> <?= date('d/m/Y H:i', strtotime($ad['created_at'])) ?>
                                                    </small>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($ad['position'] === 'left_sidebar'): ?>
                                                    <span class="badge bg-primary">
                                                        <i class="bi bi-layout-sidebar"></i> Sidebar Trái
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-layout-sidebar-reverse"></i> Sidebar Phải
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($ad['status'] === 'active'): ?>
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i> Hoạt động
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">
                                                        <i class="bi bi-pause-circle"></i> Tạm dừng
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-info"><?= $ad['display_order'] ?></span>
                                            </td>
                                            <td>
                                                <small>
                                                    <div><i class="bi bi-eye text-info"></i> <?= number_format($ad['view_count']) ?></div>
                                                    <div><i class="bi bi-mouse text-success"></i> <?= number_format($ad['click_count']) ?></div>
                                                    <?php if ($ad['view_count'] > 0): ?>
                                                        <div><small class="text-muted">CTR: <?= round(($ad['click_count'] / $ad['view_count']) * 100, 2) ?>%</small></div>
                                                    <?php endif; ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="<?= base_url('admin/ads/edit/' . $ad['id']) ?>" 
                                                       class="btn btn-sm btn-outline-primary" title="Sửa">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    
                                                    <button type="button" class="btn btn-sm btn-outline-warning" 
                                                            onclick="toggleStatus(<?= $ad['id'] ?>)" title="Toggle Status">
                                                        <?php if ($ad['status'] === 'active'): ?>
                                                            <i class="bi bi-pause"></i>
                                                        <?php else: ?>
                                                            <i class="bi bi-play"></i>
                                                        <?php endif; ?>
                                                    </button>
                                                    
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteAd(<?= $ad['id'] ?>, '<?= esc($ad['title']) ?>')" title="Xóa">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-megaphone fs-1 d-block mb-3"></i>
                                                <h5>Chưa có quảng cáo nào</h5>
                                                <p>Hãy tạo quảng cáo đầu tiên để bắt đầu!</p>
                                                <a href="<?= base_url('admin/ads/create') ?>" class="btn btn-primary">
                                                    <i class="bi bi-plus-circle"></i> Thêm quảng cáo
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(adId) {
    if (confirm('Bạn có chắc muốn thay đổi trạng thái quảng cáo này?')) {
        fetch(`<?= base_url('admin/ads/toggle-status') ?>/${adId}`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Có lỗi xảy ra');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi kết nối đến server');
        });
    }
}

function deleteAd(adId, adTitle) {
    if (confirm(`Bạn có chắc muốn XÓA quảng cáo "${adTitle}"?\n\nHành động này không thể hoàn tác!`)) {
        fetch(`<?= base_url('admin/ads/delete') ?>/${adId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert(data.message || 'Có lỗi xảy ra khi xóa quảng cáo');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi kết nối đến server');
        });
    }
}
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.img-thumbnail {
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
}

.btn-group .btn {
    margin-right: 2px;
}

.badge {
    font-size: 0.75em;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.alert {
    border: none;
    border-radius: 0.5rem;
}
</style>
<?= $this->endSection() ?>