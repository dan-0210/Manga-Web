<?php
// ============= BASIC AUTH FUNCTIONS =============

if (!function_exists('isLoggedIn')) {
    /**
     * Kiểm tra user đã đăng nhập chưa
     */
    function isLoggedIn()
    {
        $session = session();
        return $session->get('user_id') !== null;
    }
}

if (!function_exists('getCurrentUser')) {
    /**
     * Lấy thông tin user hiện tại với fresh data từ DB khi cần
     */
    function getCurrentUser($refresh = false)
    {
        if (!isLoggedIn()) {
            return null;
        }
        
        $session = session();
        $userId = $session->get('user_id');
        
        // ✅ Kiểm tra flag avatar_updated hoặc force refresh
        $avatarUpdated = $session->get('avatar_updated_flag');
        $cachedUser = $session->get('user_data_cache');
        
        // Load fresh data từ DB nếu:
        // 1. Force refresh được yêu cầu
        // 2. Avatar vừa được update 
        // 3. Không có cache
        // 4. Cache quá cũ (> 5 phút)
        if ($refresh || 
            $avatarUpdated || 
            !$cachedUser || 
            !isset($cachedUser['cached_at']) ||
            (time() - $cachedUser['cached_at']) > 300) {
            
            try {
                $userModel = new \App\Models\UserModel();
                $freshUser = $userModel->find($userId);
                
                if ($freshUser) {
                    // Tạo cache với timestamp
                    $userData = [
                        'id' => $freshUser['id'],
                        'name' => $freshUser['name'] ?? $freshUser['username'] ?? 'User',
                        'username' => $freshUser['username'] ?? $freshUser['name'] ?? 'User',
                        'email' => $freshUser['email'],
                        'is_admin' => $freshUser['is_admin'] ?? 0,
                        'is_manager' => $freshUser['is_manager'] ?? 0,
                        'role_id' => $freshUser['role_id'] ?? null,
                        'avatar' => $freshUser['avatar'] ?? null, // ✅ Fresh avatar từ DB
                        'status' => $freshUser['status'] ?? 'active',
                        'created_at' => $freshUser['created_at'] ?? null,
                        'last_login' => $freshUser['last_login'] ?? null,
                        'cached_at' => time()
                    ];
                    
                    // Lưu cache mới
                    $session->set('user_data_cache', $userData);
                    
                    // ✅ Cập nhật session avatar field
                    $session->set('avatar', $freshUser['avatar']);
                    $session->set('user_name', $userData['name']);
                    
                    // Clear flag sau khi refresh
                    $session->remove('avatar_updated_flag');
                    
                    // Return data (không có cached_at)
                    unset($userData['cached_at']);
                    return $userData;
                }
            } catch (\Exception $e) {
                log_message('error', 'getCurrentUser DB error: ' . $e->getMessage());
            }
        }
        
        // ✅ Fallback: Return từ cache nếu có
        if ($cachedUser && isset($cachedUser['cached_at'])) {
            $returnData = $cachedUser;
            unset($returnData['cached_at']); // Remove timestamp before return
            return $returnData;
        }
        
        // ✅ Final fallback: Return từ session (legacy)
        return [
            'id' => $session->get('user_id'),
            'name' => $session->get('user_name') ?? 'User',
            'username' => $session->get('user_name') ?? 'User',
            'email' => $session->get('user_email'),
            'is_admin' => $session->get('is_admin') ?? 0,
            'is_manager' => $session->get('is_manager') ?? 0,
            'role_id' => $session->get('role_id'),
            'avatar' => $session->get('avatar'), // Có thể cũ
            'status' => $session->get('status') ?? 'active',
            'created_at' => null,
            'last_login' => null
        ];
    }
}

if (!function_exists('getCurrentUserId')) {
    /**
     * Lấy ID user hiện tại
     */
    function getCurrentUserId()
    {
        $session = session();
        return $session->get('user_id');
    }
}

if (!function_exists('refreshCurrentUser')) {
    /**
     * Force refresh thông tin user hiện tại
     */
    function refreshCurrentUser()
    {
        return getCurrentUser(true);
    }
}

if (!function_exists('clearUserCache')) {
    /**
     * Clear cache user data
     */
    function clearUserCache()
    {
        $session = session();
        $session->remove('user_data_cache');
        $session->remove('avatar_updated_flag');
    }
}

if (!function_exists('updateUserAvatar')) {
    /**
     * Update avatar trong session và cache
     */
    function updateUserAvatar($avatarPath)
    {
        $session = session();
        
        // Update session avatar
        $session->set('avatar', $avatarPath);
        
        // Update cache nếu có
        $cachedUser = $session->get('user_data_cache');
        if ($cachedUser) {
            $cachedUser['avatar'] = $avatarPath;
            $cachedUser['cached_at'] = time(); // Update timestamp
            $session->set('user_data_cache', $cachedUser);
        }
        
        // Set flag để header cập nhật
        $session->set('avatar_updated_flag', true);
    }
}

// ============= ROLE CHECKING FUNCTIONS =============

if (!function_exists('isAdmin')) {
    /**
     * Kiểm tra user có phải Admin không
     */
     function isAdmin()
    {
        if (!isLoggedIn()) {
            return false;
        }
        
        $user = getCurrentUser();
        if (!$user) return false;
        
        if (isset($user['is_admin']) && $user['is_admin'] == 1) {
            return true;
        }
        $adminPermissions = [
            'manage_manga', 'manage_chapters', 'manage_genres',
            'manage_ads', 'manage_settings', 'manage_users', 
            'manage_comments', 'view_dashboard', 'view_reports'
        ];
        
        foreach ($adminPermissions as $permission) {
            if (hasPermission($permission)) {
                return true;
            }
        }
        
        return false;
    }
}

if (!function_exists('isManager')) {
    /**
     * Kiểm tra user có phải Manager không
     */
    function isManager()
    {
        if (!isLoggedIn()) {
            return false;
        }
        
        $user = getCurrentUser();
        return $user && ($user['is_manager'] == 1);
    }
}

if (!function_exists('isUser')) {
    /**
     * Kiểm tra user có phải User thông thường không
     */
    function isUser()
    {
        if (!isLoggedIn()) {
            return false;
        }
        
        return !isAdmin() && !isManager();
    }
}

if (!function_exists('hasAdminAccess')) {
    /**
     * Kiểm tra có quyền truy cập admin không (Admin hoặc Manager)
     */
    function hasAdminAccess()
    {
        return isAdmin() || isManager();
    }
}

if (!function_exists('hasManagerAccess')) {
    /**
     * Kiểm tra có quyền Manager không
     */
    function hasManagerAccess()
    {
        return isManager();
    }
}

// ============= PERMISSION FUNCTIONS =============

if (!function_exists('hasPermission')) {
    /**
     * Kiểm tra user hiện tại có permission không
     * @param string $permission Tên permission
     */
    function hasPermission($permission)
    {
        $userId = getCurrentUserId();
        if (!$userId) return false;

        // Manager có tất cả quyền
        if (isManager()) return true;

        try {
            $userModel = new \App\Models\UserModel();
            return $userModel->hasPermission($userId, $permission);
        } catch (\Exception $e) {
            // Fallback cho legacy system
            return hasLegacyPermission($permission);
        }
    }
}

if (!function_exists('hasLegacyPermission')) {
    /**
     * Fallback permissions cho legacy system
     */
    function hasLegacyPermission($permission)
    {
        if (!isLoggedIn()) return false;
        
        // Manager có tất cả quyền
        if (isManager()) return true;
        
        // Admin permissions
        if (isAdmin()) {
            $adminPermissions = [
                'manage_manga', 'manage_chapters', 'manage_genres', 
                'manage_comments', 'manage_users', 'manage_ads', 
                'manage_settings', 'view_reports', 'view_dashboard'
            ];
            return in_array($permission, $adminPermissions);
        }
        
        // User permissions
        $userPermissions = ['read_manga', 'comment', 'rate_manga'];
        return in_array($permission, $userPermissions);
    }
}

if (!function_exists('hasAnyPermission')) {
    /**
     * Kiểm tra user có ít nhất một trong các permissions không
     */
    function hasAnyPermission($permissions)
    {
        if (!is_array($permissions)) {
            return hasPermission($permissions);
        }
        
        foreach ($permissions as $permission) {
            if (hasPermission($permission)) {
                return true;
            }
        }
        
        return false;
    }
}

if (!function_exists('hasAllPermissions')) {
    /**
     * Kiểm tra user có tất cả các permissions không
     */
    function hasAllPermissions($permissions)
    {
        if (!is_array($permissions)) {
            return hasPermission($permissions);
        }
        
        foreach ($permissions as $permission) {
            if (!hasPermission($permission)) {
                return false;
            }
        }
        
        return true;
    }
}

// ============= ROLE INFO FUNCTIONS =============

if (!function_exists('getUserRole')) {
    /**
     * Lấy role của user hiện tại
     */
    function getUserRole()
    {
        $userId = getCurrentUserId();
        if (!$userId) return null;

        try {
            $userModel = new \App\Models\UserModel();
            $user = $userModel->getUserWithRole($userId);
            
            if ($user && $user['role_id']) {
                return [
                    'id' => $user['role_id'],
                    'name' => $user['role_name'],
                    'display_name' => $user['role_display'],
                    'permissions' => json_decode($user['permissions'] ?? '[]', true)
                ];
            }
        } catch (\Exception $e) {
            // Fallback to legacy system
        }
        
        // Legacy system fallback
        $user = getCurrentUser();
        if (!$user) return null;
        
        if ($user['is_manager']) {
            return [
                'id' => null,
                'name' => 'manager',
                'display_name' => 'Manager',
                'permissions' => [
                    'manage_admins', 'manage_roles', 'manage_system', 
                    'manage_manga', 'manage_chapters', 'manage_genres', 
                    'manage_users', 'manage_ads', 'manage_settings', 
                    'manage_comments', 'view_reports'
                ]
            ];
        }
        
        if ($user['is_admin']) {
            return [
                'id' => null,
                'name' => 'admin',
                'display_name' => 'Admin',
                'permissions' => [
                    'manage_manga', 'manage_chapters', 'manage_genres',
                    'manage_comments', 'manage_users', 'manage_ads', 
                    'manage_settings', 'view_dashboard'
                ]
            ];
        }
        
        return [
            'id' => null,
            'name' => 'user',
            'display_name' => 'User',
            'permissions' => ['read_manga', 'comment', 'rate_manga']
        ];
    }
}

if (!function_exists('getUserRoleName')) {
    /**
     * Lấy tên role đơn giản
     */
    function getUserRoleName()
    {
        if (!isLoggedIn()) {
            return 'guest';
        }
        
        $role = getUserRole();
        return $role ? $role['name'] : 'user';
    }
}

if (!function_exists('getRoleDisplayName')) {
    /**
     * Lấy tên hiển thị của role
     */
    function getRoleDisplayName()
    {
        $role = getUserRole();
        return $role ? $role['display_name'] : 'Guest';
    }
}

if (!function_exists('getUserRoleBadge')) {
    /**
     * Lấy HTML badge cho vai trò user
     */
    function getUserRoleBadge($role = null)
    {
        if ($role === null) {
            $roleData = getUserRole();
            $role = $roleData ? $roleData['name'] : 'guest';
        }
        
        switch ($role) {
            case 'manager':
                return '<span class="badge bg-danger ms-1"><i class="bi bi-person-gear"></i> Manager</span>';
            case 'content_admin':
                return '<span class="badge bg-success ms-1"><i class="bi bi-book"></i> Content</span>';
            case 'ui_admin':
                return '<span class="badge bg-info ms-1"><i class="bi bi-palette"></i> UI</span>';
            case 'system_admin':
                return '<span class="badge bg-warning text-dark ms-1"><i class="bi bi-server"></i> System</span>';
            case 'moderator':
                return '<span class="badge bg-secondary ms-1"><i class="bi bi-shield-check"></i> Mod</span>';
            case 'admin':
                return '<span class="badge bg-primary ms-1"><i class="bi bi-gear"></i> Admin</span>';
            case 'user':
                return '<span class="badge bg-light text-dark ms-1"><i class="bi bi-person"></i> User</span>';
            default:
                return '<span class="badge bg-light text-muted ms-1"><i class="bi bi-person-x"></i> Guest</span>';
        }
    }
}

// ============= SPECIFIC PERMISSION CHECKING =============

if (!function_exists('canAccessAdminPanel')) {
    function canAccessAdminPanel()
    {
        return hasAdminAccess() && hasAnyPermission([
            'manage_content', 'manage_manga', 'manage_chapters', 'manage_genres',
            'manage_ads', 'manage_users', 'manage_admins', 'manage_settings',
            'view_reports', 'manage_comments'
        ]);
    }
}

if (!function_exists('canManageContent')) {
    function canManageContent()
    {
        return hasAnyPermission([
            'manage_content', 'manage_manga', 'manage_chapters', 'manage_genres'
        ]);
    }
}

if (!function_exists('canManageUI')) {
    function canManageUI()
    {
        return hasAnyPermission(['manage_ads', 'manage_settings']);
    }
}

if (!function_exists('canManageSystem')) {
    function canManageSystem()
    {
        return hasAnyPermission(['manage_users', 'view_reports', 'system_config']);
    }
}

if (!function_exists('canManageAdmins')) {
    function canManageAdmins()
    {
        return hasPermission('manage_admins') || hasManagerAccess();
    }
}

if (!function_exists('canManageUsers')) {
    function canManageUsers()
    {
        return hasPermission('manage_users');
    }
}

if (!function_exists('canManageManga')) {
    function canManageManga()
    {
        return hasPermission('manage_manga') || hasPermission('manage_content');
    }
}

if (!function_exists('canManageChapters')) {
    function canManageChapters()
    {
        return hasPermission('manage_chapters') || hasPermission('manage_manga') || hasPermission('manage_content');
    }
}

if (!function_exists('canManageGenres')) {
    function canManageGenres()
    {
        return hasPermission('manage_genres') || 
               hasPermission('manage_content') || 
               hasPermission('manage_manga') ||
               hasManagerAccess();                  
    }
}

if (!function_exists('canManageComments')) {
    function canManageComments()
    {
        return hasPermission('manage_comments');
    }
}

if (!function_exists('canManageAds')) {
    function canManageAds()
    {
        return hasPermission('manage_ads');
    }
}

if (!function_exists('canManageSettings')) {
    function canManageSettings()
    {
        return hasPermission('manage_settings');
    }
}

if (!function_exists('canManageRoles')) {
    function canManageRoles()
    {
        return hasPermission('manage_roles') || hasManagerAccess();
    }
}

if (!function_exists('canViewReports')) {
    function canViewReports()
    {
        return hasPermission('view_reports');
    }
}

// ============= VALIDATION FUNCTIONS =============

if (!function_exists('canDeleteUser')) {
    function canDeleteUser($targetUserId = null)
    {
        if (!hasPermission('manage_users')) {
            return false;
        }
        
        // Không thể xóa chính mình
        if ($targetUserId && $targetUserId == getCurrentUserId()) {
            return false;
        }
        
        return true;
    }
}

if (!function_exists('canEditUser')) {
    function canEditUser($targetUserId = null)
    {
        if (!isLoggedIn()) {
            return false;
        }
        
        $currentUserId = getCurrentUserId();
        
        // User có thể sửa chính mình
        if ($targetUserId == $currentUserId) {
            return true;
        }
        
        // Admin/Manager có thể sửa user khác
        return hasPermission('manage_users') || hasAdminAccess();
    }
}

if (!function_exists('isOwnerOrAdmin')) {
    function isOwnerOrAdmin($ownerId)
    {
        if (!isLoggedIn()) {
            return false;
        }
        
        // Là chủ sở hữu
        if (getCurrentUserId() == $ownerId) {
            return true;
        }
        
        // Hoặc có quyền admin
        return hasAdminAccess();
    }
}

if (!function_exists('canAccessPage')) {
    function canAccessPage($requiredPermissions, $requireAll = false)
    {
        if (!isLoggedIn()) {
            return false;
        }
        
        if (is_string($requiredPermissions)) {
            return hasPermission($requiredPermissions);
        }
        
        if (is_array($requiredPermissions)) {
            return $requireAll ? 
                hasAllPermissions($requiredPermissions) : 
                hasAnyPermission($requiredPermissions);
        }
        
        return false;
    }
}

// ============= REQUIREMENT FUNCTIONS =============

if (!function_exists('requireAuth')) {
    function requireAuth($redirectUrl = '/auth/login')
    {
        if (!isLoggedIn()) {
            session()->setFlashdata('error', 'Vui lòng đăng nhập để tiếp tục');
            return redirect()->to($redirectUrl);
        }
    }
}

if (!function_exists('requireAdmin')) {
    function requireAdmin($redirectUrl = '/')
    {
        if (!hasAdminAccess()) {
            session()->setFlashdata('error', 'Bạn không có quyền truy cập chức năng này');
            return redirect()->to($redirectUrl);
        }
    }
}

if (!function_exists('requireManager')) {
    function requireManager($redirectUrl = '/')
    {
        if (!hasManagerAccess()) {
            session()->setFlashdata('error', 'Chỉ Manager mới có quyền truy cập chức năng này');
            return redirect()->to($redirectUrl);
        }
    }
}

if (!function_exists('requirePermission')) {
    function requirePermission($permission, $redirectUrl = '/')
    {
        if (!hasPermission($permission)) {
            session()->setFlashdata('error', 'Bạn không có quyền thực hiện hành động này');
            return redirect()->to($redirectUrl);
        }
    }
}

// ============= UTILITY FUNCTIONS =============

if (!function_exists('getPermissionList')) {
    function getPermissionList()
    {
        $role = getUserRole();
        return $role ? $role['permissions'] : [];
    }
}

if (!function_exists('getAllPermissions')) {
    function getAllPermissions()
    {
        return [
            // System & Management (Manager, System Admin)
            'manage_admins' => 'Quản lý admin',
            'manage_roles' => 'Quản lý phân quyền', 
            'manage_users' => 'Quản lý người dùng',
            'view_reports' => 'Xem báo cáo',
            'system_config' => 'Cấu hình hệ thống',
            
            // Content Management (Content Admin)
            'manage_content' => 'Quản lý nội dung chung',
            'manage_manga' => 'Quản lý truyện',
            'manage_chapters' => 'Quản lý chapter',
            'manage_genres' => 'Quản lý thể loại',
            'manage_comments' => 'Quản lý bình luận',
            
            // UI/UX Management (UI Admin)
            'manage_ads' => 'Quản lý quảng cáo',
            'manage_settings' => 'Quản lý cài đặt giao diện',
            
            // General
            'view_dashboard' => 'Xem dashboard',
            'read_manga' => 'Đọc truyện',
            'comment' => 'Bình luận',
            'rate_manga' => 'Đánh giá truyện'
        ];
    }
}

if (!function_exists('getPermissionDescription')) {
    function getPermissionDescription($permission)
    {
        $permissions = getAllPermissions();
        return $permissions[$permission] ?? $permission;
    }
}

if (!function_exists('getAvailableRoles')) {
    function getAvailableRoles()
    {
        try {
            $roleModel = new \App\Models\AdminRoleModel();
            $roles = $roleModel->findAll();
            
            // Nếu không có quyền manage_roles, chỉ trả về role hiện tại
            if (!hasPermission('manage_roles')) {
                $currentRole = getUserRole();
                if ($currentRole) {
                    $roles = array_filter($roles, function($role) use ($currentRole) {
                        return $role['id'] === $currentRole['id'];
                    });
                }
            }
            
            return $roles;
        } catch (\Exception $e) {
            return [];
        }
    }
}

if (!function_exists('getRolesByType')) {
    function getRolesByType($type = null)
    {
        $roles = [
            'system' => ['manager'],
            'content' => ['content_admin'],
            'ui' => ['ui_admin'], 
            'general' => ['system_admin', 'moderator', 'admin'],
            'user' => ['user']
        ];
        
        return $type ? ($roles[$type] ?? []) : $roles;
    }
}

// ============= LEGACY COMPATIBILITY =============

if (!function_exists('checkPermission')) {
    /**
     * Alias cho hasPermission (legacy compatibility)
     */
    function checkPermission($permission)
    {
        return hasPermission($permission);
    }
}
// ============= DEBUGGING FUNCTIONS =============

if (!function_exists('debugUserPermissions')) {
    function debugUserPermissions()
    {
        if (ENVIRONMENT !== 'development') {
            return false;
        }
        
        $user = getCurrentUser();
        $role = getUserRole();
        $permissions = getPermissionList();
        
        return [
            'user' => $user,
            'role' => $role,
            'permissions' => $permissions,
            'is_admin' => isAdmin(),
            'is_manager' => isManager(),
            'has_admin_access' => hasAdminAccess(),
            'cache_info' => [
                'has_cache' => session()->get('user_data_cache') !== null,
                'avatar_updated_flag' => session()->get('avatar_updated_flag'),
                'cached_at' => session()->get('user_data_cache')['cached_at'] ?? null
            ]
        ];
    }
}

// ============= SESSION MANAGEMENT =============

if (!function_exists('updateUserSession')) {
    /**
     * Update user session data
     */
    function updateUserSession($userData)
    {
        $session = session();
        
        $session->set([
            'user_id' => $userData['id'],
            'user_name' => $userData['name'] ?? $userData['username'] ?? 'User',
            'user_email' => $userData['email'],
            'is_admin' => $userData['is_admin'] ?? 0,
            'is_manager' => $userData['is_manager'] ?? 0,
            'role_id' => $userData['role_id'] ?? null,
            'avatar' => $userData['avatar'] ?? null,
            'status' => $userData['status'] ?? 'active'
        ]);
        
        // Update cache
        $cacheData = $userData;
        $cacheData['cached_at'] = time();
        $session->set('user_data_cache', $cacheData);
    }
}

if (!function_exists('loginUser')) {
    /**
     * Login user và set session
     */
    function loginUser($userData)
    {
        $session = session();
        $session->set('logged_in', true);
        updateUserSession($userData);
        
        // Update last login
        try {
            $userModel = new \App\Models\UserModel();
            $userModel->update($userData['id'], ['last_login' => date('Y-m-d H:i:s')]);
        } catch (\Exception $e) {
            log_message('error', 'Failed to update last login: ' . $e->getMessage());
        }
    }
}

if (!function_exists('logoutUser')) {
    /**
     * Logout user và clear session
     */
    function logoutUser()
    {
        $session = session();
        $session->destroy();
    }
}