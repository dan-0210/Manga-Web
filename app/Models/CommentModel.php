<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table      = 'comments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['manga_id', 'chapter_id', 'user_id', 'content', 'parent_id']; // ✅ thêm parent_id
    protected $useTimestamps = true; // Sử dụng timestamps để tự động cập nhật created_at và updated_at

    public function getCommentsByMangaAndChapter($mangaId, $chapterId)
    {
        return $this->select('comments.*, users.name AS username')
                    ->join('users', 'users.id = comments.user_id')
                    ->where('manga_id', $mangaId)
                    ->where('chapter_id', $chapterId)
                    ->orderBy('comments.created_at', 'ASC') // ✅ chỉ giữ 1 lệnh sắp xếp
                    ->findAll();
    }
}
