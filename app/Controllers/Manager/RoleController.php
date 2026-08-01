<?php

namespace App\Controllers\Manager;

use App\Controllers\BaseController;
use App\Models\AdminRoleModel;

class RoleController extends BaseController
{
    protected $roleModel;

    public function __construct()
    {
        $this->roleModel = new AdminRoleModel();
        helper(['auth']);
    }

    /**
     * Danh sách roles
     */
    public function index()
    {
        if (!hasPermission('manage_roles')) {
            return redirect()->back()->with('error', 'Bạn không có quyền quản lý phân quyền');
        }

        $data = [
            'title' => 'Quản lý phân quyền',
            'roles' => $this->roleModel->findAll(),
            'permissions' => $this->roleModel->getAllPermissions()
        ];

        return view('manager/role_managing', $data);
    }


    public function edit($id)
    {
        if (!hasPermission('manage_roles')) {
            return redirect()->back()->with('error', 'Bạn không có quyền quản lý phân quyền');
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->back()->with('error', 'Không tìm thấy vai trò');
        }

        // Không cho phép sửa Super Admin
        if ($role['name'] === 'super_admin') {
            return redirect()->back()->with('error', 'Không thể sửa vai trò Super Admin');
        }

        // Decode permissions
        $role['permissions_array'] = json_decode($role['permissions'] ?? '[]', true);

        $data = [
            'title' => 'Sửa vai trò: ' . $role['display_name'],
            'role' => $role,
            'permissions' => $this->roleModel->getAllPermissions(),
            'is_edit' => true
        ];

        return view('manager/role_form', $data);
    }

    public function create()
    {
        if (!hasPermission('manage_roles')) {
            return redirect()->back()->with('error', 'Bạn không có quyền quản lý phân quyền');
        }

        $data = [
            'title' => 'Tạo vai trò mới',
            'permissions' => $this->roleModel->getAllPermissions(),
            'is_edit' => false
        ];

        return view('manager/role_form', $data);
    }

    /**
     * Tạo role mới
     */
    public function store()
    {
        if (!hasPermission('manage_roles')) {
            return redirect()->back()->with('error', 'Bạn không có quyền quản lý phân quyền');
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[admin_roles.name]',
            'display_name' => 'required|min_length[3]|max_length[255]',
            'permissions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        $permissions = $this->request->getPost('permissions');
        if (!is_array($permissions) || empty($permissions)) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Vui lòng chọn ít nhất một quyền');
        }

        $roleData = [
            'name' => $this->request->getPost('name'),
            'display_name' => $this->request->getPost('display_name'),
            'description' => $this->request->getPost('description'),
            'permissions' => json_encode($permissions)
        ];

        try {
            $roleId = $this->roleModel->insert($roleData);
            
            if ($roleId) {
                return redirect()->to('manager/roles')
                               ->with('success', 'Tạo vai trò thành công!');
            } else {
                throw new \Exception('Không thể tạo vai trò');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function update($id)
    {
        if (!hasPermission('manage_roles')) {
            return redirect()->back()->with('error', 'Bạn không có quyền quản lý phân quyền');
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->back()->with('error', 'Không tìm thấy vai trò');
        }

        // Không cho phép sửa Super Admin
        if ($role['name'] === 'super_admin') {
            return redirect()->back()->with('error', 'Không thể sửa vai trò Super Admin');
        }

        $rules = [
            'display_name' => 'required|min_length[3]|max_length[255]',
            'permissions' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        $permissions = $this->request->getPost('permissions');
        if (!is_array($permissions) || empty($permissions)) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Vui lòng chọn ít nhất một quyền');
        }

        $updateData = [
            'display_name' => $this->request->getPost('display_name'),
            'description' => $this->request->getPost('description'),
            'permissions' => json_encode($permissions)
        ];

        try {
            $result = $this->roleModel->update($id, $updateData);
            
            if ($result) {
                return redirect()->to('manager/roles')
                               ->with('success', 'Cập nhật vai trò thành công!');
            } else {
                throw new \Exception('Không thể cập nhật vai trò');
            }
        } catch (\Exception $e) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        if (!hasPermission('manage_roles')) {
            return redirect()->back()->with('error', 'Bạn không có quyền quản lý phân quyền');
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->back()->with('error', 'Không tìm thấy vai trò');
        }

        // Decode permissions và lấy tên đầy đủ
        $permissions = json_decode($role['permissions'] ?? '[]', true);
        $allPermissions = $this->roleModel->getAllPermissions();
        
        $rolePermissions = [];
        foreach ($permissions as $permission) {
            $rolePermissions[$permission] = $allPermissions[$permission] ?? $permission;
        }

        // Đếm số user đang sử dụng role này
        $userModel = new \App\Models\UserModel();
        $usersCount = $userModel->where('role_id', $id)->countAllResults();

        $data = [
            'title' => 'Chi tiết vai trò: ' . $role['display_name'],
            'role' => $role,
            'rolePermissions' => $rolePermissions,
            'usersCount' => $usersCount
        ];

        return view('manager/role_detail', $data);
    }

    public function delete($id)
    {
        if (!hasPermission('manage_roles')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Bạn không có quyền quản lý phân quyền'
            ]);
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Không tìm thấy vai trò'
            ]);
        }

        // Không cho phép xóa Super Admin và một số role quan trọng
        $protectedRoles = ['super_admin', 'manager', 'admin'];
        if (in_array($role['name'], $protectedRoles)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Không thể xóa vai trò hệ thống'
            ]);
        }

        // Kiểm tra xem có admin nào đang sử dụng role này không
        $userModel = new \App\Models\UserModel();
        $usersCount = $userModel->where('role_id', $id)->countAllResults();
        
        if ($usersCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Không thể xóa vai trò này vì có {$usersCount} admin đang sử dụng"
            ]);
        }

        try {
            $result = $this->roleModel->delete($id);
            
            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Xóa vai trò thành công!'
                ]);
            } else {
                throw new \Exception('Không thể xóa vai trò');
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    public function clone($id)
    {
        if (!hasPermission('manage_roles')) {
            return redirect()->back()->with('error', 'Bạn không có quyền quản lý phân quyền');
        }

        $role = $this->roleModel->find($id);
        if (!$role) {
            return redirect()->back()->with('error', 'Không tìm thấy vai trò');
        }

        // Tạo tên mới cho role clone
        $role['name'] = $role['name'] . '_copy';
        $role['display_name'] = $role['display_name'] . ' (Copy)';
        $role['permissions_array'] = json_decode($role['permissions'] ?? '[]', true);

        $data = [
            'title' => 'Tạo vai trò từ: ' . $role['display_name'],
            'role' => $role,
            'permissions' => $this->roleModel->getAllPermissions(),
            'is_edit' => false,
            'is_clone' => true
        ];

        return view('manager/role_form', $data);
    }

    public function getUsersByRole($id)
    {
        if (!hasPermission('manage_roles')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Bạn không có quyền'
            ]);
        }

        try {
            $userModel = new \App\Models\UserModel();
            $users = $userModel->select('id, name, email, created_at')
                              ->where('role_id', $id)
                              ->findAll();

            return $this->response->setJSON([
                'success' => true,
                'users' => $users
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }
}