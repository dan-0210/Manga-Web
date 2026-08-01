<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use App\Models\MangaModel;
use App\Models\ChapterModel;
use App\Models\ChapterImageModel;

class ChapterController extends BaseController
{
    protected $mangaModel;
    protected $chapterModel;
    protected $chapterImageModel;
    protected $db;
    protected $validation;

    public function __construct()
    {
        $this->mangaModel = new MangaModel();
        $this->chapterModel = new ChapterModel();
        $this->chapterImageModel = new ChapterImageModel();
        $this->db = \Config\Database::connect();
        $this->validation = \Config\Services::validation();
    }

    // CRUD METHODS

    public function index($mangaId)
    {
        $manga = $this->mangaModel->find($mangaId);
        if (!$manga) {
            return redirect()->to('admin/manga/list')
                           ->with('error', 'Manga không tồn tại');
        }

        $chapters = $this->chapterModel
            ->where('manga_id', $mangaId)
            ->orderBy('chapter_number', 'DESC')
            ->findAll();

        // Lấy số trang cho mỗi chapter
        foreach ($chapters as &$chapter) {
            $chapter['page_count'] = $this->chapterImageModel
                ->where('chapter_id', $chapter['id'])
                ->countAllResults();
        }

        return view('admin/chapter/chapter_managing', [
            'manga' => $manga,
            'chapters' => $chapters,
        ]);
    }

    public function create($mangaId)
    {
        $manga = $this->mangaModel->find($mangaId);
        if (!$manga) {
            return redirect()->to('admin/manga/list')
                           ->with('error', 'Manga không tồn tại');
        }

        return view('admin/chapter/chapter_form', [
            'manga' => $manga,
            'title' => 'Thêm Chapter Mới'
        ]);
    }

    public function edit($mangaId, $chapterId)
    {
        $manga = $this->mangaModel->find($mangaId);
        $chapter = $this->chapterModel->find($chapterId);

        if (!$manga || !$chapter) {
            return redirect()->to('admin/manga/list')
                           ->with('error', 'Không tìm thấy dữ liệu');
        }

        // Load chapter images với thứ tự đúng
        $chapter['images'] = $this->chapterImageModel
            ->where('chapter_id', $chapterId)
            ->orderBy('image_order', 'ASC')
            ->findAll();

        return view('admin/chapter/chapter_form', [
            'manga' => $manga,
            'chapter' => $chapter,
            'title' => 'Chỉnh Sửa Chapter'
        ]);
    }

    public function save($mangaId)
    {
        $isAjax = $this->request->isAJAX();

        if (!$this->validate($this->getValidationRules())) {
            return $this->handleValidationError($isAjax);
        }

        try {
            $this->db->transStart();
            
            // Save basic chapter data
            $chapterId = $this->saveChapterData($mangaId);
            
            // Handle image uploads and ordering
            $imagesResult = $this->handleChapterImages($chapterId);
            
            if (!$imagesResult) {
                throw new \RuntimeException('Lỗi xử lý ảnh chapter');
            }

            $this->db->transComplete();

            return $this->handleSuccessResponse($isAjax, $mangaId, 'thêm');

        } catch (\Exception $e) {
            return $this->handleErrorResponse($isAjax, $e, 'save');
        }
    }

    public function update($mangaId, $chapterId)
    {
        $isAjax = $this->request->isAJAX();

        if (!$this->validate($this->getValidationRules())) {
            return $this->handleValidationError($isAjax);
        }

        try {
            $this->db->transStart();

            // Cập nhật dữ liệu cơ bản của chapter
            $this->updateChapterData($chapterId);
            
            // Xử lý hình ảnh hiện có và mới
            $imagesResult = $this->handleChapterImages($chapterId);
            
            // Kiểm tra kết quả xử lý hình ảnh
            if (!$imagesResult) {
                $this->db->transRollback();
                throw new \RuntimeException('Lỗi xử lý ảnh chapter');
            }

            $this->db->transComplete();

            return $this->handleSuccessResponse($isAjax, $mangaId, 'cập nhật');

        } catch (\Exception $e) {
            // Đảm bảo giao dịch bị hủy nếu có lỗi
            if ($this->db->transStatus() === true) {
                $this->db->transRollback();
            }
            return $this->handleErrorResponse($isAjax, $e, 'update');
        }
    }

    /**
     * Update chapter data for the given chapter ID.
     */
    private function updateChapterData($chapterId)
    {
        $data = [
            'chapter_number' => $this->request->getPost('chapter_number'),
            'title' => $this->request->getPost('title'),
            'status' => $this->request->getPost('status'),
        ];

        $this->chapterModel->update($chapterId, $data);
    }

    public function delete($mangaId, $chapterId)
    {
        try {
            $this->db->transStart();

            // Get and delete all chapter images
            $images = $this->chapterImageModel->where('chapter_id', $chapterId)->findAll();
            foreach ($images as $image) {
                $this->deleteImageFile($image['image_url']);
            }

            // Delete chapter and related records
            $this->chapterImageModel->where('chapter_id', $chapterId)->delete();
            $this->chapterModel->delete($chapterId);

            $this->db->transComplete();

            return redirect()->to("admin/manga/$mangaId/chapters")
                            ->with('success', 'Chapter đã được xóa thành công');

        } catch (\Exception $e) {
            log_message('error', '[Chapter Delete] ' . $e->getMessage());
            return redirect()->to("admin/manga/$mangaId/chapters")
                            ->with('error', 'Có lỗi xảy ra khi xóa chapter');
        }
    }

    // IMAGE HANDLING METHODS

    public function uploadImage()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request'
            ]);
        }

        $file = $this->request->getFile('file');
        if (!$file->isValid()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $file->getErrorString()
            ]);
        }

        try {
            $uploadPath = FCPATH . 'uploads/chapters';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $newName = $file->getRandomName();

            if ($file->move($uploadPath, $newName)) {
                $chapterId = $this->request->getPost('chapter_id');
                $imagePath = 'uploads/chapters/' . $newName;
                
                if ($chapterId) {
                    // Add image to existing chapter
                    $maxOrder = $this->chapterImageModel
                        ->where('chapter_id', $chapterId)
                        ->selectMax('image_order')
                        ->get()
                        ->getRow('image_order') ?? 0;

                    $imageData = [
                        'chapter_id' => $chapterId,
                        'image_url' => $imagePath,
                        'image_order' => $maxOrder + 1
                    ];

                    $this->chapterImageModel->insert($imageData);
                    $imageId = $this->chapterImageModel->insertID();
                } else {
                    // Temporary ID for new chapters
                    $imageId = uniqid('temp_');
                }

                return $this->response->setJSON([
                    'success' => true,
                    'path' => $imagePath,
                    'id' => $imageId
                ]);
            }

            throw new \RuntimeException('Failed to move uploaded file');

        } catch (\Exception $e) {
            log_message('error', '[Upload Error] ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi tải lên ảnh'
            ]);
        }
    }

    public function deleteImage($imageId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false]);
        }

        try {
            $image = $this->chapterImageModel->find($imageId);
            if ($image) {
                $this->deleteImageFile($image['image_url']);
                $this->chapterImageModel->delete($imageId);
            }

            return $this->response->setJSON(['success' => true]);

        } catch (\Exception $e) {
            log_message('error', '[Delete Image] ' . $e->getMessage());
            return $this->response->setJSON(['success' => false]);
        }
    }

    public function updateImageOrder()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false]);
        }

        try {
            $order = $this->request->getJSON(true);
            foreach ($order['order'] as $item) {
                $this->chapterImageModel->update($item['id'], [
                    'image_order' => $item['order']
                ]);
            }

            return $this->response->setJSON(['success' => true]);

        } catch (\Exception $e) {
            log_message('error', '[Update Image Order] ' . $e->getMessage());
            return $this->response->setJSON(['success' => false]);
        }
    }

    private function handleChapterImages($chapterId)
    {
        try {
            $postedImages = array_filter((array)$this->request->getPost('images'), function($path) {
                return !empty(trim($path));
            });

            log_message('info', '[Start] Processing images for chapter ' . $chapterId);
            log_message('info', 'Posted images: ' . json_encode($postedImages));

            // Nếu không có ảnh nào được gửi lên, KHÔNG làm gì cả
            if (empty($postedImages)) {
                log_message('info', 'No images to process - keeping all existing images unchanged');
                return true;
            }

            $this->chapterImageModel->where('chapter_id', $chapterId)->delete();
            
            foreach ($postedImages as $index => $imagePath) {
                $imagePath = trim($imagePath);
                
                $insertData = [
                    'chapter_id' => $chapterId,
                    'image_url' => $imagePath,
                    'image_order' => $index + 1
                ];
                
                $this->chapterImageModel->insert($insertData);
                log_message('info', "Added image: {$imagePath} with order " . ($index + 1));
            }

            log_message('info', '[End] Successfully processed ' . count($postedImages) . ' images for chapter ' . $chapterId);
            return true;

        } catch (\Exception $e) {
            log_message('error', 'Error in handleChapterImages: ' . $e->getMessage());
            return false;
        }
    }
    
    private function deleteImageFile($imagePath)
    {
        try {
            $filePath = ROOTPATH . 'public/' . $imagePath;
            if (file_exists($filePath)) {
                unlink($filePath);
                log_message('info', 'Deleted file: ' . $filePath);
                return true;
            }
            return false;
        } catch (\Exception $e) {
            log_message('error', 'Error deleting file: ' . $e->getMessage());
            return false;
        }
    }

    private function handleValidationError($isAjax)
    {
        $errors = $this->validator->getErrors();
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => false,
                'message' => implode("\n", $errors)
            ]);
        }
        return redirect()->back()->withInput()->with('errors', $errors);
    }

    private function handleSuccessResponse($isAjax, $mangaId, $action)
    {
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Chapter đã được ' . $action . ' thành công'
            ]);
        }
        return redirect()->to("admin/manga/$mangaId/chapters")
                        ->with('success', 'Chapter đã được ' . $action . ' thành công');
    }

    private function handleErrorResponse($isAjax, $exception, $action)
    {
        log_message('error', '[Chapter ' . ucfirst($action) . '] Error: ' . $exception->getMessage());
        log_message('error', 'Stack trace: ' . $exception->getTraceAsString());

        if ($isAjax) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi ' . $action . ' chapter'
            ]);
        }
        return redirect()->back()
                        ->withInput()
                        ->with('error', 'Có lỗi xảy ra khi ' . $action . ' chapter');
    }

    private function getValidationRules()
    {
        return [
            'chapter_number' => [
                'rules' => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required' => 'Vui lòng nhập số chapter',
                    'numeric' => 'Số chapter phải là số',
                    'greater_than' => 'Số chapter phải lớn hơn 0'
                ]
            ],
            'title' => [
                'rules' => 'permit_empty|max_length[255]',
                'errors' => [
                    'max_length' => 'Tiêu đề không được vượt quá 255 ký tự'
                ]
            ]
        ];
    }

    /**
     * Save chapter data and return the new chapter ID.
     */
    private function saveChapterData($mangaId)
    {
        $data = [
            'manga_id' => $mangaId,
            'chapter_number' => $this->request->getPost('chapter_number'),
            'title' => $this->request->getPost('title'),
        ];

        $this->chapterModel->insert($data);
        return $this->chapterModel->insertID();
    }
}