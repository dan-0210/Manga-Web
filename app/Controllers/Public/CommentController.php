<?php

namespace App\Controllers\Public;

use App\Models\CommentModel;
use CodeIgniter\Controller;

class CommentController extends Controller
{
    protected $commentModel;

    public function __construct()
    {
        $this->commentModel = new CommentModel();
    }

    // Lấy bình luận theo manga + chapter_id
    public function getCommentsByChapter($mangaId, $chapterId)
    {
        $comments = $this->commentModel->getCommentsByMangaAndChapter($mangaId, $chapterId);
        return $this->response->setJSON([
            'status' => 'success',
            'comments' => $comments
        ]);
    }

    // Gửi bình luận
    public function addComment()
    {
        $session = session();

        if (!$session->get('logged_in')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Bạn phải đăng nhập.'
            ]);
        }

        $data = $this->request->getJSON();
        $mangaId    = $data->manga_id ?? null;
        $chapterId  = $data->chapter_id ?? null;
        $content    = trim($data->content ?? '');
        $parentId   = $data->parent_id ?? null; 

        if (!$mangaId || !$chapterId || !$content) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Thiếu thông tin.'
            ]);
        }

        $this->commentModel->save([
            'manga_id'   => $mangaId,
            'chapter_id' => $chapterId,
            'user_id'    => $session->get('user_id'),
            'content'    => $content,
            'parent_id'  => $parentId 
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }
}
