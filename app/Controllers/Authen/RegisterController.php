<?php

namespace App\Controllers\Authen;

use App\Models\UserModel;
use CodeIgniter\Controller;

class RegisterController extends Controller
{
    public function showForm()
    {
        // Redirect if already logged in
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('authen/register_form');
    }

    public function register()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[50]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]' 
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->save([
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_admin' => 0,
            'is_manager' => 0,
        ]);

        return redirect()->to('auth/login')
                        ->with('success', 'Đăng ký thành công! Vui lòng đăng nhập.');
    }

    public function terms()
    {
        return view('authen/terms');
    }
}
