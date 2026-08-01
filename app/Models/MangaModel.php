<?php

namespace App\Models;

use CodeIgniter\Model;

class MangaModel extends Model
{
    protected $table = 'mangas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title', 
        'slug', 
        'author', 
        'status', 
        'description', 
        'cover_image'
    ];
    protected $useTimestamps = true;
    protected $returnType = 'array';

    // Search functionality
    public function search($query)
    {
        $manga = $this->like('title', $query)
                     ->orLike('description', $query)
                     ->findAll();

        // Add genres to each manga
        foreach ($manga as &$m) {
            $m['genres'] = $this->getMangaGenres($m['id']);
        }

        return $manga;
    }

    // Genre management
    public function setGenres($mangaId, $genreIds)
    {
        try {
            $this->db->transStart();

            // Remove existing genres
            $this->db->table('manga_genres')
                     ->where('manga_id', $mangaId)
                     ->delete();
            
            // Add new genres
            if (!empty($genreIds)) {
                $data = array_map(function($genreId) use ($mangaId) {
                    return [
                        'manga_id' => $mangaId,
                        'genre_id' => $genreId
                    ];
                }, $genreIds);
                
                $this->db->table('manga_genres')->insertBatch($data);
            }

            $this->db->transComplete();
            return $this->db->transStatus();
        } catch (\Exception $e) {
            log_message('error', 'Error setting genres: ' . $e->getMessage());
            return false;
        }
    }

    // Get manga with genres
    public function getWithGenres($slug = null)
    {
        if ($slug === null) {
            $manga = $this->findAll();
            foreach ($manga as &$m) {
                $m['genres'] = $this->getMangaGenres($m['id']);
            }
            return $manga;
        }

        $manga = $this->where('slug', $slug)->first();
        if ($manga) {
            $manga['genres'] = $this->getMangaGenres($manga['id']);
        }
        return $manga;
    }

    // Get manga by genre
    public function getMangasByGenre($genreId)
    {
        return $this->select('mangas.*, genres.name as genre_name')
                    ->join('manga_genres', 'manga_genres.manga_id = mangas.id')
                    ->join('genres', 'genres.id = manga_genres.genre_id')
                    ->where('genres.id', $genreId)
                    ->findAll();
    }

    // Get genres for a specific manga
    public function getMangaGenres($mangaId)
    {
        return $this->db->table('manga_genres')
                       ->select('genres.id, genres.name, genres.slug')
                       ->join('genres', 'genres.id = manga_genres.genre_id')
                       ->where('manga_genres.manga_id', $mangaId)
                       ->get()
                       ->getResultArray();
    }

    // Delete manga and its related data
    public function deleteManga($id)
    {
        try {
            $this->db->transStart();

            // Delete manga genres
            $this->db->table('manga_genres')
                     ->where('manga_id', $id)
                     ->delete();

            // Delete manga
            $this->delete($id);

            $this->db->transComplete();
            return $this->db->transStatus();
        } catch (\Exception $e) {
            log_message('error', 'Error deleting manga: ' . $e->getMessage());
            return false;
        }
    }
}