<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Kiểm tra đăng nhập
        if (!$session->get('user_id')) {
            $session->setFlashdata('error', 'Vui lòng đăng nhập để tiếp tục');
            return redirect()->to('/login');
        }
        
        // Kiểm tra trạng thái tài khoản
        if ($session->get('status') === 'inactive') {
            $session->setFlashdata('error', 'Tài khoản của bạn đã bị vô hiệu hóa');
            return redirect()->to('/login');
        }
        
        if ($session->get('status') === 'banned') {
            $session->setFlashdata('error', 'Tài khoản của bạn đã bị cấm');
            return redirect()->to('/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}