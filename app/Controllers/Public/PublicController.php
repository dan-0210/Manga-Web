<?php
// filepath: c:\xampp\htdocs\Manga7-end\app\Controllers\MangaController.php

namespace App\Controllers\Public;

use App\Models\MangaModel;
use App\Models\CommentModel;
use CodeIgniter\Controller;
use App\Models\ChapterModel;
use App\Models\GenreModel;
use App\Models\SubscribeModel;
use App\Models\ReadingHistoryModel;

class PublicController extends Controller
{
    protected $mangaModel;
    protected $genreModel;
    protected $commentModel;
    protected $chapterModel;
    protected $subscribeModel;
    protected $readingHistoryModel;

    public function __construct()
    {
        $this->mangaModel = new MangaModel();
        $this->commentModel = new CommentModel();
        $this->genreModel = new GenreModel();
        $this->chapterModel = new ChapterModel();
        $this->subscribeModel = new SubscribeModel();
        $this->readingHistoryModel = new ReadingHistoryModel();
    }

    /**
     * Trang chủ danh sách manga
     */
    public function index()
    {
        $perPage = 20;
        
        // Get featured manga
        $featuredManga = $this->mangaModel->where('is_featured', 1)
                                         ->where('status !=', 'dropped')
                                         ->orderBy('updated_at', 'DESC')
                                         ->findAll(6);

        // Get latest manga with pagination
        $mangas = $this->mangaModel->where('status !=', 'dropped')
                                  ->orderBy('created_at', 'DESC')
                                  ->paginate($perPage, 'mangas');
        
        $pager = $this->mangaModel->pager;

        // Add genres to each manga
        foreach ($mangas as &$manga) {
            $manga['genres'] = $this->mangaModel->getMangaGenres($manga['id']);
        }

        // Get all genres for filter
        $genres = $this->genreModel->where('status', 'active')
                                  ->orderBy('name', 'ASC')
                                  ->findAll();

        $data = [
            'title' => 'Danh sách Manga',
            'featuredManga' => $featuredManga,
            'mangas' => $mangas,
            'genres' => $genres,
            'pager' => $pager
        ];

        return view('manga/index', $data);
    }
    
    public function detail($slug)
    {

        $manga = $this->mangaModel->getWithGenres($slug);
        if (!$manga) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // Get subscriber info if user logged in
        $isSubscribed = false;
        $subscriberCount = 0;
        
        if (session()->get('logged_in')) {
            $userId = session()->get('user_id');
            $isSubscribed = $this->subscribeModel->isSubscribed($userId, $manga['id']);
        }
        
        $subscriberCount = $this->subscribeModel->countMangaSubscribers($manga['id']);
        
        // Get chapters
        $chapterModel = new ChapterModel();
        $chapters = $chapterModel->where('manga_id', $manga['id'])
                            ->orderBy('chapter_number', 'DESC')
                            ->findAll();
        
        // Get comments
        $commentModel = new CommentModel();
        $comments = $commentModel->select('comments.*, users.name as username')
            ->join('users', 'users.id = comments.user_id')
            ->where('manga_id', $manga['id'])
            ->orderBy('comments.created_at', 'DESC')
            ->findAll();

        return view('public/manga_detail', [
            'manga' => $manga,
            'chapters' => $chapters,
            'comments' => $comments,
            'isSubscribed' => $isSubscribed,
            'subscriberCount' => $subscriberCount
        ]);
    }

    public function readChapter($slug, $chapterNumber)
    {
        // Get manga info
        $manga = $this->mangaModel->where('slug', $slug)->first();
        if (!$manga) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Không tìm thấy manga');
        }

        // Chuyển đổi số chapter về dạng float để so sánh chính xác
        $chapterNumber = (float) $chapterNumber;

        // Get chapter info
        $chapterModel = new ChapterModel();
        $chapter = $chapterModel
            ->where('manga_id', $manga['id'])
            ->where('chapter_number', $chapterNumber)
            ->first();

        if (!$chapter) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Không tìm thấy chapter');
        }

        // Get all chapters for navigation
        $chapters = $chapterModel
            ->where('manga_id', $manga['id'])
            ->orderBy('chapter_number', 'ASC')
            ->findAll();

        // Find prev and next chapters
        $currentIndex = array_search($chapter, $chapters);
        $prevChapter = ($currentIndex > 0) ? $chapters[$currentIndex - 1] : null;
        $nextChapter = ($currentIndex < count($chapters) - 1) ? $chapters[$currentIndex + 1] : null;

        // Increment view count
        $chapterModel->incrementViews($chapter['id']);

        // THÊM MỚI: Cập nhật lịch sử đọc nếu user đã đăng nhập
        if (session()->get('logged_in')) {
            $userId = session()->get('user_id');
            $this->readingHistoryModel->updateReadingHistory(
                $userId,
                $manga['id'],
                $chapter['id'],
                $chapterNumber,
                100 // Mặc định 100% đã đọc khi vào trang chapter
            );
        }

        // Get chapter images
        $chapterImageModel = new \App\Models\ChapterImageModel();
        $images = $chapterImageModel
            ->where('chapter_id', $chapter['id'])
            ->orderBy('image_order', 'ASC')
            ->findAll();

        return view('public/read', [
            'manga' => $manga,
            'chapter' => $chapter,
            'chapters' => $chapters,
            'prevChapter' => $prevChapter,
            'nextChapter' => $nextChapter,
            'images' => $images
        ]);
    }

    // Lọc manga theo thể loại (public)
    public function byGenre($slug)
    {
        $genre = $this->genreModel->where('slug', $slug)->first();
        if (!$genre) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'genre' => $genre,
            'mangas' => $this->mangaModel->getMangasByGenre($genre['id']),
            'genres' => $this->genreModel->findAll()
        ];

        return view('public/by_genre', $data);
    }

    // Tìm kiếm manga (public)
    public function search()
    {
        $query = $this->request->getGet('query');
        $data = [
            'query' => $query,
            'results' => $query ? $this->mangaModel->search($query) : [],
            'genres' => $this->genreModel->findAll()
        ];

        return view('public/search', $data);
    }
}