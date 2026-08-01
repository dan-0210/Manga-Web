<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Models\UserModel;

if (!function_exists('hasManagerAccess')) {
    function hasManagerAccess() {
        return session()->get('is_manager') == 1;
    }
}

class AdminController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper('auth');
    }

    /**
     * Hiển thị danh sách Admin (chỉ Manager)
     */
    public function index()
    {
        if (!hasManagerAccess()) {
            return redirect()->back()->with('error', 'Bạn không có quyền truy cập chức năng này');
        }

        try {
            // SỬA - Bỏ where status vì AdminRoleModel không có cột status
            $roleModel = new \App\Models\AdminRoleModel();
            $roles = $roleModel->findAll(); // Lấy tất cả roles

            $data = [
                'title' => 'Quản lý Admin',
                'admins' => $this->userModel->where('is_admin', 1)->findAll(),
                'managers' => $this->userModel->where('is_manager', 1)->findAll(),
                'roles' => $roles
            ];

            return view('manager/admin_managing', $data);
        } catch (\Exception $e) {
            log_message('error', 'AdminRoles error: ' . $e->getMessage());
            
            // Fallback: Tạo data tạm thời nếu bảng chưa có
            $data = [
                'title' => 'Quản lý Admin',
                'admins' => $this->userModel->where('is_admin', 1)->findAll(),
                'managers' => $this->userModel->where('is_manager', 1)->findAll(),
                'roles' => [
                    [
                        'id' => 2,
                        'name' => 'content_admin',
                        'display_name' => 'Content Admin',
                        'permissions' => '["manage_manga","manage_chapters","manage_comments","view_reports"]'
                    ],
                    [
                        'id' => 3,
                        'name' => 'ui_admin', 
                        'display_name' => 'UI Admin',
                        'permissions' => '["manage_ads","manage_settings","view_reports"]'
                    ],
                    [
                        'id' => 4,
                        'name' => 'moderator',
                        'display_name' => 'Moderator', 
                        'permissions' => '["manage_comments","view_reports"]'
                    ]
                ]
            ];

            return view('manager/admin_management/index', $data);
        }
    }

    //Tạo Admin mới
    public function store()
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'role_id' => 'required|numeric|greater_than[0]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validation->getErrors()
            ]);
        }

        $roleId = (int)$this->request->getPost('role_id');

        $data = [
            'name' => trim($this->request->getPost('name')),
            'email' => trim($this->request->getPost('email')),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_admin' => $roleId > 0 ? 1 : 0,
            'is_manager' => $roleId === 0 ? 1 : 0, 
            'status' => 'active',
            'role_id' => $roleId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        try {
            if ($this->userModel->insert($data)) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Tạo ' . ($roleId === 0 ? 'Manager' : 'Admin') . ' thành công'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'Có lỗi xảy ra khi tạo ' . ($roleId === 0 ? 'Manager' : 'Admin')
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error creating admin: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Có lỗi hệ thống xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Lấy thông tin Admin (API)
     */
    public function get($id)
    {
        $admin = $this->userModel->find($id); // Đúng model
        if ($admin) {
            return $this->response->setJSON([
                'success' => true,
                'admin' => $admin
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Không tìm thấy admin'
            ]);
        }
    }

    /**
     * Cập nhật thông tin Admin
     */
    public function update($id)
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        $admin = $this->userModel->find($id);
        
        if (!$admin || ($admin['is_admin'] != 1 && $admin['is_manager'] != 1)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không tìm thấy Admin/Manager']);
        }

        // Validation rules
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
            'status' => 'required|in_list[active,inactive]',
            'role_id' => 'required|numeric|greater_than_equal_to[0]' // Cho phép role_id = 0
        ];

        // Add password validation only if password is provided
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        $validation = \Config\Services::validation();
        $validation->setRules($rules);

        if (!$validation->withRequest($this->request)->run(null, null, ['id' => $id])) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validation->getErrors()
            ]);
        }

        $roleId = (int)$this->request->getPost('role_id');

        $updateData = [
            'name' => trim($this->request->getPost('name')),
            'email' => trim($this->request->getPost('email')),
            'status' => $this->request->getPost('status'),
            'role_id' => $roleId,
            'is_admin' => $roleId > 0 ? 1 : 0, // Cập nhật is_admin dựa trên role_id
            'is_manager' => $roleId === 0 ? 1 : 0, // Cập nhật is_manager dựa trên role_id
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Update password only if provided
        if ($this->request->getPost('password')) {
            $updateData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        try {
            if ($this->userModel->update($id, $updateData)) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Cập nhật thông tin ' . ($roleId === 0 ? 'Manager' : 'Admin') . ' thành công'
                ]);
            } else {
                log_message('error', 'Update admin failed. Data: ' . json_encode($updateData) . ' - Errors: ' . json_encode($this->userModel->errors()));
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'Có lỗi xảy ra khi cập nhật',
                    'errors' => $this->userModel->errors()
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error updating admin: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Có lỗi hệ thống xảy ra'
            ]);
        }
    }

    /**
     * Thay đổi trạng thái Admin
     */
     public function toggleStatus($id)
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        $admin = $this->userModel->find($id);
        
        if (!$admin || ($admin['is_admin'] != 1 && $admin['is_manager'] != 1)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không tìm thấy Admin/Manager']);
        }

        if ($admin['id'] == session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không thể thay đổi trạng thái chính mình']);
        }

        $newStatus = $admin['status'] === 'active' ? 'inactive' : 'active';
        
        try {
            if ($this->userModel->update($id, ['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')])) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Thay đổi trạng thái thành công',
                    'status' => $newStatus
                ]);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi xảy ra']);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error toggling admin status: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi hệ thống xảy ra']);
        }
    }

    /**
     * Xóa tài khoản Admin
     */
    public function delete($id)
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        $admin = $this->userModel->find($id);
        
        if (!$admin || ($admin['is_admin'] != 1 && $admin['is_manager'] != 1)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không tìm thấy Admin/Manager']);
        }

        // Không cho phép xóa chính mình
        if ($admin['id'] == session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không thể xóa chính mình']);
        }

        try {
            if ($this->userModel->delete($id)) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Xóa tài khoản ' . ($admin['is_manager'] ? 'Manager' : 'Admin') . ' thành công'
                ]);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi xảy ra khi xóa']);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error deleting admin: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi hệ thống xảy ra']);
        }
    }

    /**
     * Lấy danh sách quyền (permissions)
     */
    public function getPermissions()
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        try {
            $roleModel = new \App\Models\AdminRoleModel();
            $permissions = $roleModel->getAllPermissions();

            return $this->response->setJSON(['success' => true, 'data' => $permissions]);
        } catch (\Exception $e) {
            // Fallback permissions nếu model lỗi
            $permissions = [
                'manage_users' => 'Quản lý người dùng',
                'manage_content' => 'Quản lý nội dung chung',
                'manage_manga' => 'Quản lý truyện',
                'manage_chapters' => 'Quản lý chapter',
                'manage_comments' => 'Quản lý bình luận',
                'manage_ads' => 'Quản lý quảng cáo',
                'manage_settings' => 'Quản lý cài đặt',
            ];

            return $this->response->setJSON(['success' => true, 'data' => $permissions]);
        }
    }

    /**
     * Lấy thông tin role
     */
    public function getRoleInfo($roleId)
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        try {
            $roleModel = new \App\Models\AdminRoleModel();
            $role = $roleModel->getRoleWithPermissions($roleId);

            if (!$role) {
                return $this->response->setJSON(['success' => false, 'message' => 'Không tìm thấy role']);
            }

            return $this->response->setJSON([
                'success' => true, 
                'data' => [
                    'role' => $role,
                    'permissions' => $role['permissions_array'],
                    'permission_names' => $roleModel->getAllPermissions()
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting role info: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi hệ thống xảy ra']);
        }
    }

    /**
     * Lấy danh sách roles có sẵn
     */
    public function getAvailableRoles()
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        try {
            $roleModel = new \App\Models\AdminRoleModel();
            // Lấy tất cả roles trừ super_admin
            $roles = $roleModel->where('name !=', 'super_admin')->findAll();

            // Add permissions_array cho mỗi role
            foreach ($roles as &$role) {
                $role['permissions_array'] = json_decode($role['permissions'], true) ?? [];
            }

            return $this->response->setJSON(['success' => true, 'data' => $roles]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting available roles: ' . $e->getMessage());
            
            // Fallback roles
            $roles = [
                [
                    'id' => 1,
                    'name' => 'content_admin',
                    'display_name' => 'Content Admin',
                    'permissions_array' => ['manage_manga', 'manage_chapters']
                ],
                [
                    'id' => 2,
                    'name' => 'ui_admin',
                    'display_name' => 'UI Admin', 
                    'permissions_array' => ['manage_ads', 'manage_settings']
                ],
                [
                    'id' => 3,
                    'name' => 'system_admin',
                    'display_name' => 'System Admin',
                    'permissions_array' => ['manage_users']
                ]
            ];

            return $this->response->setJSON(['success' => true, 'data' => $roles]);
        }
    }

    /**
     * Gán quyền cho Admin
     */
    public function assignPermissions($id)
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        $admin = $this->userModel->find($id);
        
        if (!$admin || $admin['is_admin'] != 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không tìm thấy Admin']);
        }

        $permissions = $this->request->getPost('permissions') ?? [];

        try {
            // Update permissions in database
            $updateData = [
                'permissions' => json_encode($permissions),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->userModel->update($id, $updateData)) {
                return $this->response->setJSON([
                    'success' => true, 
                    'message' => 'Cập nhật quyền thành công'
                ]);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi xảy ra']);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error assigning permissions: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi hệ thống xảy ra']);
        }
    }

    /**
     * Lấy thống kê Admin
     */
    public function getStats()
    {
        if (!hasManagerAccess()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Không có quyền']);
        }

        try {
            $stats = [
                'total_admins' => $this->userModel->where('is_admin', 1)->where('is_manager', 0)->countAllResults(),
                'active_admins' => $this->userModel->where('is_admin', 1)->where('is_manager', 0)->where('status', 'active')->countAllResults(),
                'inactive_admins' => $this->userModel->where('is_admin', 1)->where('is_manager', 0)->where('status', 'inactive')->countAllResults(),
                'total_managers' => $this->userModel->where('is_manager', 1)->countAllResults()
            ];

            return $this->response->setJSON(['success' => true, 'data' => $stats]);
        } catch (\Exception $e) {
            log_message('error', 'Error getting admin stats: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Có lỗi hệ thống xảy ra']);
        }
    }
}