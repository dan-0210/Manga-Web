<?php

namespace App\Models;

use CodeIgniter\Model;

class ReadingHistoryModel extends Model
{
    protected $table = 'reading_histories';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 
        'manga_id', 
        'chapter_id', 
        'chapter_number', 
        'last_read_at', 
        'progress'
    ];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    /**
     * Cập nhật lịch sử đọc của user
     * Nếu đã có record thì update, chưa có thì insert
     */
    public function updateReadingHistory($userId, $mangaId, $chapterId, $chapterNumber, $progress = 0)
    {
        // Kiểm tra đã có lịch sử cho manga này chưa
        $existing = $this->where('user_id', $userId)
                        ->where('manga_id', $mangaId)
                        ->first();

        $data = [
            'user_id' => $userId,
            'manga_id' => $mangaId,
            'chapter_id' => $chapterId,
            'chapter_number' => $chapterNumber,
            'last_read_at' => date('Y-m-d H:i:s'),
            'progress' => $progress
        ];

        if ($existing) {
            // Update existing record
            return $this->update($existing['id'], $data);
        } else {
            // Insert new record
            return $this->insert($data);
        }
    }

    /**
     * Lấy lịch sử đọc của user
     */
    public function getUserReadingHistory($userId, $limit = 50)
    {
        return $this->select('
                reading_histories.*,
                mangas.title as manga_title,
                mangas.slug as manga_slug,
                mangas.cover_image,
                mangas.status as manga_status,
                chapters.title as chapter_title
            ')
            ->join('mangas', 'mangas.id = reading_histories.manga_id')
            ->join('chapters', 'chapters.id = reading_histories.chapter_id')
            ->where('reading_histories.user_id', $userId)
            ->orderBy('reading_histories.last_read_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Lấy lịch sử đọc của 1 manga cụ thể
     */
    public function getMangaReadingHistory($userId, $mangaId)
    {
        return $this->select('
                reading_histories.*,
                chapters.title as chapter_title
            ')
            ->join('chapters', 'chapters.id = reading_histories.chapter_id')
            ->where('reading_histories.user_id', $userId)
            ->where('reading_histories.manga_id', $mangaId)
            ->first();
    }

    /**
     * Kiểm tra user đã đọc manga này chưa
     */
    public function hasReadManga($userId, $mangaId)
    {
        return $this->where('user_id', $userId)
                   ->where('manga_id', $mangaId)
                   ->first() !== null;
    }

    /**
     * Xóa lịch sử đọc cũ (older than X days)
     */
    public function cleanOldHistory($days = 180)
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        return $this->where('last_read_at <', $cutoffDate)->delete();
    }

    /**
     * Đếm tổng số manga đã đọc của user
     */
    public function countUserReadManga($userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    /**
     * Lấy thống kê đọc truyện của user
     */
    public function getUserReadingStats($userId)
    {
        $totalManga = $this->countUserReadManga($userId);
        
        // Đếm số chapter đã đọc
        $totalChapters = $this->selectCount('id')
                            ->where('user_id', $userId)
                            ->first()['id'] ?? 0;

        // Manga đọc gần nhất
        $lastRead = $this->select('last_read_at')
                        ->where('user_id', $userId)
                        ->orderBy('last_read_at', 'DESC')
                        ->first();

        return [
            'total_manga' => $totalManga,
            'total_chapters' => $totalChapters,
            'last_read_at' => $lastRead['last_read_at'] ?? null
        ];
    }
}
