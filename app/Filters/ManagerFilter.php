<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class ManagerFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Kiểm tra đăng nhập
        if (!$session->get('user_id')) {
            $session->setFlashdata('error', 'Vui lòng đăng nhập để tiếp tục');
            return redirect()->to('/login');
        }
        
        // Kiểm tra quyền Manager
        if ($session->get('is_manager') != 1) {
            $session->setFlashdata('error', 'Chỉ Manager mới có quyền truy cập chức năng này');
            
            // Nếu là Admin thì redirect về admin panel
            if ($session->get('is_admin') == 1) {
                return redirect()->to('/admin')->with('error', 'Chức năng này chỉ dành cho Manager');
            }
            
            // Nếu là user thường thì về trang chủ
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }
        
        // Kiểm tra trạng thái tài khoản
        if ($session->get('status') !== 'active') {
            $session->setFlashdata('error', 'Tài khoản Manager không ở trạng thái hoạt động');
            return redirect()->to('/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}