<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\SubscribeModel;

class SubscribeController extends BaseController
{
    protected $subscribeModel;

    public function __construct()
    {
        $this->subscribeModel = new SubscribeModel();
    }

    public function subscribe()
    {
        // Force JSON response
        $this->response->setContentType('application/json');
        
        log_message('info', '=== SUBSCRIBE REQUEST ===');
        log_message('info', 'Method: ' . $this->request->getMethod());
        log_message('info', 'URI: ' . $this->request->getUri());
        log_message('info', 'Is AJAX: ' . ($this->request->isAJAX() ? 'YES' : 'NO'));
        log_message('info', 'Session logged_in: ' . (session()->get('logged_in') ? 'YES' : 'NO'));
        log_message('info', 'Session user_id: ' . (session()->get('user_id') ?? 'NULL'));
        
        if (!session()->get('logged_in')) {
            log_message('warning', 'Subscribe - User not logged in');
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để theo dõi truyện',
                'redirect' => base_url('auth/login')
            ]);
        }

        $userId = session()->get('user_id');
        $mangaId = $this->request->getPost('manga_id');

        log_message('info', "Subscribe attempt - User: {$userId}, Manga: {$mangaId}");

        if (!$mangaId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ'
            ]);
        }

        try {
            if ($this->subscribeModel->subscribe($userId, $mangaId)) {
                $subscriberCount = $this->subscribeModel->countMangaSubscribers($mangaId);
                
                log_message('info', "Subscribe success - User: {$userId}, Manga: {$mangaId}");
                
                return $this->response->setJSON([
                    'success' => true,
                    'action' => 'subscribed',
                    'message' => 'Đã theo dõi truyện thành công!',
                    'subscriberCount' => $subscriberCount
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Bạn đã theo dõi truyện này rồi'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Subscribe error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi hệ thống xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    public function unsubscribe()
    {
        // Force JSON response
        $this->response->setContentType('application/json');
        
        log_message('info', 'Unsubscribe request received');
        
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng đăng nhập'
            ]);
        }

        $userId = session()->get('user_id');
        $mangaId = $this->request->getPost('manga_id');

        if (!$mangaId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ'
            ]);
        }

        try {
            if ($this->subscribeModel->unsubscribe($userId, $mangaId)) {
                $subscriberCount = $this->subscribeModel->countMangaSubscribers($mangaId);
                
                return $this->response->setJSON([
                    'success' => true,
                    'action' => 'unsubscribed',
                    'message' => 'Đã hủy theo dõi truyện',
                    'subscriberCount' => $subscriberCount
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Có lỗi xảy ra khi hủy theo dõi'
                ]);
            }
        } catch (\Exception $e) {
            log_message('error', 'Unsubscribe error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi hệ thống xảy ra'
            ]);
        }
    }

    public function mySubscribes()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('auth/login')->with('error', 'Vui lòng đăng nhập');
        }

        $userId = session()->get('user_id');
        $subscribes = $this->subscribeModel->getUserSubscribes($userId);
        
        $data = [
            'title' => 'Truyện đang theo dõi',
            'subscribes' => $subscribes,
            'totalSubscribes' => count($subscribes)
        ];
        
        return view('public/my_subscribes', $data);
    }
}