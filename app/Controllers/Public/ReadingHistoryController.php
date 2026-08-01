<?php

namespace App\Controllers\Public;

use App\Models\ReadingHistoryModel;
use CodeIgniter\Controller;

class ReadingHistoryController extends Controller
{
    protected $readingHistoryModel;

    public function __construct()
    {
        $this->readingHistoryModel = new ReadingHistoryModel();
    }

    /**
     * Hiển thị trang lịch sử đọc
     */
    public function index()
    {
        // Kiểm tra đăng nhập
        if (!session()->get('logged_in')) {
            return redirect()->to('auth/login')->with('error', 'Vui lòng đăng nhập để xem lịch sử đọc');
        }

        $userId = session()->get('user_id');
        
        // Lấy lịch sử đọc
        $histories = $this->readingHistoryModel->getUserReadingHistory($userId);
        
        // Lấy thống kê
        $stats = $this->readingHistoryModel->getUserReadingStats($userId);

        return view('user/reading_history', [
            'histories' => $histories,
            'stats' => $stats
        ]);
    }

    /**
     * API: Cập nhật lịch sử đọc (AJAX)
     */
    public function updateHistory()
    {
        // Kiểm tra đăng nhập
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng đăng nhập'
            ]);
        }

        $userId = session()->get('user_id');
        $mangaId = $this->request->getPost('manga_id');
        $chapterId = $this->request->getPost('chapter_id');
        $chapterNumber = $this->request->getPost('chapter_number');
        $progress = $this->request->getPost('progress') ?? 0;

        // Validate input
        if (!$mangaId || !$chapterId || !$chapterNumber) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ'
            ]);
        }

        // Cập nhật lịch sử
        $result = $this->readingHistoryModel->updateReadingHistory(
            $userId, 
            $mangaId, 
            $chapterId, 
            $chapterNumber, 
            $progress
        );

        if ($result) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Đã cập nhật lịch sử đọc'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi cập nhật lịch sử'
            ]);
        }
    }

    /**
     * Xóa 1 item khỏi lịch sử
     */
    public function deleteHistory($historyId)
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng đăng nhập'
            ]);
        }

        $userId = session()->get('user_id');
        
        // Kiểm tra quyền sở hữu
        $history = $this->readingHistoryModel->find($historyId);
        if (!$history || $history['user_id'] != $userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Không có quyền xóa lịch sử này'
            ]);
        }

        if ($this->readingHistoryModel->delete($historyId)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Đã xóa khỏi lịch sử'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa'
            ]);
        }
    }

    /**
     * Xóa toàn bộ lịch sử của user
     */
    public function clearAllHistory()
    {
        if (!session()->get('logged_in')) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vui lòng đăng nhập'
            ]);
        }

        $userId = session()->get('user_id');
        
        if ($this->readingHistoryModel->where('user_id', $userId)->delete()) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Đã xóa toàn bộ lịch sử đọc'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa lịch sử'
            ]);
        }
    }
}
