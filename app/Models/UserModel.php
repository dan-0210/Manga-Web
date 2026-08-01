<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name', 
        'email', 
        'password', 
        'avatar',
        'is_admin',
        'is_manager', 
        'role_id',
        'last_login',
        'status',
        'created_at', 
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $dateFormat = 'datetime';

    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[100]',
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
        'is_admin' => 'permit_empty|in_list[0,1]',
        'is_manager' => 'permit_empty|in_list[0,1]',
        'role_id' => 'permit_empty|integer',
        'status' => 'permit_empty|in_list[active,inactive,banned]'
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Vui lòng nhập tên hiển thị',
            'min_length' => 'Tên hiển thị phải có ít nhất 2 ký tự',
            'max_length' => 'Tên hiển thị không được vượt quá 100 ký tự'
        ],
        'email' => [
            'required' => 'Vui lòng nhập email',
            'valid_email' => 'Email không hợp lệ',
            'is_unique' => 'Email này đã được sử dụng'
        ],
        'password' => [
            'required' => 'Vui lòng nhập mật khẩu',
            'min_length' => 'Mật khẩu phải có ít nhất 6 ký tự'
        ],
        'role_id' => [
            'integer' => 'Role ID phải là số nguyên'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['hashPassword', 'setDefaultValues'];
    protected $beforeUpdate = ['hashPasswordOnUpdate'];

    /**
     * Hash password before insert
     */
    protected function hashPassword(array $data)
    {
        if (!isset($data['data']['password'])) {
            return $data;
        }

        // Không hash nếu password đã được hash rồi
        if (strlen($data['data']['password']) === 60 && strpos($data['data']['password'], '$2y$') === 0) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        return $data;
    }

    /**
     * Hash password before update (chỉ khi có password)
     */
    protected function hashPasswordOnUpdate(array $data)
    {
        if (!isset($data['data']['password'])) {
            return $data;
        }

        // Không hash nếu password đã được hash rồi
        if (strlen($data['data']['password']) === 60 && strpos($data['data']['password'], '$2y$') === 0) {
            return $data;
        }

        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        return $data;
    }

    /**
     * Set default values for new users
     */
    protected function setDefaultValues(array $data)
    {
        // Set default status
        if (!isset($data['data']['status'])) {
            $data['data']['status'] = 'active';
        }
        
        // Set default is_admin và is_manager
        if (!isset($data['data']['is_admin'])) {
            $data['data']['is_admin'] = 1;
        }
        if (!isset($data['data']['is_manager'])) {
            $data['data']['is_manager'] = 0;
        }
        
          if (!isset($data['data']['role_id'])) {
            if (isset($data['data']['is_admin']) && $data['data']['is_admin'] == 1) {
                $data['data']['role_id'] = 1;
            } elseif (isset($data['data']['is_manager']) && $data['data']['is_manager'] == 1) {
                $data['data']['role_id'] = 0;
            } else {
                $data['data']['role_id'] = 4;
            }
        }
        
        return $data;
    }

    /**
     * Find user by email
     */
    public function findByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    /**
     * Verify password
     */
    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    /**
     * Login method - authenticate user
     */
    public function authenticate($email, $password)
    {
        $user = $this->findByEmail($email);

        if (!$user) {
            log_message('info', 'Login failed: User not found for email ' . $email);
            return false;
        }

        if (!$this->verifyPassword($password, $user['password'])) {
            log_message('info', 'Login failed: Invalid password for email ' . $email);
            return false;
        }

        // Kiểm tra status
        if (isset($user['status']) && $user['status'] !== 'active') {
            log_message('info', 'Login failed: Inactive user ' . $email);
            return false;
        }

        // Update last login
        $this->updateLastLogin($user['id']);

        log_message('info', 'Login successful for user ' . $email);
        return $user;
    }

    /**
     * Update last login timestamp
     */
    public function updateLastLogin($userId)
    {
        return $this->update($userId, [
            'last_login' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Lấy user với role information
     */
    public function getUserWithRole($userId)
    {
        return $this->select('users.*, admin_roles.name as role_name, admin_roles.display_name as role_display, admin_roles.permissions')
                    ->join('admin_roles', 'admin_roles.id = users.role_id', 'left')
                    ->where('users.id', $userId)
                    ->first();
    }

    /**
     * Lấy tất cả admin với roles
     */
    public function getAdminsWithRoles()
    {
        return $this->select('users.*, admin_roles.name as role_name, admin_roles.display_name as role_display, admin_roles.permissions')
                    ->join('admin_roles', 'admin_roles.id = users.role_id', 'left')
                    ->where('users.is_admin', 1)
                    ->orderBy('users.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Lấy tất cả users với roles (bao gồm cả non-admin)
     */
    public function getUsersWithRoles($limit = 0, $offset = 0)
    {
        $builder = $this->select('users.*, admin_roles.name as role_name, admin_roles.display_name as role_display, admin_roles.permissions')
                        ->join('admin_roles', 'admin_roles.id = users.role_id', 'left')
                        ->orderBy('users.created_at', 'DESC');
        
        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    /**
     * Kiểm tra user có permission không
     */
    public function hasPermission($userId, $permission)
    {
        $user = $this->getUserWithRole($userId);
        if (!$user || !$user['permissions']) return false;

        // Super Admin có tất cả quyền
        if ($user['role_name'] === 'super_admin') return true;

        $permissions = json_decode($user['permissions'], true);
        return in_array($permission, $permissions ?? []);
    }

    /**
     * Kiểm tra user có phải admin không với role check
     */
    public function isAdmin($userId)
    {
        $user = $this->find($userId);
        return $user && ($user['is_admin'] == 1 || $user['is_manager'] == 1);
    }

    /**
     * Kiểm tra user có phải manager không
     */
    public function isManager($userId)
    {
        $user = $this->find($userId);
        return $user && $user['is_manager'] == 1;
    }

    /**
     * Lấy admin theo role
     */
    public function getAdminsByRole($roleId)
    {
        return $this->where('is_admin', 1)
                    ->where('role_id', $roleId)
                    ->findAll();
    }

    /**
     * Cập nhật role cho user
     */
    public function updateUserRole($userId, $roleId)
    {
        return $this->update($userId, ['role_id' => $roleId]);
    }

    /**
     * Lấy thống kê admin theo role
     */
    public function getAdminStatsByRole()
    {
        return $this->select('admin_roles.display_name as role_name, COUNT(users.id) as count')
                    ->join('admin_roles', 'admin_roles.id = users.role_id', 'left')
                    ->where('users.is_admin', 1)
                    ->groupBy('users.role_id')
                    ->findAll();
    }

    /**
     * Override findAll to ensure safe data với role support
     */
    public function findAll($limit = 0, $offset = 0)
    {
        $users = parent::findAll($limit, $offset);
        
        // Đảm bảo các key cần thiết tồn tại
        foreach ($users as &$user) {
            $user['last_login'] = $user['last_login'] ?? null;
            $user['status'] = $user['status'] ?? 'active';
            $user['avatar'] = $user['avatar'] ?? null;
            $user['is_admin'] = $user['is_admin'] ?? 0;
            $user['is_manager'] = $user['is_manager'] ?? 0;
            $user['role_id'] = $user['role_id'] ?? null;
        }
        return $users;
    }

    /**
     * Override find to ensure safe data với role support
     */
    public function find($id = null)
    {
        $user = parent::find($id);
        
        if ($user && is_array($user)) {
            $user['last_login'] = $user['last_login'] ?? null;
            $user['status'] = $user['status'] ?? 'active';
            $user['avatar'] = $user['avatar'] ?? null;
            $user['is_admin'] = $user['is_admin'] ?? 0;
            $user['is_manager'] = $user['is_manager'] ?? 0;
            $user['role_id'] = $user['role_id'] ?? null;
        }
        return $user;
    }

    /**
     * Tạo admin mới với role
     */
    public function createAdmin($data)
    {
        // Đảm bảo là admin
        $data['is_admin'] = 1;
        
        // Nếu không có role_id, set default là content_admin
        if (!isset($data['role_id']) || empty($data['role_id'])) {
            $roleModel = new \App\Models\AdminRoleModel();
            $defaultRole = $roleModel->where('name', 'content_admin')->first();
            $data['role_id'] = $defaultRole ? $defaultRole['id'] : 1; // Fallback to super admin
        }

        return $this->insert($data);
    }

    /**
     * Lấy admin theo permissions
     */
    public function getAdminsByPermission($permission)
    {
        return $this->select('users.*, admin_roles.permissions')
                    ->join('admin_roles', 'admin_roles.id = users.role_id', 'inner')
                    ->where('users.is_admin', 1)
                    ->where('users.status', 'active')
                    ->findAll();
    }

    /**
     * Kiểm tra email đã tồn tại chưa (trừ user hiện tại)
     */
    public function isEmailUnique($email, $excludeId = null)
    {
        $builder = $this->where('email', $email);
        
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        
        return $builder->countAllResults() === 0;
    }

    /**
     * Lấy danh sách admin với filter
     */
    public function getAdminsWithFilter($role = null, $status = null, $search = null)
    {
        $builder = $this->select('users.*, admin_roles.name as role_name, admin_roles.display_name as role_display')
                        ->join('admin_roles', 'admin_roles.id = users.role_id', 'left')
                        ->where('users.is_admin', 1);

        if ($role) {
            $builder->where('users.role_id', $role);
        }

        if ($status) {
            $builder->where('users.status', $status);
        }

        if ($search) {
            $builder->groupStart()
                   ->like('users.name', $search)
                   ->orLike('users.email', $search)
                   ->groupEnd();
        }

        return $builder->orderBy('users.created_at', 'DESC')
                      ->findAll();
    }

    /**
     * Đếm admin theo trạng thái
     */
    public function countAdminsByStatus()
    {
        $result = $this->select('status, COUNT(*) as count')
                      ->where('is_admin', 1)
                      ->groupBy('status')
                      ->findAll();

        $stats = [
            'active' => 0,
            'inactive' => 0,
            'banned' => 0
        ];

        foreach ($result as $row) {
            $stats[$row['status']] = $row['count'];
        }

        return $stats;
    }

    public function getNormalUsers($limit = 0, $offset = 0)
    {
        $builder = $this->select('users.*, 
                                COUNT(DISTINCT comments.id) as comment_count')
                        ->join('comments', 'comments.user_id = users.id', 'left')
                        ->where('users.is_admin', 0)
                        ->where('users.is_manager', 0)
                        ->groupBy('users.id')
                        ->orderBy('users.created_at', 'DESC');
        
        if ($limit > 0) {
            $builder->limit($limit, $offset);
        }
        
        return $builder->findAll();
    }

    public function countNormalUsersByStatus()
    {
        $result = $this->select('status, COUNT(*) as count')
                    ->where('is_admin', 0)
                    ->where('is_manager', 0)
                    ->groupBy('status')
                    ->findAll();

        $stats = [
            'active' => 0,
            'inactive' => 0,
            'banned' => 0
        ];

        foreach ($result as $row) {
            $stats[$row['status']] = $row['count'];
        }

        return $stats;
    }
}