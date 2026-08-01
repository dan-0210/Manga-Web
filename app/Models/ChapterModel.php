<?php

namespace App\Models;

use CodeIgniter\Model;

class ChapterModel extends Model
{
    protected $table = 'chapters';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'manga_id',
        'chapter_number',
        'title',
        'views',
        'created_at',
        'updated_at'
    ];

protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'manga_id' => 'required|numeric',
        'chapter_number' => 'required|numeric|greater_than[0]',
        'title' => 'permit_empty|max_length[255]'
    ];

 protected $validationMessages = [
        'manga_id' => [
            'required' => 'ID manga không được để trống',
            'numeric' => 'ID manga phải là số'
        ],
        'chapter_number' => [
            'required' => 'Số chapter không được để trống',
            'numeric' => 'Số chapter phải là số',
            'greater_than' => 'Số chapter phải lớn hơn 0'
        ],
        'title' => [
            'max_length' => 'Tiêu đề không được vượt quá 255 ký tự'
        ]
    ];

    // Lấy danh sách chapter theo manga ID với phân trang
    public function getChaptersByMangaId($mangaId, $page = 1, $limit = 10, $status = null)
    {
        $query = $this->where('manga_id', $mangaId);
        
        if ($status) {
            $query->where('status', $status);
        }
        
        return $query->orderBy('chapter_number', 'DESC')
                    ->paginate($limit, 'default', $page);
    }

    // Lấy thông tin chapter cụ thể
    public function getChapter($mangaId, $chapterNumber)
    {
        return $this->where([
            'manga_id' => $mangaId,
            'chapter_number' => $chapterNumber
        ])->first();
    }

    // Lấy chapter tiếp theo
    public function getNextChapter($mangaId, $currentNumber, $status = 'published')
    {
        return $this->where('manga_id', $mangaId)
                    ->where('chapter_number >', $currentNumber)
                    ->where('status', $status)
                    ->orderBy('chapter_number', 'ASC')
                    ->first();
    }

    // Lấy chapter trước đó
    public function getPrevChapter($mangaId, $currentNumber, $status = 'published')
    {
        return $this->where('manga_id', $mangaId)
                    ->where('chapter_number <', $currentNumber)
                    ->where('status', $status)
                    ->orderBy('chapter_number', 'DESC')
                    ->first();
    }

    // Lấy các chapter mới nhất
    public function getLatestChapters($mangaId, $limit = 5, $status = 'published')
    {
        return $this->where('manga_id', $mangaId)
                    ->where('status', $status)
                    ->orderBy('chapter_number', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    // Lấy ảnh của chapter
    public function getChapterImages($chapterId)
    {
        $imageModel = new ChapterImageModel();
        return $imageModel->where('chapter_id', $chapterId)
                         ->orderBy('image_order', 'ASC')
                         ->findAll();
    }

    // Tăng lượt xem
    public function incrementViews($chapterId)
    {
        return $this->db->table($this->table)
                       ->where('id', $chapterId)
                       ->set('views', 'views + 1', false)
                       ->update();
    }

    // Kiểm tra chapter đã tồn tại chưa
    public function isChapterExists($mangaId, $chapterNumber, $excludeId = null)
    {
        $query = $this->where('manga_id', $mangaId)
                     ->where('chapter_number', $chapterNumber);
        
        if ($excludeId) {
            $query->where('id !=', $excludeId);
        }
        
        return $query->countAllResults() > 0;
    }

    // Lấy tổng số chapter của manga
    public function getTotalChapters($mangaId, $status = null)
    {
        $query = $this->where('manga_id', $mangaId);
        
        if ($status) {
            $query->where('status', $status);
        }
        
        return $query->countAllResults();
    }

    // Xóa chapter và ảnh liên quan
    public function deleteChapter($chapterId)
    {
        $this->db->transStart();

        try {
            // Xóa ảnh từ storage
            $imageModel = new ChapterImageModel();
            $images = $imageModel->where('chapter_id', $chapterId)->findAll();
            
            foreach ($images as $image) {
                $filePath = FCPATH . $image['image_url'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }

            // Xóa records trong database
            $imageModel->where('chapter_id', $chapterId)->delete();
            $this->delete($chapterId);

            $this->db->transComplete();
            return $this->db->transStatus();

        } catch (\Exception $e) {
            log_message('error', '[Delete Chapter] ' . $e->getMessage());
            return false;
        }
    }
}