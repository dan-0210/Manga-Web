<?php

namespace App\Models;

use CodeIgniter\Model;

class MangaGenreModel extends Model
{
    protected $table = 'manga_genres';
    protected $primaryKey = ['manga_id', 'genre_id']; // Composite primary key
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'manga_id',
        'genre_id'
    ];

    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';

    // Validation rules
    protected $validationRules = [
        'manga_id' => 'required|integer|is_not_unique[mangas.id]',
        'genre_id' => 'required|integer|is_not_unique[genres.id]'
    ];

    protected $validationMessages = [
        'manga_id' => [
            'required' => 'Manga ID không được để trống',
            'integer' => 'Manga ID phải là số nguyên',
            'is_not_unique' => 'Manga không tồn tại'
        ],
        'genre_id' => [
            'required' => 'Genre ID không được để trống',
            'integer' => 'Genre ID phải là số nguyên',
            'is_not_unique' => 'Thể loại không tồn tại'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['preventDuplicate'];
    protected $beforeUpdate = [];

    /**
     * Prevent duplicate manga-genre relationships
     */
    protected function preventDuplicate(array $data)
    {
        if (isset($data['data']['manga_id']) && isset($data['data']['genre_id'])) {
            $existing = $this->where([
                'manga_id' => $data['data']['manga_id'],
                'genre_id' => $data['data']['genre_id']
            ])->first();

            if ($existing) {
                throw new \RuntimeException('Manga đã có thể loại này rồi');
            }
        }

        return $data;
    }

    /**
     * Lấy tất cả thể loại của một manga
     */
    public function getGenresByManga($mangaId)
    {
        return $this->select('manga_genres.*, genres.name, genres.slug, genres.color')
                    ->join('genres', 'genres.id = manga_genres.genre_id')
                    ->where('manga_genres.manga_id', $mangaId)
                    ->where('genres.status', 'active')
                    ->findAll();
    }

    /**
     * Lấy tất cả manga của một thể loại
     */
    public function getMangasByGenre($genreId, $limit = null, $offset = 0)
    {
        $query = $this->select('manga_genres.*, mangas.title, mangas.slug, mangas.thumbnail, mangas.status, mangas.created_at')
                      ->join('mangas', 'mangas.id = manga_genres.manga_id')
                      ->where('manga_genres.genre_id', $genreId)
                      ->where('mangas.status', 'published')
                      ->orderBy('mangas.created_at', 'DESC');

        if ($limit) {
            $query = $query->limit($limit, $offset);
        }

        return $query->findAll();
    }

    /**
     * Đếm số manga theo thể loại
     */
    public function countMangasByGenre($genreId)
    {
        return $this->join('mangas', 'mangas.id = manga_genres.manga_id')
                    ->where('manga_genres.genre_id', $genreId)
                    ->where('mangas.status', 'published')
                    ->countAllResults();
    }

    /**
     * Đếm số thể loại của manga
     */
    public function countGenresByManga($mangaId)
    {
        return $this->join('genres', 'genres.id = manga_genres.genre_id')
                    ->where('manga_genres.manga_id', $mangaId)
                    ->where('genres.status', 'active')
                    ->countAllResults();
    }

    /**
     * Thêm thể loại cho manga
     */
    public function addGenreToManga($mangaId, $genreId)
    {
        // Kiểm tra xem đã tồn tại chưa
        $existing = $this->where([
            'manga_id' => $mangaId,
            'genre_id' => $genreId
        ])->first();

        if ($existing) {
            return false; // Đã tồn tại
        }

        return $this->insert([
            'manga_id' => $mangaId,
            'genre_id' => $genreId
        ]);
    }

    /**
     * Xóa thể loại khỏi manga
     */
    public function removeGenreFromManga($mangaId, $genreId)
    {
        return $this->where([
            'manga_id' => $mangaId,
            'genre_id' => $genreId
        ])->delete();
    }

    /**
     * Cập nhật tất cả thể loại của manga
     */
    public function updateMangaGenres($mangaId, $genreIds)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Xóa tất cả thể loại hiện tại
            $this->where('manga_id', $mangaId)->delete();

            // Thêm thể loại mới
            if (!empty($genreIds)) {
                $data = [];
                foreach ($genreIds as $genreId) {
                    $data[] = [
                        'manga_id' => $mangaId,
                        'genre_id' => $genreId
                    ];
                }
                $this->insertBatch($data);
            }

            $db->transComplete();
            return $db->transStatus();

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error updating manga genres: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Lấy thể loại phổ biến nhất
     */
    public function getPopularGenres($limit = 10)
    {
        return $this->select('genres.*, COUNT(manga_genres.genre_id) as manga_count')
                    ->join('genres', 'genres.id = manga_genres.genre_id')
                    ->join('mangas', 'mangas.id = manga_genres.manga_id')
                    ->where('genres.status', 'active')
                    ->where('mangas.status', 'published')
                    ->groupBy('manga_genres.genre_id')
                    ->orderBy('manga_count', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Tìm manga tương tự dựa trên thể loại
     */
    public function getSimilarMangas($mangaId, $limit = 5)
    {
        // Lấy các thể loại của manga hiện tại
        $currentGenres = $this->select('genre_id')
                             ->where('manga_id', $mangaId)
                             ->findAll();

        if (empty($currentGenres)) {
            return [];
        }

        $genreIds = array_column($currentGenres, 'genre_id');

        // Tìm manga khác có cùng thể loại
        return $this->select('mangas.*, COUNT(manga_genres.genre_id) as common_genres')
                    ->join('mangas', 'mangas.id = manga_genres.manga_id')
                    ->whereIn('manga_genres.genre_id', $genreIds)
                    ->where('manga_genres.manga_id !=', $mangaId)
                    ->where('mangas.status', 'published')
                    ->groupBy('manga_genres.manga_id')
                    ->orderBy('common_genres', 'DESC')
                    ->orderBy('mangas.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Lấy thống kê thể loại
     */
    public function getGenreStats()
    {
        return $this->select('genres.id, genres.name, genres.color, COUNT(manga_genres.manga_id) as total_mangas')
                    ->join('genres', 'genres.id = manga_genres.genre_id')
                    ->join('mangas', 'mangas.id = manga_genres.manga_id AND mangas.status = "published"')
                    ->where('genres.status', 'active')
                    ->groupBy('manga_genres.genre_id')
                    ->orderBy('total_mangas', 'DESC')
                    ->findAll();
    }

    /**
     * Kiểm tra manga có thể loại cụ thể không
     */
    public function hasMangaGenre($mangaId, $genreId)
    {
        return $this->where([
            'manga_id' => $mangaId,
            'genre_id' => $genreId
        ])->countAllResults() > 0;
    }

    /**
     * Lấy manga theo nhiều thể loại (AND)
     */
    public function getMangasByMultipleGenres($genreIds, $limit = null, $offset = 0)
    {
        if (empty($genreIds)) {
            return [];
        }

        $genreCount = count($genreIds);

        $query = $this->select('mangas.*, COUNT(manga_genres.genre_id) as matched_genres')
                     ->join('mangas', 'mangas.id = manga_genres.manga_id')
                     ->whereIn('manga_genres.genre_id', $genreIds)
                     ->where('mangas.status', 'published')
                     ->groupBy('manga_genres.manga_id')
                     ->having("matched_genres = {$genreCount}") // Phải có tất cả thể loại
                     ->orderBy('mangas.created_at', 'DESC');

        if ($limit) {
            $query = $query->limit($limit, $offset);
        }

        return $query->findAll();
    }

    /**
     * Xóa tất cả liên kết của manga
     */
    public function deleteAllMangaGenres($mangaId)
    {
        return $this->where('manga_id', $mangaId)->delete();
    }

    /**
     * Xóa tất cả liên kết của thể loại
     */
    public function deleteAllGenreMangas($genreId)
    {
        return $this->where('genre_id', $genreId)->delete();
    }

    /**
     * Validate manga-genre relationship
     */
    public function validateRelationship($mangaId, $genreId)
    {
        // Kiểm tra manga tồn tại
        $mangaModel = new \App\Models\MangaModel();
        $manga = $mangaModel->find($mangaId);
        if (!$manga) {
            throw new \InvalidArgumentException('Manga không tồn tại');
        }

        // Kiểm tra genre tồn tại và active
        $genreModel = new \App\Models\GenreModel();
        $genre = $genreModel->find($genreId);
        if (!$genre || $genre['status'] !== 'active') {
            throw new \InvalidArgumentException('Thể loại không tồn tại hoặc không hoạt động');
        }

        return true;
    }
}