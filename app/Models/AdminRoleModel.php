<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminRoleModel extends Model
{
    protected $table = 'admin_roles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'name', 'display_name', 'description', 'permissions'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[100]|is_unique[admin_roles.name,id,{id}]',
        'display_name' => 'required|min_length[3]|max_length[255]',
        'permissions' => 'required',
    ];

    /**
     * Lấy tất cả permissions có thể
     */
    public function getAllPermissions()
    {
        return [
            'manage_users' => 'Quản lý người dùng',
            'manage_admins' => 'Quản lý admin',
            'manage_content' => 'Quản lý nội dung chung',
            'manage_manga' => 'Quản lý truyện',
            'manage_chapters' => 'Quản lý chapter',
            'manage_comments' => 'Quản lý bình luận',
            'manage_ads' => 'Quản lý quảng cáo',
            'manage_settings' => 'Quản lý cài đặt',
            'view_reports' => 'Xem báo cáo',
            'manage_roles' => 'Quản lý phân quyền',
            'system_config' => 'Cấu hình hệ thống'
        ];
    }

    /**
     * Kiểm tra role có permission không
     */
    public function hasPermission($roleId, $permission)
    {
        $role = $this->find($roleId);
        if (!$role) return false;

        $permissions = json_decode($role['permissions'], true);
        return in_array($permission, $permissions ?? []);
    }

    /**
     * Lấy role với permissions
     */
    public function getRoleWithPermissions($roleId)
    {
        $role = $this->find($roleId);
        if (!$role) return null;

        $role['permissions_array'] = json_decode($role['permissions'], true) ?? [];
        return $role;
    }
}