<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Config\Database;

class ForgotPasswordController extends BaseController
{
    public function index()
    {
        return view('authen/forgot_password');

    }

    public function processForgot()
    {
        helper(['form', 'url']);

        $email = $this->request->getPost('email');

        // Kết nối database
        $db = Database::connect();
        $builder = $db->table('users');
        $user = $builder->where('email', $email)->get()->getRow();

        if ($user) {
            // Tạo mật khẩu mới ngẫu nhiên
            $newPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            // Cập nhật mật khẩu mới vào database
            $builder->where('email', $email)->update(['password' => $hashedPassword]);

            // Load thư viện PHPMailer
            require_once(APPPATH . '../vendor/autoload.php');

            $mail = new PHPMailer(true);

            try {
                // Cấu hình SMTP Gmail
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'quinquin141005@gmail.com'; // Thay bằng email thật
                $mail->Password = 'idbx wymg fowl wrsv'; // Mật khẩu ứng dụng
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->CharSet = 'UTF-8';
$mail->Encoding = 'base64';
$mail->isHTML(true);
$mail->Subject = '=?UTF-8?B?' . base64_encode('Mật khẩu mới từ Manga-7') . '?=';

                $mail->setFrom('quinquin141005@gmail.com', 'Manga-7');
                $mail->addAddress($email, $user->name ?? 'Người dùng');
                $mail->isHTML(true);
                $mail->Subject = 'Mật khẩu mới từ Manga-7';
                $mail->Body    = "<p>Chào <strong>{$user->name}</strong>,</p>
                                  <p>Mật khẩu mới của bạn là: <strong>$newPassword</strong></p>
                                  <p>Vui lòng đăng nhập và đổi mật khẩu ngay sau đó.</p>";

                $mail->send();
                return redirect()->back()->with('success', 'Mật khẩu mới đã được gửi tới email của bạn. Hãy quay lại trang đăng nhập!');
            } catch (Exception $e) {
                return redirect()->back()->with('error', 'Không thể gửi mail. Lỗi: ' . $mail->ErrorInfo);
            }
        } else {
            return redirect()->back()->with('error', 'Email không tồn tại trong hệ thống.');
        }
    }
}
