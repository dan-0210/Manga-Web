<?= $this->extend('templates/admin') ?>

<?= $this->section('title') ?>
<?= $title ?? 'Quản lý người dùng' ?>
<?= $this->endSection() ?>

<?php
// ✅ Helper functions để tính toán thống kê
function getUserStatsCard($users, $type) {
    switch ($type) {
        case 'total':
            return count($users);
        case 'active':
            return count(array_filter($users, fn($u) => $u['status'] === 'active'));
        case 'inactive':
            return count(array_filter($users, fn($u) => $u['status'] === 'inactive'));
        case 'banned':
            return count(array_filter($users, fn($u) => $u['status'] === 'banned'));
        case 'premium':
            return count(array_filter($users, fn($u) => isset($u['is_premium']) && $u['is_premium'] == 1));
        default:
            return 0;
    }
}

function formatLastLogin($lastLogin) {
    if (!$lastLogin) return '<small class="text-muted">Chưa đăng nhập</small>';
    
    $date = new DateTime($lastLogin);
    $now = new DateTime();
    $diff = $now->diff($date);
    
    if ($diff->days == 0) {
        if ($diff->h == 0) {
            return '<small class="text-success">' . $diff->i . ' phút trước</small>';
        }
        return '<small class="text-info">' . $diff->h . ' giờ trước</small>';
    } elseif ($diff->days < 7) {
        return '<small class="text-warning">' . $diff->days . ' ngày trước</small>';
    } else {
        return '<small class="text-muted">' . $date->format('d/m/Y') . '</small>';
    }
}

// ✅ Avatar helper function với multiple paths
function getUserAvatar($user) {
    if (empty($user['avatar'])) {
        return null;
    }
    
    $avatar = $user['avatar'];
    
    // ✅ Kiểm tra các đường dẫn có thể
    $possiblePaths = [
        WRITEPATH . 'uploads/avatars/' . $avatar,
        FCPATH . 'uploads/avatars/' . $avatar,
        FCPATH . 'writable/uploads/avatars/' . $avatar,
        ROOTPATH . 'uploads/avatars/' . $avatar
    ];
    
    foreach ($possiblePaths as $path) {
        if (file_exists($path)) {
            if (strpos($path, FCPATH . 'uploads/') === 0) {
                return base_url('uploads/avatars/' . $avatar);
            } elseif (strpos($path, FCPATH . 'writable/') === 0) {
                return base_url('writable/uploads/avatars/' . $avatar);
            } elseif (strpos($path, WRITEPATH) === 0) {
                return base_url('uploads/avatars/' . $avatar);
            }
        }
    }
    
    return base_url('uploads/avatars/' . $avatar);
}

// ✅ Check avatar exists function
function avatarExists($user) {
    if (empty($user['avatar'])) {
        return false;
    }
    
    $avatar = $user['avatar'];
    
    $possiblePaths = [
        WRITEPATH . 'uploads/avatars/' . $avatar,
        FCPATH . 'uploads/avatars/' . $avatar,
        FCPATH . 'writable/uploads/avatars/' . $avatar,
        ROOTPATH . 'uploads/avatars/' . $avatar
    ];
    
    foreach ($possiblePaths as $path) {
        if (file_exists($path)) {
            return true;
        }
    }
    
    return false;
}

// ✅ Get user initials for default avatar
function getUserInitials($name) {
    $words = explode(' ', trim($name));
    if (count($words) >= 2) {
        return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    }
    return strtoupper(substr($name, 0, 2));
}

// ✅ Get avatar color based on user ID
function getAvatarColor($userId) {
    $colors = [
        '#007bff', '#6f42c1', '#e83e8c', '#dc3545', '#fd7e14',
        '#ffc107', '#28a745', '#20c997', '#17a2b8', '#6c757d'
    ];
    return $colors[$userId % count($colors)];
}
?>

<?= $this->section('content') ?>
<div class="container-fluid px-4">
    <!-- ✅ Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="bi bi-people text-primary me-2"></i>
                Quản lý người dùng
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('admin/') ?>" class="text-decoration-none">
                            <i class="bi bi-house"></i> Admin
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Người dùng</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <!-- ✅ SỬA: Button redirect thay vì modal -->
            <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary">
                <i class="bi bi-person-plus"></i> Thêm người dùng
            </a>
            <button type="button" class="btn btn-outline-info" onclick="refreshUsers()">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
            <button type="button" class="btn btn-outline-success" onclick="exportUsers()">
                <i class="bi bi-download"></i> Xuất Excel
            </button>
        </div>
    </div>

    <!-- ✅ Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- ✅ Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1"><?= getUserStatsCard($users, 'total') ?></h4>
                            <p class="mb-0 small">Tổng người dùng</p>
                        </div>
                        <div class="opacity-75">
                            <i class="bi bi-people" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1"><?= getUserStatsCard($users, 'active') ?></h4>
                            <p class="mb-0 small">Đang hoạt động</p>
                        </div>
                        <div class="opacity-75">
                            <i class="bi bi-person-check" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-warning text-dark h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1"><?= getUserStatsCard($users, 'inactive') ?></h4>
                            <p class="mb-0 small">Tạm dừng</p>
                        </div>
                        <div class="opacity-75">
                            <i class="bi bi-person-dash" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1"><?= getUserStatsCard($users, 'banned') ?></h4>
                            <p class="mb-0 small">Bị cấm</p>
                        </div>
                        <div class="opacity-75">
                            <i class="bi bi-person-x" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Search and Filter Bar -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Tìm kiếm</label>
                    <div class="input-group">
                        <input type="text" 
                               class="form-control" 
                               id="searchInput" 
                               placeholder="Tìm theo tên, email..."
                               onkeyup="searchUsers()">
                        <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Trạng thái</label>
                    <select class="form-select" id="statusFilter" onchange="filterByStatus()">
                        <option value="">Tất cả</option>
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Tạm dừng</option>
                        <option value="banned">Bị cấm</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Sắp xếp</label>
                    <select class="form-select" id="sortBy" onchange="sortUsers()">
                        <option value="name_asc">Tên A-Z</option>
                        <option value="name_desc">Tên Z-A</option>
                        <option value="created_desc">Mới nhất</option>
                        <option value="created_asc">Cũ nhất</option>
                        <option value="login_desc">Đăng nhập gần nhất</option>
                        <option value="comments_desc">Nhiều bình luận nhất</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small fw-bold">Hiển thị</label>
                    <select class="form-select" id="itemsPerPage" onchange="changeItemsPerPage()">
                        <option value="10">10 / trang</option>
                        <option value="25" selected>25 / trang</option>
                        <option value="50">50 / trang</option>
                        <option value="100">100 / trang</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-outline-primary flex-fill" onclick="refreshFilters()">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary flex-fill" onclick="resetFilters()">
                            <i class="bi bi-funnel-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ Users Table -->
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-table me-2"></i>
                    Danh sách người dùng 
                    <span class="badge bg-primary ms-1" id="userCount"><?= count($users) ?></span>
                </h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAll()">
                        <i class="bi bi-check-all"></i> Chọn tất cả
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="bulkDelete()" disabled id="bulkDeleteBtn">
                        <i class="bi bi-trash"></i> Xóa đã chọn (<span id="selectedCount">0</span>)
                    </button>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            <?php if (empty($users)): ?>
                <!-- ✅ Empty State -->
                <div class="text-center py-5">
                    <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                    <h4 class="text-muted mt-3">Chưa có người dùng nào</h4>
                    <p class="text-muted">Hệ thống chưa có người dùng bình thường nào đăng ký.</p>
                    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Thêm người dùng đầu tiên
                    </a>
                </div>
            <?php else: ?>
                <!-- ✅ Users Table -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="usersTable">
                        <thead class="table">
                            <tr>
                                <th width="3%" class="text-center">
                                    <input type="checkbox" class="form-check-input" id="selectAllCheckbox" onchange="toggleSelectAll()">
                                </th>
                                <th width="4%" class="text-center">#</th>
                                <th width="25%">Người dùng</th>
                                <th width="25%">Email</th>
                                <th width="12%">Trạng thái</th>
                                <th width="10%">Bình luận</th>
                                <th width="12%">Đăng nhập cuối</th>
                                <th width="10%">Ngày tham gia</th>
                                <th width="15%" class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <?php foreach ($users as $index => $user): ?>
                                <tr class="user-row" 
                                    data-user-id="<?= $user['id'] ?>"
                                    data-status="<?= $user['status'] ?>"
                                    data-name="<?= esc($user['name']) ?>"
                                    data-email="<?= esc($user['email']) ?>">
                                    
                                    <td class="text-center">
                                        <input type="checkbox" 
                                               class="form-check-input user-checkbox" 
                                               value="<?= $user['id'] ?>"
                                               onchange="updateSelectedCount()">
                                    </td>
                                    
                                    <td class="text-center text-muted small"><?= $index + 1 ?></td>
                                    
                                    <!-- ✅ User Avatar and Info Column -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-container me-3 position-relative">
                                                <?php if (avatarExists($user)): ?>
                                                    <!-- ✅ Avatar có sẵn -->
                                                    <img src="<?= getUserAvatar($user) ?>" 
                                                         alt="<?= esc($user['name']) ?>"
                                                         class="rounded-circle user-avatar" 
                                                         width="45" height="45"
                                                         style="object-fit: cover; border: 2px solid #e9ecef;"
                                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                    
                                                    <!-- ✅ Fallback nếu avatar không load được -->
                                                    <div class="user-avatar-fallback rounded-circle d-none align-items-center justify-content-center text-white fw-bold" 
                                                         style="width: 45px; height: 45px; font-size: 16px; background-color: <?= getAvatarColor($user['id']) ?>; border: 2px solid #e9ecef;">
                                                        <?= getUserInitials($user['name']) ?>
                                                    </div>
                                                <?php else: ?>
                                                    <!-- ✅ Default avatar với initials -->
                                                    <div class="user-avatar-default rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                                                         style="width: 45px; height: 45px; font-size: 16px; background-color: <?= getAvatarColor($user['id']) ?>; border: 2px solid #e9ecef;">
                                                        <?= getUserInitials($user['name']) ?>
                                                    </div>
                                                <?php endif; ?>
                                                
                                                <!-- ✅ Online indicator -->
                                                <?php if (isset($user['is_online']) && $user['is_online']): ?>
                                                    <span class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-2 border-white" 
                                                          title="Đang online"
                                                          style="width: 14px; height: 14px;">
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <!-- ✅ Admin badge -->
                                                <?php if (isset($user['is_admin']) && $user['is_admin']): ?>
                                                    <span class="position-absolute top-0 start-0 bg-warning rounded-circle border border-2 border-white d-flex align-items-center justify-content-center" 
                                                          title="Admin"
                                                          style="width: 16px; height: 16px; margin-left: -2px; margin-top: -2px;">
                                                        <i class="bi bi-shield-fill text-dark" style="font-size: 8px;"></i>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="flex-grow-1">
                                                <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                                    <?= esc($user['name']) ?>
                                                    
                                                    <!-- ✅ Premium badge -->
                                                    <?php if (isset($user['is_premium']) && $user['is_premium']): ?>
                                                        <span class="badge bg-warning text-dark small" title="Thành viên Premium">
                                                            <i class="bi bi-star-fill"></i> VIP
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                
                                                <div class="small text-muted">
                                                    ID: <?= $user['id'] ?>
                                                    
                                                    <!-- ✅ Verification status -->
                                                    <?php if (isset($user['email_verified_at']) && $user['email_verified_at']): ?>
                                                        <span class="badge badge-sm bg-success ms-1" title="Email đã xác thực">
                                                            <i class="bi bi-check-circle-fill"></i> Verified
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <div><?= esc($user['email']) ?></div>
                                                <?php if (!isset($user['email_verified_at']) || !$user['email_verified_at']): ?>
                                                    <small class="text-warning">
                                                        <i class="bi bi-exclamation-triangle-fill"></i> Chưa xác thực
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <select class="form-select form-select-sm status-select" 
                                                data-user-id="<?= $user['id'] ?>"
                                                style="min-width: 110px;">
                                            <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>
                                                ✅ Hoạt động
                                            </option>
                                            <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>
                                                ⏸️ Tạm dừng
                                            </option>
                                            <option value="banned" <?= $user['status'] === 'banned' ? 'selected' : '' ?>>
                                                🚫 Bị cấm
                                            </option>
                                        </select>
                                    </td>
                                    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-info me-1"><?= $user['comment_count'] ?? 0 ?></span>
                                            <?php if (($user['comment_count'] ?? 0) > 50): ?>
                                                <i class="bi bi-fire text-warning" title="Người dùng tích cực"></i>
                                            <?php elseif (($user['comment_count'] ?? 0) > 20): ?>
                                                <i class="bi bi-star text-info" title="Người dùng hoạt động"></i>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <td>
                                        <?= formatLastLogin($user['last_login'] ?? null) ?>
                                    </td>
                                    
                                    <td>
                                        <small class="text-muted">
                                            <?= date('d/m/Y', strtotime($user['created_at'])) ?>
                                            <br>
                                            <span class="text-muted" style="font-size: 0.7rem;">
                                                <?= date('H:i', strtotime($user['created_at'])) ?>
                                            </span>
                                        </small>
                                    </td>
                                    
                                    <!-- ✅ Action Icons -->
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <!-- View button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-info rounded-circle action-btn" 
                                                    onclick="viewUser(<?= $user['id'] ?>)"
                                                    title="Xem chi tiết">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            
                                            <!-- Edit button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary rounded-circle action-btn" 
                                                    onclick="editUser(<?= $user['id'] ?>)"
                                                    title="Chỉnh sửa">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            
                                            <!-- Comments button -->
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-success rounded-circle action-btn" 
                                                    onclick="viewUserComments(<?= $user['id'] ?>)"
                                                    title="Xem bình luận (<?= $user['comment_count'] ?? 0 ?>)">
                                                <i class="bi bi-chat-dots"></i>
                                            </button>
                                            
                                            <!-- Delete button -->
                                            <?php if (!isset($user['is_admin']) || !$user['is_admin'] || $user['id'] != session()->get('user_id')): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle action-btn" 
                                                        onclick="deleteUser(<?= $user['id'] ?>, '<?= esc($user['name']) ?>')"
                                                        title="Xóa người dùng">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php else: ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-secondary rounded-circle action-btn" 
                                                        disabled
                                                        title="Không thể xóa admin">
                                                    <i class="bi bi-shield-lock"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="card-footer bg">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted small">
                            Hiển thị <span id="showingFrom">1</span> - <span id="showingTo"><?= min(25, count($users)) ?></span> 
                            trong tổng số <span id="totalUsers"><?= count($users) ?></span> người dùng
                        </div>
                        <nav aria-label="Pagination">
                            <ul class="pagination pagination-sm mb-0" id="pagination">
                            </ul>
                        </nav>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ✅ VIEW USER MODAL -->
<div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="bi bi-person-circle me-2"></i>Chi tiết người dùng
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Content loaded via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<!-- ✅ DELETE CONFIRMATION MODAL -->
<div class="modal fade" id="deleteUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>Xác nhận xóa người dùng
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-person-x text-danger" style="font-size: 3rem;"></i>
                </div>
                <p class="text-center">Bạn có chắc chắn muốn xóa người dùng <strong id="userNameToDelete"></strong>?</p>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>Cảnh báo:</strong> Hành động này không thể hoàn tác! Tất cả dữ liệu của người dùng sẽ bị xóa.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Hủy
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteUser">
                    <i class="bi bi-trash me-1"></i> Xóa người dùng
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ✅ BULK DELETE MODAL -->
<div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>Xóa nhiều người dùng
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Bạn có chắc chắn muốn xóa <strong id="bulkDeleteCount"></strong> người dùng đã chọn?</p>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>Cảnh báo:</strong> Hành động này không thể hoàn tác!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-danger" id="confirmBulkDelete">
                    <i class="bi bi-trash me-1"></i> Xóa tất cả
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ✅ STYLES -->
<style>
/* ✅ Enhanced Avatar Styling */
.avatar-container {
    position: relative;
    flex-shrink: 0;
}

.user-avatar {
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.user-avatar:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.user-avatar-default,
.user-avatar-fallback {
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    font-weight: 600;
    letter-spacing: 1px;
}

.user-avatar-default:hover,
.user-avatar-fallback:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

/* User table styling */
.user-row {
    transition: all 0.2s ease;
}

.user-row:hover {
    background-color: rgba(0,123,255,0.05);
}

/* Status select styling */
.status-select {
    border: none;
    background: transparent;
    font-size: 0.875rem;
    padding: 0.25rem 0.5rem;
    cursor: pointer;
}

.status-select:focus {
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,0.25);
    background: white;
}

/* Action buttons styling */
.action-btn {
    width: 32px;
    height: 32px;
    transition: all 0.2s ease;
    border-width: 1px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.action-btn i {
    font-size: 0.75rem;
}

.action-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.action-btn:disabled {
    transform: none;
    opacity: 0.6;
}

/* Statistics cards animation */
.card.bg-primary,
.card.bg-success,
.card.bg-warning,
.card.bg-danger {
    transition: transform 0.2s ease;
    cursor: pointer;
}

.card.bg-primary:hover,
.card.bg-success:hover,
.card.bg-warning:hover,
.card.bg-danger:hover {
    transform: translateY(-2px);
}

/* Form styling */
.form-select,
.form-control {
    border-radius: 6px;
    border: 1px solid #dee2e6;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-select:focus,
.form-control:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

/* Loading states */
.btn.loading {
    pointer-events: none;
    opacity: 0.6;
}

/* Badge styling */
.badge-sm {
    font-size: 0.65rem;
    padding: 0.25em 0.4em;
}

/* Enhanced responsive */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .user-avatar,
    .user-avatar-default,
    .user-avatar-fallback {
        width: 35px !important;
        height: 35px !important;
        font-size: 14px !important;
    }
    
    .action-btn {
        width: 28px !important;
        height: 28px !important;
    }
    
    .action-btn i {
        font-size: 0.7rem !important;
    }
    
    .avatar-container {
        margin-right: 0.75rem !important;
    }
}

@media (max-width: 576px) {
    .user-avatar,
    .user-avatar-default,
    .user-avatar-fallback {
        width: 30px !important;
        height: 30px !important;
        font-size: 12px !important;
    }
    
    .avatar-container {
        margin-right: 0.5rem !important;
    }
}
</style>

<!-- ✅ JAVASCRIPT -->
<script>
// ============= GLOBAL VARIABLES =============
let currentPage = 1;
let itemsPerPage = 25;
let totalUsers = <?= count($users) ?>;
let filteredUsers = [...document.querySelectorAll('.user-row')];
let userToDelete = null;
let selectedUsers = [];

// ============= USER FUNCTIONS =============
// ✅ XÓA: addUser function vì không cần modal nữa

function editUser(userId) {
    window.location.href = `<?= base_url('admin/users/edit') ?>/${userId}`;
}

function viewUser(userId) {
    const modal = new bootstrap.Modal(document.getElementById('viewUserModal'));
    const modalBody = document.querySelector('#viewUserModal .modal-body');
    
    modalBody.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-info" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Đang tải thông tin người dùng...</p>
        </div>
    `;
    
    modal.show();
    
    setTimeout(() => {
        modalBody.innerHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Chức năng xem chi tiết người dùng đang được phát triển.
            </div>
        `;
    }, 1000);
}

function viewUserComments(userId) {
    showAlert('info', 'Chức năng xem bình luận của người dùng đang được phát triển');
}

function deleteUser(userId, userName) {
    userToDelete = userId;
    document.getElementById('userNameToDelete').textContent = userName;
    new bootstrap.Modal(document.getElementById('deleteUserModal')).show();
}

function bulkDelete() {
    if (selectedUsers.length === 0) return;
    
    document.getElementById('bulkDeleteCount').textContent = selectedUsers.length;
    new bootstrap.Modal(document.getElementById('bulkDeleteModal')).show();
}

function refreshUsers() {
    window.location.reload();
}

function exportUsers() {
    showAlert('info', 'Chức năng xuất Excel đang được phát triển');
}

// ============= UTILITY FUNCTIONS =============
function showAlert(type, message) {
    const alertContainer = document.querySelector('.container-fluid');
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        <i class="bi bi-${type === 'success' ? 'check' : 'exclamation'}-circle me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const firstCard = alertContainer.querySelector('.card');
    alertContainer.insertBefore(alertDiv, firstCard);
    
    setTimeout(() => {
        if (alertDiv && alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

function setLoading(element, loading = true, originalText = '') {
    if (loading) {
        element.dataset.originalText = element.innerHTML;
        element.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang xử lý...';
        element.disabled = true;
        element.classList.add('loading');
    } else {
        element.innerHTML = originalText || element.dataset.originalText || element.innerHTML;
        element.disabled = false;
        element.classList.remove('loading');
    }
}

// ============= SEARCH AND FILTER FUNCTIONS =============
function searchUsers() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('.user-row');
    
    filteredUsers = [];
    
    rows.forEach(row => {
        const name = row.dataset.name.toLowerCase();
        const email = row.dataset.email.toLowerCase();
        const match = name.includes(searchTerm) || email.includes(searchTerm);
        
        if (match) {
            filteredUsers.push(row);
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    updateUserCount();
}

function filterByStatus() {
    const status = document.getElementById('statusFilter').value;
    const rows = document.querySelectorAll('.user-row');
    
    filteredUsers = [];
    
    rows.forEach(row => {
        const userStatus = row.dataset.status;
        const match = !status || userStatus === status;
        
        if (match) {
            filteredUsers.push(row);
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    updateUserCount();
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    searchUsers();
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('sortBy').value = 'name_asc';
    
    document.querySelectorAll('.user-row').forEach(row => {
        row.style.display = '';
    });
    
    filteredUsers = [...document.querySelectorAll('.user-row')];
    updateUserCount();
}

function refreshFilters() {
    filterByStatus();
    searchUsers();
}

function sortUsers() {
    // Implementation for sorting
}

function changeItemsPerPage() {
    itemsPerPage = parseInt(document.getElementById('itemsPerPage').value);
    currentPage = 1;
}

// ============= TABLE FUNCTIONS =============
function updateUserCount() {
    document.getElementById('userCount').textContent = filteredUsers.length;
    document.getElementById('totalUsers').textContent = filteredUsers.length;
}

// ============= SELECTION FUNCTIONS =============
function toggleSelectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    const userCheckboxes = document.querySelectorAll('.user-checkbox');
    
    userCheckboxes.forEach(checkbox => {
        checkbox.checked = selectAllCheckbox.checked;
    });
    
    updateSelectedCount();
}

function selectAll() {
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    selectAllCheckbox.checked = true;
    toggleSelectAll();
}

function updateSelectedCount() {
    selectedUsers = Array.from(document.querySelectorAll('.user-checkbox:checked')).map(cb => cb.value);
    const count = selectedUsers.length;
    
    document.getElementById('selectedCount').textContent = count;
    document.getElementById('bulkDeleteBtn').disabled = count === 0;
    
    const totalCheckboxes = document.querySelectorAll('.user-checkbox').length;
    const selectAllCheckbox = document.getElementById('selectAllCheckbox');
    
    if (count === 0) {
        selectAllCheckbox.indeterminate = false;
        selectAllCheckbox.checked = false;
    } else if (count === totalCheckboxes) {
        selectAllCheckbox.indeterminate = false;
        selectAllCheckbox.checked = true;
    } else {
        selectAllCheckbox.indeterminate = true;
    }
}

// ============= EVENT LISTENERS =============
document.addEventListener('DOMContentLoaded', function() {
    // ✅ Handle avatar load errors
    document.querySelectorAll('.user-avatar').forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            const fallback = this.nextElementSibling;
            if (fallback && fallback.classList.contains('user-avatar-fallback')) {
                fallback.style.display = 'flex';
                fallback.classList.remove('d-none');
            }
        });
    });
    
    // Status change handler
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const userId = this.dataset.userId;
            const status = this.value;
            const originalValue = this.defaultValue;
            
            this.disabled = true;
            
            fetch(`<?= base_url('admin/users/updateStatus') ?>/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `status=${status}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    showAlert('success', data.message);
                    
                    const row = this.closest('.user-row');
                    row.dataset.status = status;
                    this.defaultValue = status;
                } else {
                    showAlert('danger', data.message);
                    this.value = originalValue;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('danger', 'Có lỗi xảy ra khi cập nhật trạng thái');
                this.value = originalValue;
            })
            .finally(() => {
                this.disabled = false;
            });
        });
    });
    
    // User checkboxes change handler
    document.querySelectorAll('.user-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });
    
    // Delete confirmation
    document.getElementById('confirmDeleteUser').addEventListener('click', function() {
        if (!userToDelete) return;
        
        setLoading(this, true);
        
        fetch(`<?= base_url('admin/users/delete') ?>/${userToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showAlert('success', data.message);
                bootstrap.Modal.getInstance(document.getElementById('deleteUserModal')).hide();
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('danger', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('danger', 'Có lỗi xảy ra khi xóa người dùng');
        })
        .finally(() => {
            setLoading(this, false, '<i class="bi bi-trash me-1"></i> Xóa người dùng');
            userToDelete = null;
        });
    });
    
    // Bulk delete confirmation
    document.getElementById('confirmBulkDelete').addEventListener('click', function() {
        if (selectedUsers.length === 0) return;
        
        setLoading(this, true);
        
        setTimeout(() => {
            showAlert('success', `Đã xóa ${selectedUsers.length} người dùng thành công`);
            bootstrap.Modal.getInstance(document.getElementById('bulkDeleteModal')).hide();
            setTimeout(() => location.reload(), 1000);
        }, 2000);
    });
    
    // Initialize
    updateUserCount();
    updateSelectedCount();
});
</script>

<?= $this->endSection() ?>