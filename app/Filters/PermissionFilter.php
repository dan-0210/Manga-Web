<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');
        
        if (!isLoggedIn()) {
            return redirect()->to('/auth/login')->with('error', 'Vui lòng đăng nhập');
        }
        
        if (!hasAdminAccess()) {
            return redirect()->to('/')->with('error', 'Bạn không có quyền truy cập');
        }
        
        // Lấy permissions từ arguments
        $requiredPermissions = $arguments ? explode(',', $arguments[0]) : [];
        
        if (empty($requiredPermissions)) {
            return null; // Không có permission required
        }
        
        // Kiểm tra user có ít nhất một trong các permissions
        foreach ($requiredPermissions as $permission) {
            if (hasPermission(trim($permission))) {
                return null; // Có quyền, cho phép truy cập
            }
        }
        
        // Không có quyền nào
        return redirect()->back()->with('error', 'Bạn không có quyền thực hiện hành động này');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}