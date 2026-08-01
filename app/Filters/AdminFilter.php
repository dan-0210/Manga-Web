<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Kiểm tra đăng nhập
        if (!$session->get('user_id')) {
            $session->setFlashdata('error', 'Vui lòng đăng nhập để tiếp tục');
            return redirect()->to('/login');
        }
        
        // Kiểm tra quyền Admin hoặc Manager
        $isAdmin = $session->get('is_admin') == 1;
        $isManager = $session->get('is_manager') == 1;
        
        if (!$isAdmin && !$isManager) {
            $session->setFlashdata('error', 'Bạn không có quyền truy cập khu vực quản trị');
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }
        
        // Kiểm tra trạng thái tài khoản
        if ($session->get('status') !== 'active') {
            $session->setFlashdata('error', 'Tài khoản của bạn không ở trạng thái hoạt động');
            return redirect()->to('/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}