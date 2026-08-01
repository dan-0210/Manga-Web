<?= $this->extend('templates/manager') ?>

<?= $this->section('title') ?>
Quản lý phân quyền
<?= $this->endSection() ?>

<?php
function getRoleIcon($roleName) {
    $icons = [
        'super_admin' => '<i class="bi bi-shield-fill-exclamation text-danger"></i>',
        'manager' => '<i class="bi bi-person-gear text-danger"></i>',
        'admin' => '<i class="bi bi-shield-fill text-primary"></i>',
        'content_admin' => '<i class="bi bi-file-text text-success"></i>',
        'ui_admin' => '<i class="bi bi-palette text-info"></i>',
        'system_admin' => '<i class="bi bi-server text-warning"></i>',
        'moderator' => '<i class="bi bi-person-badge text-secondary"></i>',
    ];
    return $icons[$roleName] ?? '<i class="bi bi-person text-muted"></i>';
}

function getRoleBadge($roleName) {
    $badges = [
        'super_admin' => '<span class="badge bg-danger">Super Admin</span>',
        'manager' => '<span class="badge bg-danger">Manager</span>',
        'admin' => '<span class="badge bg-primary">Admin</span>',
        'content_admin' => '<span class="badge bg-success">Content</span>',
        'ui_admin' => '<span class="badge bg-info">UI/UX</span>',
        'system_admin' => '<span class="badge bg-warning text-dark">System</span>',
        'moderator' => '<span class="badge bg-secondary">Moderator</span>',
    ];
    return $badges[$roleName] ?? '<span class="badge bg-light text-dark">User</span>';
}

function getPermissionIcon($permission) {
    $icons = [
        'manage_content' => '<i class="bi bi-file-text text-success"></i>',
        'manage_manga' => '<i class="bi bi-book text-primary"></i>',
        'manage_chapters' => '<i class="bi bi-collection text-info"></i>',
        'manage_genres' => '<i class="bi bi-tags text-warning"></i>',
        'manage_comments' => '<i class="bi bi-chat-dots text-secondary"></i>',
        'manage_ads' => '<i class="bi bi-badge-ad text-danger"></i>',
        'manage_settings' => '<i class="bi bi-gear text-dark"></i>',
        'manage_users' => '<i class="bi bi-people text-primary"></i>',
        'manage_roles' => '<i class="bi bi-shield-check text-warning"></i>',
        'view_reports' => '<i class="bi bi-graph-up text-info"></i>',
        'system_config' => '<i class="bi bi-cpu text-danger"></i>',
        'view_dashboard' => '<i class="bi bi-speedometer2 text-success"></i>',
    ];
    return $icons[$permission] ?? '<i class="bi bi-check-circle text-success"></i>';
}

// ✅ SỬA: Get real user count từ database
function getUserCountByRole($roleId) {
    try {
        $userModel = new \App\Models\UserModel();
        return $userModel->where('role_id', $roleId)->countAllResults();
    } catch (\Exception $e) {
        return 0;
    }
}

function isProtectedRole($roleName) {
    return in_array($roleName, ['super_admin', 'manager']);
}
?>

<?= $this->section('content') ?>
<div class="container-fluid px-4">
    <!-- ✅ Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">
                <i class="bi bi-shield-check text-primary me-2"></i>
                Quản lý phân quyền
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('manager/') ?>" class="text-decoration-none">
                            <i class="bi bi-house"></i> Manager
                        </a>
                    </li>
                    <li class="breadcrumb-item active">Phân quyền</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-info" onclick="refreshRoles()">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                <i class="bi bi-plus-circle me-1"></i> Tạo vai trò mới
            </button>
        </div>
    </div>

    <!-- ✅ Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?= count($roles) ?></h4>
                            <small>Tổng vai trò</small>
                        </div>
                        <i class="bi bi-shield-check" style="font-size: 2rem; opacity: 0.6;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?= count($permissions) ?></h4>
                            <small>Tổng quyền hạn</small>
                        </div>
                        <i class="bi bi-key" style="font-size: 2rem; opacity: 0.6;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <?php
                            $totalAdmins = 0;
                            foreach ($roles as $role) {
                                $totalAdmins += getUserCountByRole($role['id']);
                            }
                            ?>
                            <h4 class="mb-0"><?= $totalAdmins ?></h4>
                            <small>Admin đang hoạt động</small>
                        </div>
                        <i class="bi bi-people" style="font-size: 2rem; opacity: 0.6;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <?php
                            $protectedCount = 0;
                            foreach ($roles as $role) {
                                if (isProtectedRole($role['name'])) $protectedCount++;
                            }
                            ?>
                            <h4 class="mb-0"><?= $protectedCount ?></h4>
                            <small>Vai trò được bảo vệ</small>
                        </div>
                        <i class="bi bi-shield-lock" style="font-size: 2rem; opacity: 0.6;"></i>
                    </div>
                </div>
            </div>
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
            <i class="bi bi-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            <strong>Có lỗi xảy ra:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- ✅ Roles Grid -->
    <div class="row g-4">
        <?php foreach ($roles as $role): ?>
            <?php
            $userCount = getUserCountByRole($role['id']);
            $rolePermissions = json_decode($role['permissions'] ?? '[]', true);
            $isProtected = isProtectedRole($role['name']);
            ?>
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 <?= $isProtected ? 'border-danger shadow-sm' : 'shadow-sm' ?> role-card" 
                     data-role-id="<?= $role['id'] ?>">
                    <!-- Card Header -->
                    <div class="card-header <?= $isProtected ? 'bg-danger-subtle' : 'bg' ?> 
                                d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <?= getRoleIcon($role['name']) ?>
                            <div class="ms-2">
                                <h6 class="mb-0 fw-bold"><?= esc($role['display_name']) ?></h6>
                                <small class="text-muted"><?= esc($role['name']) ?></small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-2">
                            <?= getRoleBadge($role['name']) ?>
                            
                            <?php if (!$isProtected): ?>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary rounded-circle" 
                                            type="button" data-bs-toggle="dropdown" 
                                            style="width: 32px; height: 32px;">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow">
                                        <li>
                                            <h6 class="dropdown-header">
                                                <i class="bi bi-gear"></i> Hành động
                                            </h6>
                                        </li>
                                        <li>
                                            <button class="dropdown-item" onclick="viewRole(<?= $role['id'] ?>)">
                                                <i class="bi bi-eye text-info"></i> Xem chi tiết
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item" onclick="editRole(<?= $role['id'] ?>)">
                                                <i class="bi bi-pencil text-primary"></i> Chỉnh sửa
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item" onclick="cloneRole(<?= $role['id'] ?>)">
                                                <i class="bi bi-files text-success"></i> Nhân bản
                                            </button>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item text-danger" 
                                                    onclick="deleteRole(<?= $role['id'] ?>, '<?= esc($role['display_name']) ?>')">
                                                <i class="bi bi-trash"></i> Xóa vai trò
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <i class="bi bi-shield-lock text-danger" title="Vai trò được bảo vệ"></i>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <!-- Description -->
                        <p class="text-muted small mb-3 flex-grow-0">
                            <i class="bi bi-info-circle me-1"></i>
                            <?= esc($role['description'] ?: 'Không có mô tả') ?>
                        </p>

                        <!-- Permissions -->
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-2">
                                <i class="bi bi-key me-1"></i>
                                Quyền hạn (<?= count($rolePermissions) ?>):
                            </h6>
                            
                            <div class="permissions-container" style="max-height: 200px; overflow-y: auto;">
                                <?php if (empty($rolePermissions)): ?>
                                    <div class="text-center text-muted py-3">
                                        <i class="bi bi-exclamation-circle"></i>
                                        <br><small>Chưa có quyền nào</small>
                                    </div>
                                <?php else: ?>
                                    <div class="d-flex flex-wrap gap-1">
                                        <?php foreach ($rolePermissions as $permission): ?>
                                            <span class="badge bg-light text-dark border d-flex align-items-center gap-1" 
                                                  title="<?= $permissions[$permission] ?? $permission ?>">
                                                <?= getPermissionIcon($permission) ?>
                                                <small><?= $permissions[$permission] ?? ucfirst(str_replace('_', ' ', $permission)) ?></small>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Footer Stats -->
                        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center text-muted">
                                <i class="bi bi-people me-1"></i>
                                <small><?= $userCount ?> admin</small>
                            </div>
                            
                            <div class="d-flex gap-1">
                                <?php if ($userCount > 0): ?>
                                    <button class="btn btn-sm btn-outline-info" 
                                            onclick="showUsersInRole(<?= $role['id'] ?>, '<?= esc($role['display_name']) ?>')"
                                            title="Xem danh sách admin">
                                        <i class="bi bi-people"></i>
                                    </button>
                                <?php endif; ?>
                                
                                <button class="btn btn-sm btn-outline-secondary" 
                                        onclick="viewRole(<?= $role['id'] ?>)"
                                        title="Xem chi tiết">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- ✅ Empty State -->
    <?php if (empty($roles)): ?>
        <div class="text-center py-5">
            <i class="bi bi-shield-exclamation display-1 text-muted"></i>
            <h4 class="mt-3">Chưa có vai trò nào</h4>
            <p class="text-muted">Hãy tạo vai trò đầu tiên để bắt đầu quản lý phân quyền</p>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                <i class="bi bi-plus-circle me-1"></i> Tạo vai trò đầu tiên
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- ✅ CREATE ROLE MODAL -->
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i>Tạo vai trò mới
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="<?= base_url('manager/roles/store') ?>" method="POST" id="createRoleForm">
                <div class="modal-body">
                    <!-- Basic Info -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label fw-bold">
                                    Tên vai trò <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="name" name="name" required
                                       placeholder="content_admin, ui_admin..."
                                       pattern="^[a-z][a-z0-9_]*$"
                                       title="Chỉ chữ thường, số và dấu gạch dưới">
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i>
                                    Không dấu, không khoảng trắng, viết thường
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="display_name" class="form-label fw-bold">
                                    Tên hiển thị <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="display_name" name="display_name" required
                                       placeholder="Content Admin">
                                <div class="form-text">
                                    <i class="bi bi-info-circle"></i>
                                    Tên sẽ hiển thị trong giao diện
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Mô tả vai trò</label>
                        <textarea class="form-control" id="description" name="description" rows="2"
                                  placeholder="Mô tả chức năng và trách nhiệm của vai trò..."></textarea>
                    </div>
                    
                    <!-- Permissions -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Quyền hạn <span class="text-danger">*</span>
                        </label>
                        <div class="alert alert-info">
                            <i class="bi bi-lightbulb"></i>
                            <strong>Lưu ý:</strong> Hãy chọn quyền phù hợp với vai trò. Manager luôn có tất cả quyền.
                        </div>
                        
                        <div class="permissions-grid border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                            <?php 
                            $permissionGroups = [
                                'Content Management' => [
                                    'icon' => 'bi-file-text',
                                    'color' => 'success',
                                    'permissions' => [
                                        'manage_content' => 'Quản lý nội dung chung',
                                        'manage_manga' => 'Quản lý truyện',
                                        'manage_chapters' => 'Quản lý chapter',
                                        'manage_genres' => 'Quản lý thể loại',
                                        'manage_comments' => 'Quản lý bình luận'
                                    ]
                                ],
                                'UI/UX Management' => [
                                    'icon' => 'bi-palette',
                                    'color' => 'info',
                                    'permissions' => [
                                        'manage_ads' => 'Quản lý quảng cáo',
                                        'manage_settings' => 'Quản lý cài đặt giao diện'
                                    ]
                                ],
                                'System Management' => [
                                    'icon' => 'bi-gear',
                                    'color' => 'warning',
                                    'permissions' => [
                                        'manage_users' => 'Quản lý người dùng',
                                        'manage_roles' => 'Quản lý phân quyền',
                                        'view_reports' => 'Xem báo cáo',
                                        'system_config' => 'Cấu hình hệ thống',
                                        'view_dashboard' => 'Xem dashboard'
                                    ]
                                ]
                            ];
                            
                            foreach ($permissionGroups as $groupName => $groupData): 
                            ?>
                                <div class="permission-group mb-3 p-3 border-<?= $groupData['color'] ?> border-start border-3 bg-<?= $groupData['color'] ?>-subtle">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="<?= $groupData['icon'] ?> text-<?= $groupData['color'] ?> me-2"></i>
                                        <h6 class="fw-bold mb-0 text-<?= $groupData['color'] ?>"><?= $groupName ?></h6>
                                        <button type="button" class="btn btn-sm btn-outline-<?= $groupData['color'] ?> ms-auto"
                                                onclick="toggleGroupPermissions(this, '<?= strtolower(str_replace(' ', '_', $groupName)) ?>')">
                                            <i class="bi bi-check-all"></i> Chọn tất cả
                                        </button>
                                    </div>
                                    
                                    <div class="row" data-group="<?= strtolower(str_replace(' ', '_', $groupName)) ?>">
                                        <?php foreach ($groupData['permissions'] as $key => $name): ?>
                                            <div class="col-md-6 mb-2">
                                                <div class="form-check">
                                                    <input class="form-check-input permission-checkbox" type="checkbox" 
                                                           name="permissions[]" value="<?= $key ?>" 
                                                           id="perm_<?= $key ?>"
                                                           data-group="<?= strtolower(str_replace(' ', '_', $groupName)) ?>">
                                                    <label class="form-check-label d-flex align-items-center" for="perm_<?= $key ?>">
                                                        <?= getPermissionIcon($key) ?>
                                                        <span class="ms-1"><?= $name ?></span>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i>
                                Đã chọn: <span id="selectedPermissionsCount">0</span> quyền
                            </small>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Hủy
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Tạo vai trò
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ✅ EDIT ROLE MODAL -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title text-dark">
                    <i class="bi bi-pencil me-2"></i>Chỉnh sửa vai trò
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="editRoleForm" method="POST">
                <div class="modal-body">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted">Đang tải thông tin vai trò...</p>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Hủy
                    </button>
                    <button type="submit" class="btn btn-warning text-dark">
                        <i class="bi bi-check-circle me-1"></i> Cập nhật vai trò
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ✅ VIEW ROLE MODAL -->
<div class="modal fade" id="viewRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="bi bi-eye me-2"></i>Chi tiết vai trò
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
<div class="modal fade" id="deleteRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>Xác nhận xóa vai trò
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                </div>
                <p class="text-center">Bạn có chắc chắn muốn xóa vai trò <strong id="roleNameToDelete"></strong>?</p>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    <strong>Cảnh báo:</strong> Hành động này không thể hoàn tác!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> Hủy
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteRole">
                    <i class="bi bi-trash me-1"></i> Xóa vai trò
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ✅ USERS IN ROLE MODAL -->
<div class="modal fade" id="usersInRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-people me-2"></i>Danh sách admin trong vai trò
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

<!-- ✅ CSS STYLES -->
<style>
/* Card animations */
.role-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(0,0,0,0.125);
}

.role-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.role-card.border-danger {
    border-width: 2px !important;
}

/* Permission groups */
.permission-group {
    transition: all 0.3s ease;
}

.permission-group:hover {
    transform: translateX(2px);
}

/* Badge styling */
.badge {
    font-size: 0.75em;
    padding: 0.35em 0.65em;
}

/* Permissions container */
.permissions-container {
    border: 1px solid #dee2e6;
    border-radius: 6px;
    padding: 0.75rem;
    background-color: #f8f9fa;
}

.permissions-grid {
    background-color: #f8f9fa;
}

/* Form styling */
.form-check-input:checked + .form-check-label {
    font-weight: 500;
}

/* Loading state */
.spinner-border {
    width: 3rem;
    height: 3rem;
}

/* Statistics cards */
.card.bg-primary,
.card.bg-success,
.card.bg-warning,
.card.bg-info {
    border: none;
    transition: transform 0.2s ease;
}

.card.bg-primary:hover,
.card.bg-success:hover,
.card.bg-warning:hover,
.card.bg-info:hover {
    transform: scale(1.02);
}

/* Modal improvements */
.modal-dialog-scrollable .modal-body {
    max-height: calc(100vh - 200px);
}

/* Button hover effects */
.btn {
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

/* Alert styling */
.alert {
    border: none;
    border-radius: 8px;
}

/* Responsive */
@media (max-width: 768px) {
    .role-card {
        margin-bottom: 1rem;
    }
    
    .permissions-grid {
        max-height: 300px;
    }
    
    .modal-dialog {
        margin: 1rem 0.5rem;
    }
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .permissions-container {
        background-color: #2d3748;
        border-color: #4a5568;
    }
    
    .permission-group {
        background-color: #374151 !important;
    }
}
</style>

<!-- ✅ JAVASCRIPT -->
<script>
// ============= GLOBAL VARIABLES =============
let roleToDelete = null;
let editingRoleId = null;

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
    
    // Insert at top
    const firstChild = alertContainer.querySelector('.d-flex') || alertContainer.firstChild;
    alertContainer.insertBefore(alertDiv, firstChild);
    
    // Auto remove after 5 seconds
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
    } else {
        element.innerHTML = originalText || element.dataset.originalText || 'Submit';
        element.disabled = false;
    }
}

// ============= PERMISSION FUNCTIONS =============
function updatePermissionCount() {
    const checked = document.querySelectorAll('.permission-checkbox:checked').length;
    const counter = document.getElementById('selectedPermissionsCount');
    if (counter) {
        counter.textContent = checked;
        counter.parentElement.className = checked > 0 ? 'text-success' : 'text-muted';
    }
}

function toggleGroupPermissions(button, groupName) {
    const checkboxes = document.querySelectorAll(`input[data-group="${groupName}"]`);
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = !allChecked;
    });
    
    button.innerHTML = allChecked ? 
        '<i class="bi bi-check-all"></i> Chọn tất cả' : 
        '<i class="bi bi-x-lg"></i> Bỏ chọn tất cả';
    
    updatePermissionCount();
}

// ============= ROLE MANAGEMENT FUNCTIONS =============
function refreshRoles() {
    window.location.reload();
}

function viewRole(roleId) {
    const modal = new bootstrap.Modal(document.getElementById('viewRoleModal'));
    const modalBody = document.querySelector('#viewRoleModal .modal-body');
    
    // Show loading
    modalBody.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-info" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Đang tải thông tin vai trò...</p>
        </div>
    `;
    
    modal.show();
    
    // Fetch role data
    fetch(`<?= base_url('manager/roles/get') ?>/${roleId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const role = data.role;
                const permissions = JSON.parse(role.permissions || '[]');
                const allPermissions = data.permissions;
                
                modalBody.innerHTML = generateViewRoleHTML(role, permissions, allPermissions);
            } else {
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle"></i> ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle"></i> Có lỗi xảy ra khi tải thông tin vai trò
                </div>
            `;
        });
}

function editRole(roleId) {
    editingRoleId = roleId;
    const modal = new bootstrap.Modal(document.getElementById('editRoleModal'));
    const modalBody = document.querySelector('#editRoleModal .modal-body');
    
    // Show loading
    modalBody.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Đang tải thông tin vai trò...</p>
        </div>
    `;
    
    modal.show();
    
    // Fetch role data
    fetch(`<?= base_url('manager/roles/get') ?>/${roleId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const role = data.role;
                const permissions = JSON.parse(role.permissions || '[]');
                
                // Set form action
                document.querySelector('#editRoleForm').action = `<?= base_url('manager/roles/update') ?>/${roleId}`;
                
                // Load form content
                modalBody.innerHTML = generateEditFormHTML(role, permissions, data.permissions);
                
                // Initialize permission counting for edit form
                setTimeout(() => {
                    updateEditPermissionCount();
                    document.querySelectorAll('#editRoleModal .permission-checkbox').forEach(checkbox => {
                        checkbox.addEventListener('change', updateEditPermissionCount);
                    });
                }, 100);
            } else {
                modalBody.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle"></i> ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle"></i> Có lỗi xảy ra khi tải thông tin vai trò
                </div>
            `;
        });
}

function cloneRole(roleId) {
    // Implementation for cloning role
    console.log('Clone role:', roleId);
    showAlert('info', 'Chức năng nhân bản vai trò đang được phát triển');
}

function deleteRole(roleId, roleName) {
    roleToDelete = roleId;
    document.getElementById('roleNameToDelete').textContent = roleName;
    new bootstrap.Modal(document.getElementById('deleteRoleModal')).show();
}

function showUsersInRole(roleId, roleName) {
    const modal = new bootstrap.Modal(document.getElementById('usersInRoleModal'));
    const modalBody = document.querySelector('#usersInRoleModal .modal-body');
    const modalTitle = document.querySelector('#usersInRoleModal .modal-title');
    
    modalTitle.innerHTML = `<i class="bi bi-people me-2"></i>Admin trong vai trò: ${roleName}`;
    
    // Show loading
    modalBody.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Đang tải danh sách admin...</p>
        </div>
    `;
    
    modal.show();
    
    // Fetch users (placeholder - implement actual API)
    setTimeout(() => {
        modalBody.innerHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i>
                Chức năng này đang được phát triển. Hiện tại có thể xem thông tin cơ bản trong card vai trò.
            </div>
        `;
    }, 1000);
}

// ============= HTML GENERATORS =============
function generateViewRoleHTML(role, permissions, allPermissions) {
    const permissionGroups = {
        'Content Management': ['manage_content', 'manage_manga', 'manage_chapters', 'manage_genres', 'manage_comments'],
        'UI/UX Management': ['manage_ads', 'manage_settings'],
        'System Management': ['manage_users', 'manage_roles', 'view_reports', 'system_config', 'view_dashboard']
    };
    
    let permissionsHTML = '';
    for (const [groupName, groupPermissions] of Object.entries(permissionGroups)) {
        const groupPerms = groupPermissions.filter(p => permissions.includes(p));
        if (groupPerms.length > 0) {
            permissionsHTML += `
                <div class="mb-3">
                    <h6 class="fw-bold text-primary">${groupName}</h6>
                    <div class="row">
            `;
            
            groupPerms.forEach(perm => {
                permissionsHTML += `
                    <div class="col-md-6 mb-1">
                        <span class="badge bg-success">
                            <i class="bi bi-check-circle me-1"></i>
                            ${allPermissions[perm] || perm}
                        </span>
                    </div>
                `;
            });
            
            permissionsHTML += '</div></div>';
        }
    }
    
    return `
        <div class="row">
            <div class="col-md-6">
                <h6>Thông tin cơ bản</h6>
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Tên vai trò:</strong></td>
                        <td><code>${role.name}</code></td>
                    </tr>
                    <tr>
                        <td><strong>Tên hiển thị:</strong></td>
                        <td>${role.display_name}</td>
                    </tr>
                    <tr>
                        <td><strong>Mô tả:</strong></td>
                        <td>${role.description || '<em>Không có mô tả</em>'}</td>
                    </tr>
                    <tr>
                        <td><strong>Số quyền:</strong></td>
                        <td><span class="badge bg-info">${permissions.length} quyền</span></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6>Chi tiết quyền hạn</h6>
                ${permissionsHTML || '<p class="text-muted">Chưa có quyền nào</p>'}
            </div>
        </div>
    `;
}

function generateEditFormHTML(role, selectedPermissions, allPermissions) {
    const permissionGroups = {
        'Content Management': {
            'color': 'success',
            'icon': 'bi-file-text',
            'permissions': {
                'manage_content': 'Quản lý nội dung chung',
                'manage_manga': 'Quản lý truyện',
                'manage_chapters': 'Quản lý chapter',
                'manage_genres': 'Quản lý thể loại',
                'manage_comments': 'Quản lý bình luận'
            }
        },
        'UI/UX Management': {
            'color': 'info',
            'icon': 'bi-palette',
            'permissions': {
                'manage_ads': 'Quản lý quảng cáo',
                'manage_settings': 'Quản lý cài đặt giao diện'
            }
        },
        'System Management': {
            'color': 'warning',
            'icon': 'bi-gear',
            'permissions': {
                'manage_users': 'Quản lý người dùng',
                'manage_roles': 'Quản lý phân quyền',
                'view_reports': 'Xem báo cáo',
                'system_config': 'Cấu hình hệ thống',
                'view_dashboard': 'Xem dashboard'
            }
        }
    };

    let permissionsHTML = '';
    for (const [groupName, groupData] of Object.entries(permissionGroups)) {
        permissionsHTML += `
            <div class="permission-group mb-3 p-3 border-${groupData.color} border-start border-3 bg-${groupData.color}}-subtle">
                <div class="d-flex align-items-center mb-2">
                    <i class="${groupData.icon} text-${groupData.color} me-2"></i>
                    <h6 class="fw-bold mb-0 text-${groupData.color}">${groupName}</h6>
                    <button type="button" class="btn btn-sm btn-outline-${groupData.color} ms-auto"
                            onclick="toggleEditGroupPermissions(this, '${groupName.toLowerCase().replace(' ', '_')}')">
                        <i class="bi bi-check-all"></i> Chọn tất cả
                    </button>
                </div>
                <div class="row" data-group="${groupName.toLowerCase().replace(' ', '_')}">
        `;
        
        for (const [key, name] of Object.entries(groupData.permissions)) {
            const checked = selectedPermissions.includes(key) ? 'checked' : '';
            permissionsHTML += `
                <div class="col-md-6 mb-2">
                    <div class="form-check">
                        <input class="form-check-input permission-checkbox" type="checkbox" 
                               name="permissions[]" value="${key}" 
                               id="edit_perm_${key}" ${checked}
                               data-group="${groupName.toLowerCase().replace(' ', '_')}">
                        <label class="form-check-label" for="edit_perm_${key}">
                            ${name}
                        </label>
                    </div>
                </div>
            `;
        }
        
        permissionsHTML += '</div></div>';
    }

    return `
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-bold">Tên vai trò</label>
                    <input type="text" class="form-control" value="${role.name}" readonly>
                    <div class="form-text">
                        <i class="bi bi-info-circle"></i> Không thể thay đổi tên vai trò
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="edit_display_name" class="form-label fw-bold">
                        Tên hiển thị <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control" id="edit_display_name" name="display_name" 
                           value="${role.display_name}" required>
                </div>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="edit_description" class="form-label fw-bold">Mô tả vai trò</label>
            <textarea class="form-control" id="edit_description" name="description" rows="2">${role.description || ''}</textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label fw-bold">
                Quyền hạn <span class="text-danger">*</span>
            </label>
            <div class="permissions-grid border rounded p-3" style="max-height: 400px; overflow-y: auto;">
                ${permissionsHTML}
            </div>
            <div class="mt-2">
                <small class="text-muted">
                    <i class="bi bi-info-circle"></i>
                    Đã chọn: <span id="editSelectedPermissionsCount">${selectedPermissions.length}</span> quyền
                </small>
            </div>
        </div>
    `;
}

function updateEditPermissionCount() {
    const checked = document.querySelectorAll('#editRoleModal .permission-checkbox:checked').length;
    const counter = document.getElementById('editSelectedPermissionsCount');
    if (counter) {
        counter.textContent = checked;
        counter.parentElement.className = checked > 0 ? 'text-success' : 'text-muted';
    }
}

function toggleEditGroupPermissions(button, groupName) {
    const checkboxes = document.querySelectorAll(`#editRoleModal input[data-group="${groupName}"]`);
    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = !allChecked;
    });
    
    button.innerHTML = allChecked ? 
        '<i class="bi bi-check-all"></i> Chọn tất cả' : 
        '<i class="bi bi-x-lg"></i> Bỏ chọn tất cả';
    
    updateEditPermissionCount();
}

// ============= EVENT LISTENERS =============
document.addEventListener('DOMContentLoaded', function() {
    // Permission counting for create form
    document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updatePermissionCount);
    });
    
    // Auto-generate role name from display name
    document.getElementById('display_name').addEventListener('input', function() {
        const displayName = this.value;
        const nameField = document.getElementById('name');
        
        if (!nameField.value || nameField.value === nameField.dataset.generated) {
            const roleName = displayName
                .toLowerCase()
                .replace(/[^a-z0-9\s]/g, '')
                .replace(/\s+/g, '_')
                .replace(/_+/g, '_')
                .replace(/^_|_$/g, '');
            
            nameField.value = roleName;
            nameField.dataset.generated = roleName;
        }
    });
    
    // Form validation
    document.getElementById('createRoleForm').addEventListener('submit', function(e) {
        const checkboxes = this.querySelectorAll('input[name="permissions[]"]:checked');
        if (checkboxes.length === 0) {
            e.preventDefault();
            showAlert('danger', 'Vui lòng chọn ít nhất một quyền cho vai trò');
            
            // Highlight permissions section
            const permissionsGrid = this.querySelector('.permissions-grid');
            permissionsGrid.style.border = '2px solid #dc3545';
            permissionsGrid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            setTimeout(() => {
                permissionsGrid.style.border = '';
            }, 3000);
            
            return false;
        }
    });
    
    // Edit form validation (delegated)
    document.addEventListener('submit', function(e) {
        if (e.target.id === 'editRoleForm') {
            const checkboxes = e.target.querySelectorAll('input[name="permissions[]"]:checked');
            if (checkboxes.length === 0) {
                e.preventDefault();
                showAlert('danger', 'Vui lòng chọn ít nhất một quyền cho vai trò');
                return false;
            }
        }
    });
    
    // Delete confirmation
    document.getElementById('confirmDeleteRole').addEventListener('click', function() {
        if (!roleToDelete) return;
        
        setLoading(this, true);
        
        fetch(`<?= base_url('manager/roles/delete') ?>/${roleToDelete}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', data.message);
                bootstrap.Modal.getInstance(document.getElementById('deleteRoleModal')).hide();
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert('danger', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('danger', 'Có lỗi xảy ra khi xóa vai trò');
        })
        .finally(() => {
            setLoading(this, false, '<i class="bi bi-trash me-1"></i> Xóa vai trò');
        });
    });
    
    // Clear validation errors on checkbox change
    document.addEventListener('change', function(e) {
        if (e.target.name === 'permissions[]') {
            const form = e.target.closest('form');
            const permissionsGrid = form.querySelector('.permissions-grid');
            if (permissionsGrid) {
                permissionsGrid.style.border = '';
            }
        }
    });
    
    // Initialize permission count
    updatePermissionCount();
});

// Handle form submissions with loading states
document.addEventListener('submit', function(e) {
    if (e.target.id === 'createRoleForm' || e.target.id === 'editRoleForm') {
        const submitBtn = e.target.querySelector('button[type="submit"]');
        setLoading(submitBtn, true);
    }
});
</script>

<?= $this->endSection() ?>