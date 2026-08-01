<?php

namespace App\Controllers\Authen;

use App\Models\UserModel;
use CodeIgniter\Controller;

class LoginController extends Controller
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
    }

    public function index()
    {
        // Redirect if already logged in
        if ($this->session->get('logged_in')) {
            return redirect()->to('/');
        }

        helper('form');
        return view('authen/login_form');
    }

    public function authenticate()
    {
        // Validation rules
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Email không tồn tại trong hệ thống');
        }

        if (!password_verify($password, $user['password'])) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Mật khẩu không chính xác');
        }

        // Kiểm tra trạng thái tài khoản
        if (isset($user['status']) && $user['status'] !== 'active') {
            $message = $user['status'] === 'banned' ? 'Tài khoản đã bị cấm' : 'Tài khoản không hoạt động';
            return redirect()->back()
                           ->withInput()
                           ->with('error', $message);
        }

        // Set session data - ĐÂY LÀ PHẦN QUAN TRỌNG
        $sessionData = [
            'user_id' => $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'avatar' => $user['avatar'] ?? null,
            'status' => $user['status'] ?? 'active',
            'logged_in' => true,
            
            // QUAN TRỌNG: Phải set đúng tên field như trong helper
            'is_admin' => (int)($user['is_admin'] ?? 0),
            'is_manager' => (int)($user['is_manager'] ?? 0),
            
            // Giữ lại field cũ để tương thích
            'isAdmin' => (bool)($user['is_admin'] ?? false),
        ];

        $this->session->set($sessionData);

        // Cập nhật last_login
        $this->userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        // Debug log (chỉ trong development)
        if (ENVIRONMENT === 'development') {
            log_message('debug', 'User login - Session data: ' . print_r($sessionData, true));
        }

        if ($user['is_manager']) {
            return redirect()->to('manager/admin-management')
                    ->with('success', 'Chào mừng ' . $user['name'] . '!');
        } elseif ($user['is_admin']) {
            return redirect()->to('admin/manga')
                    ->with('success', 'Chào mừng Admin ' . $user['name'] . '!');
        }

        // User thường redirect về trang chủ
        return redirect()->to('/')
                        ->with('success', 'Đăng nhập thành công, ' . $user['name'] . '!');
    }

    public function logout()
    {
        // Lấy tên user trước khi destroy session
        $userName = $this->session->get('user_name');
        
        $this->session->destroy();
        
        return redirect()->to('/')
                        ->with('success', 'Đăng xuất thành công' . ($userName ? ', ' . $userName : '') . '!');
    }

    /**
     * Kiểm tra thông tin đăng nhập (cho API hoặc AJAX)
     */
    public function checkAuth()
    {
        helper('auth');
        
        $response = [
            'logged_in' => isLoggedIn(),
            'user' => getCurrentUser(),
            'role' => getUserRole()
        ];
        
        return $this->response->setJSON($response);
    }
}