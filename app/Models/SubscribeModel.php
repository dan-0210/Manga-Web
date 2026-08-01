<?php

namespace App\Models;

use CodeIgniter\Model;

class SubscribeModel extends Model
{
    protected $table = 'manga_subscribes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'manga_id'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Kiểm tra user đã theo dõi manga chưa
     */
    public function isSubscribed($userId, $mangaId)
    {
        return $this->where('user_id', $userId)
                   ->where('manga_id', $mangaId)
                   ->first() !== null;
    }

    /**
     * Theo dõi manga
     */
    public function subscribe($userId, $mangaId)
    {
        // Kiểm tra đã theo dõi chưa
        if ($this->isSubscribed($userId, $mangaId)) {
            return false;
        }

        return $this->insert([
            'user_id' => $userId,
            'manga_id' => $mangaId
        ]);
    }

    /**
     * Hủy theo dõi manga
     */
    public function unsubscribe($userId, $mangaId)
    {
        return $this->where('user_id', $userId)
                   ->where('manga_id', $mangaId)
                   ->delete();
    }

    /**
     * Đếm số người theo dõi manga
     */
    public function countMangaSubscribers($mangaId)
    {
        return $this->where('manga_id', $mangaId)->countAllResults();
    }

    /**
     * Lấy danh sách manga user đã theo dõi
     */
    public function getUserSubscribes($userId)
    {
        return $this->db->table('manga_subscribes')
            ->select('manga_subscribes.*, mangas.title, mangas.slug, mangas.cover_image, mangas.status, mangas.updated_at as manga_updated')
            ->join('mangas', 'mangas.id = manga_subscribes.manga_id')
            ->where('manga_subscribes.user_id', $userId)
            ->orderBy('manga_subscribes.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }
}
