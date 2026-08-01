<?php

namespace App\Controllers\Admin;

use App\Models\MangaModel;
use App\Models\GenreModel;
use App\Models\CommentModel;
use App\Models\ChapterModel;
use CodeIgniter\Controller;

class MangaController extends Controller
{
    protected $mangaModel;
    protected $genreModel;

    public function __construct()
    {
        $this->mangaModel = new MangaModel();
        $this->genreModel = new GenreModel();
    }

    // Trang chủ quản lý manga (admin)
    public function index()
    {
        if (!hasAdminAccess()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }
        return redirect()->to('admin/manga/list');
    }

    // Hiển thị danh sách manga cho admin
    public function list()
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        // Get search and filter parameters
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $genreId = $this->request->getGet('genre');

        // Start query builder
        $query = $this->mangaModel->select('mangas.*');

        // Apply search filter
        if ($search) {
            $query->groupStart()
                ->like('mangas.title', $search)
                ->orLike('mangas.author', $search)
                ->groupEnd();
        }

        // Apply status filter
        if ($status) {
            $query->where('mangas.status', $status);
        }

        // Apply genre filter
        if ($genreId) {
            $query->join('manga_genres', 'manga_genres.manga_id = mangas.id')
                ->where('manga_genres.genre_id', $genreId)
                ->groupBy('mangas.id');
        }

        // Get filtered mangas
        $mangas = $query->findAll();

        // Add genres to each manga
        foreach ($mangas as &$manga) {
            $manga['genres'] = $this->mangaModel->getMangaGenres($manga['id']);
        }

        // Prepare view data
        $data = [
            'mangas' => $mangas,
            'genres' => $this->genreModel->findAll(),
            'search' => $search,
            'status' => $status,
            'selectedGenre' => $genreId,
            'total' => count($mangas)
        ];

        return view('admin/manga/list', $data);
    }

    // Form tạo manga mới
    public function create()
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }
        $data['genres'] = $this->genreModel->findAll();
        return view('admin/manga/create_manga', $data);
    }

    // Lưu manga mới
    public function save()
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        // Validate input
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'author' => 'required|max_length[255]', // Thêm validation cho trường author
            'cover_image' => 'uploaded[cover_image]|is_image[cover_image]|max_size[cover_image,4096]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle file upload
        $coverImage = $this->request->getFile('cover_image');
        if ($coverImage->isValid() && !$coverImage->hasMoved()) {
            $newName = $coverImage->getRandomName();
            $coverImage->move('uploads/covers', $newName);
            $coverPath = 'uploads/covers/' . $newName;
        }

        // Save manga
        $mangaId = $this->mangaModel->insert([
            'title' => $this->request->getPost('title'),
            'author' => $this->request->getPost('author'), // Thêm trường author
            'slug' => url_title($this->request->getPost('title'), '-', true),
            'cover_image' => $coverPath ?? null
        ]);

        // Save genres
        $genres = $this->request->getPost('genres') ?? [];
        $this->mangaModel->setGenres($mangaId, $genres);

        return redirect()->to('admin/manga/list')->with('success', 'Manga đã được tạo thành công');
    }

    // Form chỉnh sửa manga
    public function edit($id)
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        $manga = $this->mangaModel->find($id);
        if (!$manga) {
            return redirect()->to('admin/manga/list')->with('error', 'Không tìm thấy manga');
        }

        $data = [
            'manga' => $manga,
            'genres' => $this->genreModel->findAll(),
            'selectedGenres' => $this->mangaModel->getMangaGenres($id)
        ];

        return view('admin/manga/edit_manga', $data);
    }

    // Cập nhật manga
    public function update($id)
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        // Validation
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'cover_image' => 'is_image[cover_image]|max_size[cover_image,4096]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $manga = $this->mangaModel->find($id);
        if (!$manga) {
            return redirect()->to('admin/manga/list')
                ->with('error', 'Không tìm thấy manga');
        }

        // Prepare update data
        $data = [
            'title' => $this->request->getPost('title'),
            'slug' => url_title($this->request->getPost('title'), '-', true),
            'author' => $this->request->getPost('author'),
            'status' => $this->request->getPost('status'),
        ];

        // Handle file upload if new image is provided
        $coverImage = $this->request->getFile('cover_image');
        if ($coverImage && $coverImage->isValid() && !$coverImage->hasMoved()) {
            // Delete old cover if exists
            if ($manga['cover_image'] && file_exists($manga['cover_image'])) {
                unlink($manga['cover_image']);
            }

            $newName = $coverImage->getRandomName();
            $coverImage->move('uploads/covers', $newName);
            $data['cover_image'] = 'uploads/covers/' . $newName;
        }

        try {
            // Begin transaction
            $this->mangaModel->db->transBegin();

            // Update manga
            $this->mangaModel->update($id, $data);

            // Update genres
            $genres = $this->request->getPost('genres') ?? [];
            $this->mangaModel->setGenres($id, $genres);

            // Commit if all succeeded
            $this->mangaModel->db->transCommit();

            return redirect()->to('admin/manga/list')
                ->with('success', 'Manga đã được cập nhật thành công');

        } catch (\Exception $e) {
            // Rollback if any error occurred
            $this->mangaModel->db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật manga');
        }
    }

    // Xóa manga
    public function delete($id)
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        $manga = $this->mangaModel->find($id);
        if ($manga) {         
            $this->mangaModel->delete($id);
            return redirect()->to('admin/manga/list')->with('success', 'Manga đã được xóa thành công');
        }

        return redirect()->to('admin/manga/list')->with('error', 'Không tìm thấy manga');
    }

    public function detail($slug)
    {
        // Get manga with genres
        $manga = $this->mangaModel->getWithGenres($slug);
        
        if (!$manga) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // Pagination
        $currentPage = $this->request->getGet('page') ?? 1;
        $chaptersPerPage = 10;
        
        // Get chapters with pagination
        $chapterModel = new ChapterModel();
        $chapters = $chapterModel->where('manga_id', $manga['id'])
                            ->orderBy('chapter_number', 'DESC')  // Use chapter_number here too
                            ->findAll();
        
        $totalChapters = count($chapters);
        $totalPages = ceil($totalChapters / $chaptersPerPage);
        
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
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'commentCount' => count($comments)
        ]);
    }

    // Đọc chapter (public)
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