<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GenreModel;

class GenreController extends BaseController
{
    protected $genreModel;

    public function __construct()
    {
        $this->genreModel = new GenreModel();
        
        if (!session()->get('isAdmin')) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }
    }

    public function index()
    {
        if (!canManageGenres()) {
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }

        $data = [
            'title' => 'Quản lý thể loại',
            'genres' => $this->genreModel->findAll()
        ];

        return view('admin/genre/genre_managing', $data);
    }

    public function list()
    {
        return $this->index();
    }

    public function create()
    {
        if (!canManageGenres()) {
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }

        $data = [
            'title' => 'Thêm thể loại mới'
        ];

        return view('admin/genre/create_genre', $data);
    }

    public function save()
    {
        if (!canManageGenres()) {
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'name' => [
                'rules' => 'required|min_length[2]|max_length[50]|is_unique[genres.name]',
                'errors' => [
                    'required' => 'Tên thể loại không được để trống',
                    'min_length' => 'Tên thể loại phải có ít nhất 2 ký tự',
                    'max_length' => 'Tên thể loại không được vượt quá 50 ký tự',
                    'is_unique' => 'Thể loại này đã tồn tại'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            session()->setFlashdata('errors', $validation->getErrors());
            return redirect()->back()->withInput();
        }

        try {
            $data = [
                'name' => trim($this->request->getPost('name')),
                'slug' => $this->generateSlug($this->request->getPost('name')),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->genreModel->insert($data)) {
                session()->setFlashdata('success', 'Thêm thể loại thành công!');
                return redirect()->to('admin/genre');
            } else {
                session()->setFlashdata('error', 'Có lỗi xảy ra khi thêm thể loại');
                return redirect()->back()->withInput();
            }

        } catch (\Exception $e) {
            log_message('error', 'Error saving genre: ' . $e->getMessage());
            session()->setFlashdata('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function edit($id)
    {
        if (!canManageGenres()) {
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }

        $genre = $this->genreModel->find($id);
        
        if (!$genre) {
            session()->setFlashdata('error', 'Không tìm thấy thể loại');
            return redirect()->to('admin/genre');
        }

        $data = [
            'title' => 'Sửa thể loại',
            'genre' => $genre
        ];

        return view('admin/genre/edit', $data);
    }

    public function update($id)
    {
        if (!canManageGenres()) {
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }

        $genre = $this->genreModel->find($id);
        
        if (!$genre) {
            session()->setFlashdata('error', 'Không tìm thấy thể loại');
            return redirect()->to('admin/genre');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'name' => [
                'rules' => "required|min_length[2]|max_length[50]|is_unique[genres.name,id,{$id}]",
                'errors' => [
                    'required' => 'Tên thể loại không được để trống',
                    'min_length' => 'Tên thể loại phải có ít nhất 2 ký tự',
                    'max_length' => 'Tên thể loại không được vượt quá 50 ký tự',
                    'is_unique' => 'Thể loại này đã tồn tại'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            session()->setFlashdata('errors', $validation->getErrors());
            return redirect()->back()->withInput();
        }

        try {
            $data = [
                'name' => trim($this->request->getPost('name')),
                'slug' => $this->generateSlug($this->request->getPost('name')),
                'description' => trim($this->request->getPost('description')),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($this->genreModel->update($id, $data)) {
                session()->setFlashdata('success', 'Cập nhật thể loại thành công!');
                return redirect()->to('admin/genre');
            } else {
                session()->setFlashdata('error', 'Có lỗi xảy ra khi cập nhật thể loại');
                return redirect()->back()->withInput();
            }

        } catch (\Exception $e) {
            log_message('error', 'Error updating genre: ' . $e->getMessage());
            session()->setFlashdata('error', 'Có lỗi xảy ra: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function delete($id)
    {
        if (!canManageGenres()) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Không có quyền truy cập'
            ]);
        }

        try {
            $genre = $this->genreModel->find($id);
            
            if (!$genre) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Không tìm thấy thể loại'
                ]);
            }

            // Kiểm tra xem có manga nào đang sử dụng thể loại này không
            $mangaGenreModel = new \App\Models\MangaGenreModel();
            $usageCount = $mangaGenreModel->where('genre_id', $id)->countAllResults();

            if ($usageCount > 0) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => "Không thể xóa thể loại này vì đang có {$usageCount} truyện sử dụng"
                ]);
            }

            if ($this->genreModel->delete($id)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'message' => 'Xóa thể loại thành công!'
                ]);
            } else {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Có lỗi xảy ra khi xóa thể loại'
                ]);
            }

        } catch (\Exception $e) {
            log_message('error', 'Error deleting genre: ' . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    private function generateSlug($text)
    {
        // Chuyển thành lowercase
        $text = strtolower($text);
        
        // Xóa dấu tiếng Việt
        $text = $this->removeVietnameseAccents($text);
        
        // Thay thế ký tự không phải chữ số và chữ cái bằng dấu gạch ngang
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);
        
        // Xóa dấu gạch ngang ở đầu và cuối
        $text = trim($text, '-');
        
        return $text;
    }

    private function removeVietnameseAccents($text)
    {
        $accents = [
            'à' => 'a', 'á' => 'a', 'ạ' => 'a', 'ả' => 'a', 'ã' => 'a',
            'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ậ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a',
            'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ặ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a',
            'è' => 'e', 'é' => 'e', 'ẹ' => 'e', 'ẻ' => 'e', 'ẽ' => 'e',
            'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ệ' => 'e', 'ể' => 'e', 'ễ' => 'e',
            'ì' => 'i', 'í' => 'i', 'ị' => 'i', 'ỉ' => 'i', 'ĩ' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ọ' => 'o', 'ỏ' => 'o', 'õ' => 'o',
            'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ộ' => 'o', 'ổ' => 'o', 'ỗ' => 'o',
            'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ợ' => 'o', 'ở' => 'o', 'ỡ' => 'o',
            'ù' => 'u', 'ú' => 'u', 'ụ' => 'u', 'ủ' => 'u', 'ũ' => 'u',
            'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ự' => 'u', 'ử' => 'u', 'ữ' => 'u',
            'ỳ' => 'y', 'ý' => 'y', 'ỵ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y',
            'đ' => 'd'
        ];

        return strtr($text, $accents);
    }
}