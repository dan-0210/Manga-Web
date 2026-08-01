<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CommentModel;

class UserController extends BaseController
{
    protected $userModel;
    protected $commentModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->commentModel = new CommentModel();
    }

    // ===== ADMIN METHODS =====
    
    /**
     * Admin: Danh sách người dùng
     */
    public function index()
    {
        if (!hasAdminAccess()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }

        $data = [
            'title' => 'Quản lý người dùng',
            'users' => $this->getNormalUsersWithStats() // Thay đổi method này
        ];

        return view('admin/user/user_managing', $data);
    }

    /**
     * Admin: Danh sách người dùng (alias)
     */
    public function list()
    {
        return $this->index();
    }

    private function getNormalUsersWithStats()
    {
        // Chỉ lấy user có is_admin = 0 và is_manager = 0
        $users = $this->userModel
            ->select('users.*, 
                    COUNT(DISTINCT comments.id) as comment_count')
            ->join('comments', 'comments.user_id = users.id', 'left')
            ->where('users.is_admin', 0)
            ->where('users.is_manager', 0)
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC')
            ->findAll();

        return $users;
    }

    /**
     * Admin: Cập nhật trạng thái người dùng
     */
    public function updateStatus($userId)
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        try {
            $user = $this->userModel->find($userId);
            
            if (!$user) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Không tìm thấy người dùng'
                ]);
            }

            // Không thể thay đổi trạng thái admin khác
            if ($user['is_admin'] && $user['id'] != session()->get('user_id')) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Không thể thay đổi trạng thái admin khác'
                ]);
            }

            $status = $this->request->getPost('status');
            $validStatuses = ['active', 'inactive', 'banned'];
            
            if (!in_array($status, $validStatuses)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Trạng thái không hợp lệ'
                ]);
            }

            // Cập nhật trạng thái
            $this->userModel->update($userId, ['status' => $status]);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Cập nhật trạng thái thành công'
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error updating user status: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Admin: Xóa người dùng
     */
    public function delete($userId)
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        try {
            $user = $this->userModel->find($userId);
            
            if (!$user) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Không tìm thấy người dùng'
                ]);
            }

            // Không thể xóa chính mình
            if ($user['id'] == session()->get('user_id')) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Không thể xóa tài khoản của chính mình'
                ]);
            }

            if ($this->userModel->delete($userId)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Xóa người dùng thành công'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Có lỗi xảy ra khi xóa người dùng'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error deleting user: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Admin: Tạo người dùng mới
     */
    public function create()
    {
        if (!hasAdminAccess()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }

        $data = [
            'title' => 'Thêm người dùng mới'
        ];

        return view('admin/user/create_user', $data);
    }

    /**
     * Admin: Lưu người dùng mới
     */
    public function store()
    {
        try {
            if (!hasAdminAccess()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Không có quyền truy cập'
                ]);
            }

            $rules = [
                'name' => [
                    'rules' => 'required|min_length[2]|max_length[100]',
                    'errors' => [
                        'required' => 'Vui lòng nhập tên hiển thị',
                        'min_length' => 'Tên hiển thị phải có ít nhất 2 ký tự',
                        'max_length' => 'Tên hiển thị không được vượt quá 100 ký tự'
                    ]
                ],
                'email' => [
                    'rules' => 'required|valid_email|is_unique[users.email]',
                    'errors' => [
                        'required' => 'Vui lòng nhập email',
                        'valid_email' => 'Email không hợp lệ',
                        'is_unique' => 'Email này đã được sử dụng'
                    ]
                ],
                'password' => [
                    'rules' => 'required|min_length[6]',
                    'errors' => [
                        'required' => 'Vui lòng nhập mật khẩu',
                        'min_length' => 'Mật khẩu phải có ít nhất 6 ký tự'
                    ]
                ]
            ];
            $validation = \Config\Services::validation();
            $validation->setRules($rules);
            
            if (!$validation->withRequest($this->request)->run()) {
                log_message('info', 'Validation failed: ' . json_encode($validation->getErrors()));
                log_message('info', 'POST data: ' . json_encode($this->request->getPost()));
                
                session()->setFlashdata('errors', $validation->getErrors());
                return redirect()->back()->withInput();
            }

            $userData = [
                'name' => trim($this->request->getPost('name')),
                'email' => trim($this->request->getPost('email')),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
                'status' => $this->request->getPost('status') ?: 'active',
                'is_admin' => $this->request->getPost('is_admin') ? 1 : 0,
                'is_manager' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            log_message('info', 'Inserting user data: ' . json_encode($userData));

            $this->userModel->skipValidation(true);
            $result = $this->userModel->insert($userData);
            $this->userModel->skipValidation(false);

            if ($result) {
                log_message('info', 'User created successfully with ID: ' . $result);
                session()->setFlashdata('success', 'Thêm người dùng thành công!');
                return redirect()->to('admin/users');
            } else {
                $errors = $this->userModel->errors();
                log_message('error', 'Failed to create user: ' . json_encode($errors));
                
                session()->setFlashdata('error', 'Không thể tạo người dùng: ' . implode(', ', $errors ?: ['Lỗi không xác định']));
                return redirect()->back()->withInput();
            }

        } catch (\Exception $e) {
            log_message('error', 'Exception in UserController::store: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            session()->setFlashdata('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Admin: Sửa người dùng
     */
    public function edit($userId)
    {
        if (!hasAdminAccess()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }

        $user = $this->userModel->find($userId);
        
        if (!$user) {
            session()->setFlashdata('error', 'Không tìm thấy người dùng');
            return redirect()->to('admin/users');
        }

        $data = [
            'title' => 'Sửa thông tin người dùng',
            'user' => $user
        ];

        return view('admin/user/edit_user', $data);
    }

    /**
     * Admin: Cập nhật người dùng
     */
    public function updateUser($userId)
    {
        if (!hasAdminAccess()) {
            session()->setFlashdata('error', 'Không có quyền truy cập');
            return redirect()->to('admin/users');
        }

        $user = $this->userModel->find($userId);
        
        if (!$user) {
            session()->setFlashdata('error', 'Không tìm thấy người dùng');
            return redirect()->to('admin/users');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'name' => [
                'rules' => 'required|min_length[2]|max_length[100]',
                'errors' => [
                    'required' => 'Tên hiển thị không được để trống',
                    'min_length' => 'Tên hiển thị phải có ít nhất 2 ký tự',
                    'max_length' => 'Tên hiển thị không được vượt quá 100 ký tự'
                ]
            ],
            'email' => [
                'rules' => "required|valid_email|is_unique[users.email,id,{$userId}]",
                'errors' => [
                    'required' => 'Email không được để trống',
                    'valid_email' => 'Email không hợp lệ',
                    'is_unique' => 'Email này đã được sử dụng'
                ]
            ],
            'password' => [
                'rules' => 'permit_empty|min_length[6]',
                'errors' => [
                    'min_length' => 'Mật khẩu phải có ít nhất 6 ký tự'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            session()->setFlashdata('errors', $validation->getErrors());
            return redirect()->back()->withInput();
        }

        try {
            $userData = [
                'name' => trim($this->request->getPost('name')),
                'email' => trim($this->request->getPost('email')),
                'status' => $this->request->getPost('status') ?: 'active',
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $password = $this->request->getPost('password');
            if (!empty($password)) {
                $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            log_message('info', 'Updating user ' . $userId . ' with data: ' . json_encode($userData));

            $this->userModel->skipValidation(true);
            $result = $this->userModel->update($userId, $userData);
            $this->userModel->skipValidation(false);

            if ($result !== false) {
                session()->setFlashdata('success', 'Cập nhật người dùng thành công!');
                return redirect()->to('admin/users');
            } else {
                $errors = $this->userModel->errors();
                log_message('error', 'User update failed: ' . json_encode($errors));
                
                if (!empty($errors)) {
                    session()->setFlashdata('error', 'Có lỗi validation: ' . implode(', ', $errors));
                } else {
                    session()->setFlashdata('error', 'Không thể cập nhật người dùng. Vui lòng thử lại.');
                }
                
                return redirect()->back()->withInput();
            }

        } catch (\Exception $e) {
            log_message('error', 'Error updating user: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            session()->setFlashdata('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }
    // ===== USER METHODS (existing) =====

       // Cài đặt thông tin cá nhân
        public function settings()
        {
            $userId = session()->get('user_id');
            $user = $this->userModel->find($userId);

            if (!$user) {
                return redirect()->to('/')->with('error', 'Không tìm thấy thông tin người dùng');
            }

            return view('authen/profile', [
                'user' => $user,
                'title' => 'Cài đặt tài khoản'
            ]);
        }

        // Đổi mật khẩu
        public function changePassword()
        {
            $validation = \Config\Services::validation();
            $rules = [
                'current_password' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Vui lòng nhập mật khẩu hiện tại'
                    ]
                ],
                'new_password' => [
                    'rules' => 'required|min_length[6]',
                    'errors' => [
                        'required' => 'Vui lòng nhập mật khẩu mới',
                        'min_length' => 'Mật khẩu phải có ít nhất 6 ký tự'
                    ]
                ],
                'confirm_password' => [
                    'rules' => 'required|matches[new_password]',
                    'errors' => [
                        'required' => 'Vui lòng xác nhận mật khẩu mới',
                        'matches' => 'Mật khẩu xác nhận không khớp'
                    ]
                ]
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()
                                ->with('errors', $validation->getErrors())
                                ->withInput();
            }

            $userId = session()->get('user_id');
            $user = $this->userModel->find($userId);
            
            // Verify current password
            if (!password_verify($this->request->getPost('current_password'), $user['password'])) {
                return redirect()->back()
                                ->with('error', 'Mật khẩu hiện tại không đúng')
                                ->withInput();
            }

            // Update password
            $this->userModel->update($userId, [
                'password' => password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT)
            ]);

            return redirect()->back()->with('success', 'Đổi mật khẩu thành công');
        }

        // Cập nhật thông tin cá nhân
    public function update()
        {
            // Kiểm tra đăng nhập
            $userId = session()->get('user_id');
            if (!$userId) {
                return redirect()->to('auth/login')->with('error', 'Vui lòng đăng nhập');
            }

            $validation = \Config\Services::validation();
            $rules = [
                'username' => [
                    'errors' => [
                        'min_length' => 'Tên hiển thị phải có ít nhất 3 ký tự',
                        'max_length' => 'Tên hiển thị không được vượt quá 50 ký tự'
                    ]
                ]
            ];

            if (!$this->validate($rules)) {
                return redirect()->back()
                                ->with('errors', $validation->getErrors())
                                ->withInput();
            }

            try {
                $username = trim($this->request->getPost('username'));
                
                // Log for debugging
                log_message('info', 'Updating user ' . $userId . ' with username: ' . $username);
                
                $updateData = [
                    'name' => $username,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $result = $this->userModel->update($userId, $updateData);

                if ($result !== false) {
                    // Update session data
                    session()->set('user_name', $username);
                    
                    log_message('info', 'User profile updated successfully for user: ' . $userId);
                    return redirect()->back()->with('success', 'Cập nhật thông tin thành công');
                } else {
                    $errors = $this->userModel->errors();
                    log_message('error', 'User update failed: ' . json_encode($errors));
                    return redirect()->back()
                                    ->with('error', 'Có lỗi xảy ra khi cập nhật thông tin: ' . implode(', ', $errors))
                                    ->withInput();
                }

            } catch (\Exception $e) {
                log_message('error', '[User Update] ' . $e->getMessage());
                log_message('error', '[User Update] Stack trace: ' . $e->getTraceAsString());
                return redirect()->back()
                                ->with('error', 'Có lỗi xảy ra khi cập nhật thông tin: ' . $e->getMessage())
                                ->withInput();
            }
        }

    public function uploadAvatar()
    {
        // Set JSON response
        $this->response->setContentType('application/json');
        
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng đăng nhập'
            ]);
        }

        $userId = session()->get('user_id');
        $avatar = $this->request->getFile('avatar');

        if (!$avatar || !$avatar->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng chọn file ảnh hợp lệ'
            ]);
        }

        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($avatar->getMimeType(), $allowedTypes)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Chỉ chấp nhận file ảnh JPG, PNG, GIF'
            ]);
        }

        // Validate file size (2MB)
        if ($avatar->getSize() > 2 * 1024 * 1024) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kích thước file không được vượt quá 2MB'
            ]);
        }

        try {
            // ✅ SỬA: Lưu file vào thư mục public/uploads/avatars/
            $uploadPath = FCPATH . 'uploads/avatars/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            // Generate unique filename
            $newName = $userId . '_' . time() . '.' . $avatar->getExtension();
            
            if ($avatar->move($uploadPath, $newName)) {
                // ✅ SỬA: Đường dẫn avatar để lưu vào DB (relative path)
                $avatarUrl = 'uploads/avatars/' . $newName;
                
                // Delete old avatar if exists
                $oldUser = $this->userModel->find($userId);
                if ($oldUser && !empty($oldUser['avatar'])) {
                    $oldAvatarPath = FCPATH . $oldUser['avatar'];
                    if (file_exists($oldAvatarPath)) {
                        unlink($oldAvatarPath);
                    }
                }
                
                // Update user avatar in database
                $this->userModel->update($userId, ['avatar' => $avatarUrl]);
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Cập nhật avatar thành công!',
                    'avatar_url' => base_url($avatarUrl) // ✅ SỬA: Trả về full URL
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Không thể tải lên file'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Avatar upload error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi hệ thống xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    // SỬA method removeAvatar() trong UserController:
    public function removeAvatar()
    {
        // Set JSON response
        $this->response->setContentType('application/json');
        
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng đăng nhập'
            ]);
        }

        $userId = session()->get('user_id');
        
        try {
            $user = $this->userModel->find($userId);
            
            if ($user && !empty($user['avatar'])) {
                // ✅ SỬA: Delete avatar file từ thư mục public
                $avatarPath = FCPATH . $user['avatar'];
                if (file_exists($avatarPath)) {
                    unlink($avatarPath);
                    log_message('info', 'Deleted avatar file: ' . $avatarPath);
                }
                
                // Update database
                $this->userModel->update($userId, ['avatar' => null]);
                
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Xóa avatar thành công!'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Không có avatar để xóa'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Remove avatar error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi hệ thống xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    // SỬA method profile() để truyền đúng dữ liệu avatar:
    public function profile()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/')->with('error', 'Không tìm thấy thông tin người dùng');
        }

        $userData = [
            'id' => $user['id'],                        
            'username' => $user['name'] ?? 'N/A',
            'email' => $user['email'] ?? 'N/A',
            'avatar' => $user['avatar'] ?? null,         
            'created_at' => $user['created_at'] ?? date('Y-m-d H:i:s'),
            'is_admin' => $user['is_admin'] ?? 0,
            'last_login' => $user['last_login'] ?? null,
            'comment_count' => $this->commentModel
                ->where('user_id', $userId)
                ->countAllResults()
        ];

        return view('authen/profile', [
            'user' => $userData,
            'title' => 'Thông tin cá nhân'
        ]);
    }
}