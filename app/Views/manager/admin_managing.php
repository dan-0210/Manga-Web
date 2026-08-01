<?php

helper('auth'); 

function getUserAvatar($admin) {
    if (empty($admin['avatar'])) {
        return null;
    }
    
    $avatar = $admin['avatar'];
    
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

function avatarExists($admin) {
    if (empty($admin['avatar'])) {
        return false;
    }
    
    $avatar = $admin['avatar'];
    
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

function getUserInitials($name) {
    $words = explode(' ', trim($name));
    if (count($words) >= 2) {
        return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    }
    return strtoupper(substr($name, 0, 2));
}

function getAvatarColor($userId) {
    $colors = [
        '#007bff', '#6f42c1', '#e83e8c', '#dc3545', '#fd7e14',
        '#ffc107', '#28a745', '#20c997', '#17a2b8', '#6c757d'
    ];
    return $colors[$userId % count($colors)];
}

// ✅ SỬA: Permissions mapping theo AdminRoleModel
function getPermissionInfo($permKey) {
    $permissionMap = [
        'manage_users' => ['icon' => 'people', 'color' => 'secondary', 'title' => 'Quản lý người dùng'],
        'manage_admins' => ['icon' => 'shield', 'color' => 'danger', 'title' => 'Quản lý admin'],
        'manage_content' => ['icon' => 'file-earmark-text', 'color' => 'info', 'title' => 'Quản lý nội dung chung'],
        'manage_manga' => ['icon' => 'book', 'color' => 'primary', 'title' => 'Quản lý truyện'],
        'manage_chapters' => ['icon' => 'file-text', 'color' => 'info', 'title' => 'Quản lý chapter'],
        'manage_comments' => ['icon' => 'chat-dots', 'color' => 'success', 'title' => 'Quản lý bình luận'],
        'manage_ads' => ['icon' => 'megaphone', 'color' => 'warning', 'title' => 'Quản lý quảng cáo'],
        'manage_settings' => ['icon' => 'gear', 'color' => 'secondary', 'title' => 'Quản lý cài đặt'],
        'manage_roles' => ['icon' => 'shield-check', 'color' => 'warning', 'title' => 'Quản lý phân quyền'],
        'system_config' => ['icon' => 'gear-fill', 'color' => 'danger', 'title' => 'Cấu hình hệ thống']
    ];
    
    return $permissionMap[$permKey] ?? ['icon' => 'question', 'color' => 'muted', 'title' => $permKey];
}

// ✅ SỬA: Role system mới - Manager toàn quyền, Admin phân cấp
function getRoleInfo($admin) {
    // Kiểm tra role từ database trước
    if (!empty($admin['role_display'])) {
        $roleName = $admin['role_display'];
        $roleKey = $admin['role_name'] ?? 'admin';
    } else {
        // ✅ SỬA: Fallback logic mới
        if (isset($admin['is_manager']) && $admin['is_manager'] == 1) {
            $roleName = 'Manager';
            $roleKey = 'manager';
        } elseif (isset($admin['admin_type'])) {
            // Admin có phân loại cụ thể
            switch ($admin['admin_type']) {
                case 'ui_admin':
                    $roleName = 'UI Admin';
                    $roleKey = 'ui_admin';
                    break;
                case 'content_admin':
                    $roleName = 'Content Admin';
                    $roleKey = 'content_admin';
                    break;
                case 'moderator':
                    $roleName = 'Moderator';
                    $roleKey = 'moderator';
                    break;
                default:
                    $roleName = 'Admin';
                    $roleKey = 'admin';
            }
        } elseif (isset($admin['is_admin']) && $admin['is_admin'] == 1) {
            $roleName = 'Admin';
            $roleKey = 'admin';
        } else {
            $roleName = 'User';
            $roleKey = 'user';
        }
    }
    
    // ✅ SỬA: Role colors mới
    $roleColors = [
        'manager' => 'bg-danger text-white',        // Đỏ - Toàn quyền
        'ui_admin' => 'bg-info text-white',         // Xanh dương - UI
        'content_admin' => 'bg-primary text-white', // Xanh đậm - Content
        'moderator' => 'bg-warning text-dark',      // Vàng - Kiểm duyệt
        'admin' => 'bg-secondary text-white',       // Xám - Admin chung
        'user' => 'bg-light text-dark'              // Trắng - User
    ];
    
    $color = $roleColors[$roleKey] ?? 'bg-secondary text-white';
    
    return ['name' => $roleName, 'color' => $color, 'key' => $roleKey];
}

// ✅ THÊM: Function để lấy permissions theo AdminRoleModel
function getAdminPermissions($admin, $roles = []) {
    if (!empty($admin['role_id'])) {
        $role = null;
        foreach ($roles as $r) {
            if ($r['id'] == $admin['role_id']) {
                $role = $r;
                break;
            }
        }
        if ($role && !empty($role['permissions'])) {
            return json_decode($role['permissions'], true) ?: [];
        }
    }
    
    // Fallback: permissions trực tiếp từ admin
    if (!empty($admin['permissions'])) {
        return json_decode($admin['permissions'], true) ?: [];
    }
    
    // Fallback: permissions theo role type
    $roleInfo = getRoleInfo($admin);
    
    switch ($roleInfo['key']) {
        case 'manager':
            // Manager có tất cả quyền
            return ['manage_users', 'manage_admins', 'manage_content', 'manage_manga', 'manage_chapters', 'manage_comments', 'manage_ads', 'manage_settings', 'view_reports', 'manage_roles', 'system_config'];
            
        case 'ui_admin':
            // UI Admin chỉ về giao diện
            return ['manage_settings', 'system_config'];
            
        case 'content_admin':
            // Content Admin về nội dung
            return ['manage_content', 'manage_manga', 'manage_chapters'];
            
        case 'system_admin':
            // Moderator về kiểm duyệt
            return ['manage_users'];
            
        case 'admin':
        default:
            // Admin thường
            return ['manage_users'];
    }
}
?>

<?= $this->extend('templates/manager') ?>

<?= $this->section('title') ?>
Quản lý Admin - Manager Panel
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">
                        <i class="bi bi-people-fill text-warning"></i> 
                        Quản lý Admin
                    </h2>
                    <p class="text-muted mt-1">Quản lý tất cả tài khoản Admin trong hệ thống</p>
                </div>
                <div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                        <i class="bi bi-person-plus"></i> Thêm Admin mới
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

            <!-- ✅ Statistics Cards với role mới -->
            <div class="row mb-4">
                <div class="col-md-2">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0"><?= count($admins ?? []) ?></h4>
                                    <p class="mb-0 small">Tổng Admin</p>
                                </div>
                                <i class="bi bi-people fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4 class="mb-0">
                                        <?= count(array_filter($admins ?? [], function($admin) { 
                                            return $admin['status'] === 'active'; 
                                        })) ?>
                                    </h4>
                                    <p class="mb-0 small">Hoạt động</p>
                                </div>
                                <i class="bi bi-check-circle fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Tìm kiếm</label>
                            <input type="text" class="form-control" name="search" 
                                   value="<?= $search ?? '' ?>" placeholder="Tên, email...">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Trạng thái</label>
                            <select class="form-control" name="status">
                                <option value="">Tất cả</option>
                                <option value="active" <?= ($filter_status ?? '') === 'active' ? 'selected' : '' ?>>
                                    Hoạt động
                                </option>
                                <option value="inactive" <?= ($filter_status ?? '') === 'inactive' ? 'selected' : '' ?>>
                                    Tạm khóa
                                </option>
                                <option value="banned" <?= ($filter_status ?? '') === 'banned' ? 'selected' : '' ?>>
                                    Bị cấm
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Vai trò</label>
                            <select class="form-control" name="role">
                                <option value="">Tất cả</option>
                                <?php if (!empty($roles)): ?>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role['id'] ?>" <?= ($filter_role ?? '') == $role['id'] ? 'selected' : '' ?>>
                                            <?= esc($role['display_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sắp xếp</label>
                            <select class="form-control" name="sort">
                                <option value="name" <?= ($sort ?? '') === 'name' ? 'selected' : '' ?>>Tên A-Z</option>
                                <option value="created_at" <?= ($sort ?? '') === 'created_at' ? 'selected' : '' ?>>Mới nhất</option>
                                <option value="last_login" <?= ($sort ?? '') === 'last_login' ? 'selected' : '' ?>>Hoạt động gần đây</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Lọc
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Admin List Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Danh sách Admin</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="50">#</th>
                                    <th width="70">Avatar</th>
                                    <th width="200">Thông tin Admin</th>
                                    <th width="120">Vai trò</th>
                                    <th width="250">Quyền hạn</th>
                                    <th width="100">Trạng thái</th>
                                    <th width="120">Hoạt động cuối</th>
                                    <th width="100">Ngày tạo</th>
                                    <th width="150">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($admins)): ?>
                                    <?php foreach ($admins as $index => $admin): ?>
                                        <?php 
                                        $roleInfo = getRoleInfo($admin);
                                        ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <!-- ✅ Avatar với badge theo role -->
                                                <div class="avatar-container position-relative">
                                                    <?php if (avatarExists($admin)): ?>
                                                        <img src="<?= getUserAvatar($admin) ?>" 
                                                             alt="<?= esc($admin['name']) ?>"
                                                             class="rounded-circle user-avatar" 
                                                             width="40" height="40"
                                                             style="object-fit: cover; border: 2px solid #e9ecef;"
                                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                                        
                                                        <div class="user-avatar-fallback rounded-circle d-none align-items-center justify-content-center text-white fw-bold" 
                                                             style="width: 40px; height: 40px; font-size: 14px; background-color: <?= getAvatarColor($admin['id']) ?>; border: 2px solid #e9ecef;">
                                                            <?= getUserInitials($admin['name']) ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <div class="user-avatar-default rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" 
                                                             style="width: 40px; height: 40px; font-size: 14px; background-color: <?= getAvatarColor($admin['id']) ?>; border: 2px solid #e9ecef;">
                                                            <?= getUserInitials($admin['name']) ?>
                                                        </div>
                                                    <?php endif; ?>
                                                    
                                                    <!-- ✅ SỬA: Role badge theo hệ thống mới -->
                                                    <?php if ($roleInfo['key'] === 'manager'): ?>
                                                        <span class="position-absolute top-0 start-0 bg-danger rounded-circle border border-2 border-white d-flex align-items-center justify-content-center" 
                                                              title="Manager - Toàn quyền"
                                                              style="width: 16px; height: 16px; margin-left: -2px; margin-top: -2px;">
                                                            <i class="bi bi-crown-fill text-white" style="font-size: 8px;"></i>
                                                        </span>
                                                    <?php elseif ($roleInfo['key'] === 'ui_admin'): ?>
                                                        <span class="position-absolute top-0 start-0 bg-info rounded-circle border border-2 border-white d-flex align-items-center justify-content-center" 
                                                              title="UI Admin"
                                                              style="width: 16px; height: 16px; margin-left: -2px; margin-top: -2px;">
                                                            <i class="bi bi-palette-fill text-white" style="font-size: 8px;"></i>
                                                        </span>
                                                    <?php elseif ($roleInfo['key'] === 'content_admin'): ?>
                                                        <span class="position-absolute top-0 start-0 bg-primary rounded-circle border border-2 border-white d-flex align-items-center justify-content-center" 
                                                              title="Content Admin"
                                                              style="width: 16px; height: 16px; margin-left: -2px; margin-top: -2px;">
                                                            <i class="bi bi-book-fill text-white" style="font-size: 8px;"></i>
                                                        </span>
                                                    <?php elseif ($roleInfo['key'] === 'moderator'): ?>
                                                        <span class="position-absolute top-0 start-0 bg-warning rounded-circle border border-2 border-white d-flex align-items-center justify-content-center" 
                                                              title="Moderator"
                                                              style="width: 16px; height: 16px; margin-left: -2px; margin-top: -2px;">
                                                            <i class="bi bi-eye-slash-fill text-dark" style="font-size: 8px;"></i>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="position-absolute top-0 start-0 bg-secondary rounded-circle border border-2 border-white d-flex align-items-center justify-content-center" 
                                                              title="Admin"
                                                              style="width: 16px; height: 16px; margin-left: -2px; margin-top: -2px;">
                                                            <i class="bi bi-shield-fill text-white" style="font-size: 8px;"></i>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong><?= esc($admin['name']) ?></strong>
                                                    <br><small class="text-muted"><?= esc($admin['email']) ?></small>
                                                    <br><small class="badge badge-sm bg-info">ID: <?= $admin['id'] ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <!-- ✅ SỬA: Role badge mới -->
                                                <span class="badge <?= $roleInfo['color'] ?>">
                                                    <?php if ($roleInfo['key'] === 'manager'): ?>
                                                        <i class="bi bi-crown me-1"></i>
                                                    <?php elseif ($roleInfo['key'] === 'ui_admin'): ?>
                                                        <i class="bi bi-palette me-1"></i>
                                                    <?php elseif ($roleInfo['key'] === 'content_admin'): ?>
                                                        <i class="bi bi-book me-1"></i>
                                                    <?php elseif ($roleInfo['key'] === 'moderator'): ?>
                                                        <i class="bi bi-eye-slash me-1"></i>
                                                    <?php else: ?>
                                                        <i class="bi bi-shield me-1"></i>
                                                    <?php endif; ?>
                                                    <?= esc($roleInfo['name']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <!-- ✅ SỬA: Permissions theo AdminRoleModel -->
                                                <div class="permissions-grid">
                                                    <?php 
                                                    // ✅ Lấy permissions theo AdminRoleModel
                                                    $adminPermissions = getAdminPermissions($admin, $roles ?? []);
                                                    ?>
                                                    
                                                    <?php if (!empty($adminPermissions)): ?>
                                                        <?php $displayedPerms = array_slice($adminPermissions, 0, 5); // Chỉ hiện 5 cái đầu ?>
                                                        <?php foreach ($displayedPerms as $permKey): ?>
                                                            <?php $permInfo = getPermissionInfo($permKey); ?>
                                                            <span class="permission-badge" 
                                                                  title="<?= $permInfo['title'] ?>" 
                                                                  data-bs-toggle="tooltip">
                                                                <i class="bi bi-<?= $permInfo['icon'] ?> text-<?= $permInfo['color'] ?>"></i>
                                                            </span>
                                                        <?php endforeach; ?>
                                                        
                                                        <?php if (count($adminPermissions) > 5): ?>
                                                            <span class="permission-badge" 
                                                                  title="Và <?= count($adminPermissions) - 5 ?> quyền khác" 
                                                                  data-bs-toggle="tooltip">
                                                                <span class="text-muted small">+<?= count($adminPermissions) - 5 ?></span>
                                                            </span>
                                                        <?php endif; ?>
                                                        
                                                        <!-- ✅ THÊM: Show all permissions button -->
                                                        <?php if (count($adminPermissions) > 1): ?>
                                                            <div class="mt-1">
                                                                <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                                        onclick="showAllPermissions(<?= $admin['id'] ?>, <?= htmlspecialchars(json_encode($adminPermissions)) ?>)"
                                                                        title="Xem tất cả quyền">
                                                                    <i class="bi bi-list"></i> <?= count($adminPermissions) ?> quyền
                                                                </button>
                                                            </div>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <small class="text-muted">Không có quyền</small>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php 
                                                $statusClass = match($admin['status']) {
                                                    'active' => 'bg-success',
                                                    'inactive' => 'bg-warning',
                                                    'banned' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };
                                                $statusText = match($admin['status']) {
                                                    'active' => 'Hoạt động',
                                                    'inactive' => 'Tạm khóa',
                                                    'banned' => 'Bị cấm',
                                                    default => 'Không xác định'
                                                };
                                                ?>
                                                <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                                            </td>
                                            <td>
                                                <?php if ($admin['last_login']): ?>
                                                    <small><?= date('d/m/Y H:i', strtotime($admin['last_login'])) ?></small>
                                                <?php else: ?>
                                                    <small class="text-muted">Chưa đăng nhập</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <small><?= date('d/m/Y', strtotime($admin['created_at'])) ?></small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <!-- Edit Button -->
                                                    <button type="button" class="btn btn-sm btn-outline-primary" 
                                                            onclick="editAdmin(<?= $admin['id'] ?>)" title="Sửa">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    
                                                    <!-- Status Toggle -->
                                                    <?php if ($admin['status'] === 'active'): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-warning" 
                                                                onclick="toggleStatus(<?= $admin['id'] ?>, 'inactive')" title="Tạm khóa">
                                                            <i class="bi bi-pause"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-sm btn-outline-success" 
                                                                onclick="toggleStatus(<?= $admin['id'] ?>, 'active')" title="Kích hoạt">
                                                            <i class="bi bi-play"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Ban/Unban -->
                                                    <?php if ($admin['status'] !== 'banned'): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="banAdmin(<?= $admin['id'] ?>)" title="Cấm">
                                                            <i class="bi bi-x-circle"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-sm btn-outline-info" 
                                                                onclick="unbanAdmin(<?= $admin['id'] ?>)" title="Bỏ cấm">
                                                            <i class="bi bi-arrow-clockwise"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Delete Button - Chỉ Manager không được xóa -->
                                                    <?php if ($roleInfo['key'] !== 'manager'): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                                onclick="deleteAdmin(<?= $admin['id'] ?>, '<?= esc($admin['name']) ?>')" title="Xóa">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" 
                                                                disabled title="Không thể xóa Manager">
                                                            <i class="bi bi-shield-lock"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                Không có admin nào trong hệ thống
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Pagination -->
                <?php if (!empty($pager)): ?>
                    <div class="card-footer">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- ✅ THÊM: Permission Detail Modal -->
<div class="modal fade" id="permissionDetailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-shield-check"></i> Chi tiết quyền hạn
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="permissionDetailContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ✅ SỬA: Add Admin Modal với role options mới -->
<div class="modal fade" id="addAdminModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus"></i> Thêm Admin mới
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addAdminForm" action="<?= base_url('manager/admin-management/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tên hiển thị *</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Mật khẩu *</label>
                                <input type="password" class="form-control" name="password" required minlength="6">
                                <small class="form-text text-muted">Tối thiểu 6 ký tự</small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Vai trò *</label>
                                <select class="form-control" name="role_id" required id="roleSelect">
                                    <option value="">-- Chọn vai trò --</option>
                                    <?php if (!empty($roles)): ?>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['id'] ?>" data-permissions='<?= htmlspecialchars($role['permissions']) ?>'>
                                                <?= esc($role['display_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status">
                                    <option value="active">Hoạt động</option>
                                    <option value="inactive">Tạm khóa</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ✅ SỬA: Permission preview theo AdminRoleModel -->
                    <div class="mb-3">
                        <label class="form-label">Quyền hạn sẽ được cấp:</label>
                        <div id="permissionPreview" class="border rounded p-3 bg">
                            <small class="text-muted">Chọn vai trò để xem quyền hạn</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i> Tạo Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ✅ SỬA: Edit Admin Modal với role options mới -->
<div class="modal fade" id="editAdminModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-pencil"></i> Sửa thông tin Admin
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editAdminForm" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <input type="hidden" name="admin_id" id="edit_admin_id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tên hiển thị *</label>
                                <input type="text" class="form-control" name="name" id="edit_name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" id="edit_email" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Vai trò *</label>
                                <select class="form-control" name="role_id" id="edit_role_id" required>
                                    <option value="">-- Chọn vai trò --</option>
                                    <?php if (!empty($roles)): ?>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['id'] ?>" data-permissions='<?= htmlspecialchars($role['permissions']) ?>'>
                                                <?= esc($role['display_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" id="edit_status">
                                    <option value="active">Hoạt động</option>
                                    <option value="inactive">Tạm khóa</option>
                                    <option value="banned">Bị cấm</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
                        <input type="password" class="form-control" name="password" id="edit_password">
                    </div>
                    
                    <!-- Current permissions -->
                    <div class="mb-3">
                        <label class="form-label">Quyền hạn hiện tại:</label>
                        <div id="currentPermissions" class="border rounded p-3 bg">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg"></i> Cập nhật
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('styles') ?>
<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.btn-group .btn {
    margin-right: 2px;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.badge {
    font-size: 0.75em;
}

.text-muted {
    color: #6c757d !important;
}

.modal {
    z-index: 1060 !important;
}

.modal-backdrop {
    z-index: 1055 !important;
}

.permissions-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    align-items: center;
}

.permission-badge {
    display: inline-block;
    padding: 4px;
    border-radius: 4px;
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    min-width: 30px;
    text-align: center;
    transition: all 0.2s ease;
}

.permission-badge:hover {
    background: #e9ecef;
    transform: scale(1.1);
}

.permission-badge i {
    font-size: 14px;
}

.permission-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.permission-item {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 12px;
    border: 1px solid #bbdefb;
}

/* ✅ Avatar styling */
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

.badge-sm {
    font-size: 0.65rem;
    padding: 0.25em 0.4em;
}
</style>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const permissionNames = {
    'manage_users': 'Quản lý người dùng',
    'manage_admins': 'Quản lý admin',
    'manage_content': 'Quản lý nội dung chung',
    'manage_manga': 'Quản lý truyện',
    'manage_chapters': 'Quản lý chapter',
    'manage_comments': 'Quản lý bình luận',
    'manage_ads': 'Quản lý quảng cáo',
    'manage_settings': 'Quản lý cài đặt',
    'manage_roles': 'Quản lý phân quyền',
    'system_config': 'Cấu hình hệ thống'
};

// ✅ SỬA: JS helper for permission info theo AdminRoleModel
function getPermissionInfoJS(permKey) {
    const permissionMap = {
        'manage_users': {icon: 'people', color: 'secondary'},
        'manage_admins': {icon: 'shield', color: 'danger'},
        'manage_content': {icon: 'file-earmark-text', color: 'info'},
        'manage_manga': {icon: 'book', color: 'primary'},
        'manage_chapters': {icon: 'file-text', color: 'info'},
        'manage_comments': {icon: 'chat-dots', color: 'success'},
        'manage_ads': {icon: 'megaphone', color: 'warning'},
        'manage_settings': {icon: 'gear', color: 'secondary'},
        'view_reports': {icon: 'graph-up', color: 'dark'},
        'manage_roles': {icon: 'shield-check', color: 'warning'},
        'system_config': {icon: 'gear-fill', color: 'danger'}
    };
    
    return permissionMap[permKey] || {icon: 'question', color: 'muted'};
}

// ✅ THÊM: Show all permissions function
function showAllPermissions(adminId, permissions) {
    let html = '<div class="permission-list">';
    
    if (permissions && permissions.length > 0) {
        permissions.forEach(perm => {
            const permInfo = getPermissionInfoJS(perm);
            html += `<span class="permission-item">
                        <i class="bi bi-${permInfo.icon} text-${permInfo.color}"></i>
                        ${permissionNames[perm] || perm}
                     </span>`;
        });
    } else {
        html += '<p class="text-muted">Không có quyền nào</p>';
    }
    html += '</div>';
    
    document.getElementById('permissionDetailContent').innerHTML = html;
    new bootstrap.Modal(document.getElementById('permissionDetailModal')).show();
}

// ✅ SỬA: Role change handler for add modal
document.getElementById('roleSelect').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const permissions = selectedOption.getAttribute('data-permissions');
    
    if (permissions) {
        try {
            const permissionsArray = JSON.parse(permissions);
            let html = '<div class="permission-list">';
            
            if (permissionsArray.length > 0) {
                permissionsArray.forEach(perm => {
                    const permInfo = getPermissionInfoJS(perm);
                    html += `<span class="permission-item">
                                <i class="bi bi-${permInfo.icon} text-${permInfo.color}"></i>
                                ${permissionNames[perm] || perm}
                             </span>`;
                });
            } else {
                html += '<small class="text-muted">Không có quyền nào</small>';
            }
            html += '</div>';
            
            document.getElementById('permissionPreview').innerHTML = html;
        } catch (e) {
            document.getElementById('permissionPreview').innerHTML = '<small class="text-muted text-danger">Lỗi hiển thị quyền hạn</small>';
        }
    } else {
        document.getElementById('permissionPreview').innerHTML = '<small class="text-muted">Chọn vai trò để xem quyền hạn</small>';
    }
});

function editAdmin(adminId) {
    fetch(`<?= base_url('manager/admin-management/get') ?>/${adminId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success && data.admin) {
            const admin = data.admin;
            // Gán dữ liệu vào form
            document.getElementById('edit_admin_id').value = admin.id;
            document.getElementById('edit_name').value = admin.name || '';
            document.getElementById('edit_email').value = admin.email || '';
            document.getElementById('edit_status').value = admin.status || 'active';
            document.getElementById('edit_role_id').value = admin.role_id || '';

            // Reset password field
            document.getElementById('edit_password').value = '';

            // Cập nhật action cho form
            const editForm = document.getElementById('editAdminForm');
            editForm.action = `<?= base_url('manager/admin-management/update') ?>/${admin.id}`;

            // Hiển thị quyền hạn hiện tại
            showCurrentPermissions(admin.permissions || '[]', admin.role_id || '');

            // Hiện modal
            const modal = new bootstrap.Modal(document.getElementById('editAdminModal'));
            modal.show();
        } else {
            alert(data.message || 'Không thể tải thông tin admin');
        }
    })
    .catch(error => {
        console.error('Error fetching admin data:', error);
        alert('Có lỗi xảy ra khi tải thông tin admin: ' + error.message);
    });
}

// ✅ SỬA: Show current permissions function
function showCurrentPermissions(permissions, roleId = '') {
    let permissionsArray = [];
    
    try {
        // Thử parse permissions từ admin trước
        permissionsArray = JSON.parse(permissions || '[]');
    } catch (e) {
        permissionsArray = [];
    }
    
    // Nếu không có permissions từ admin, lấy từ role
    if (permissionsArray.length === 0 && roleId) {
        const roleSelect = document.getElementById('edit_role_id');
        const selectedOption = roleSelect.querySelector(`option[value="${roleId}"]`);
        if (selectedOption) {
            const rolePermissions = selectedOption.getAttribute('data-permissions');
            try {
                permissionsArray = JSON.parse(rolePermissions || '[]');
            } catch (e) {
                permissionsArray = [];
            }
        }
    }
    
    let html = '<div class="permission-list">';
    if (permissionsArray.length > 0) {
        permissionsArray.forEach(perm => {
            const permInfo = getPermissionInfoJS(perm);
            html += `<span class="permission-item">
                        <i class="bi bi-${permInfo.icon} text-${permInfo.color}"></i>
                        ${permissionNames[perm] || perm}
                     </span>`;
        });
    } else {
        html += '<small class="text-muted">Không có quyền nào</small>';
    }
    html += '</div>';
    
    document.getElementById('currentPermissions').innerHTML = html;
}

// ✅ Toggle Status
function toggleStatus(adminId, newStatus) {
    if (confirm(`Bạn có chắc muốn ${newStatus === 'active' ? 'kích hoạt' : 'tạm khóa'} admin này?`)) {
        fetch(`<?= base_url('manager/admin-management/toggle-status') ?>/${adminId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ status: newStatus })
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
            alert('Có lỗi xảy ra khi cập nhật trạng thái');
        });
    }
}

// Ban Admin
function banAdmin(adminId) {
    if (confirm('Bạn có chắc muốn cấm admin này? Admin sẽ không thể đăng nhập.')) {
        toggleStatus(adminId, 'banned');
    }
}

// Unban Admin
function unbanAdmin(adminId) {
    if (confirm('Bạn có chắc muốn bỏ cấm admin này?')) {
        toggleStatus(adminId, 'active');
    }
}

// Delete Admin
function deleteAdmin(adminId, adminName) {
    if (confirm(`Bạn có chắc muốn XÓA VĨNH VIỄN admin "${adminName}"?\n\nHành động này không thể hoàn tác!`)) {
        fetch(`<?= base_url('manager/admin-management/delete') ?>/${adminId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Xóa admin thành công!');
                location.reload();
            } else {
                alert(data.message || 'Có lỗi xảy ra khi xóa admin');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra khi xóa admin');
        });
    }
}

// Form validation cho add admin
document.getElementById('addAdminForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const password = form.querySelector('[name="password"]').value;
    if (password.length < 6) {
        alert('Mật khẩu phải có ít nhất 6 ký tự!');
        return false;
    }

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
            let oldAlert = document.getElementById('addAdminAlert');
            if (oldAlert) oldAlert.remove();
            if (data.success) {
                // Hiển thị alert thành công ngay trên modal
                const alert = document.createElement('div');
                alert.id = 'addAdminAlert';
                alert.className = 'alert alert-success alert-dismissible fade show mt-2';
                alert.role = 'alert';
                alert.innerHTML = `<i class="bi bi-check-circle me-2"></i>${data.message || 'Tạo admin thành công!'}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
                form.closest('.modal-content').prepend(alert);

                form.reset();
                setTimeout(() => {
                    location.reload();
                }, 500);
            } else {
                const alert = document.createElement('div');
                alert.id = 'addAdminAlert';
                alert.className = 'alert alert-danger alert-dismissible fade show mt-2';
                alert.role = 'alert';
                alert.innerHTML = `<i class="bi bi-exclamation-triangle me-2"></i>${data.message || 'Có lỗi xảy ra'}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
                form.closest('.modal-content').prepend(alert);
            }
        })
    .catch(error => {
        alert('Có lỗi xảy ra khi tạo admin');
        console.error(error);
    });
});

// Avatar error handling
document.addEventListener('DOMContentLoaded', function() {
    // Handle avatar load errors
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
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
<?= $this->endSection() ?>