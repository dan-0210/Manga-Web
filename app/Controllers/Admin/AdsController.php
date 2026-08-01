<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdModel;
use CodeIgniter\HTTP\ResponseInterface;

class AdsController extends BaseController
{
    protected $adModel;
    protected $validation;

    public function __construct()
    {
        $this->adModel = new AdModel();
        $this->validation = \Config\Services::validation();
        helper(['form', 'url']);
    }


    /**
     * Track click cho quảng cáo - PUBLIC
     */
    public function trackClick($id)
    {
        try {
            log_message('info', "Tracking click for ad ID: {$id}");
            
            $ad = $this->adModel->find($id);
            
            if (!$ad) {
                log_message('warning', "Ad not found: {$id}");
                return redirect()->to('/');
            }

            if ($ad['status'] !== 'active') {
                log_message('warning', "Ad inactive: {$id}");
                return redirect()->to('/');
            }

            // Increment click count
            $this->adModel->update($id, [
                'click_count' => $ad['click_count'] + 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            log_message('info', "Click tracked successfully for ad: {$id}");

            // Redirect to link if exists
            if (!empty($ad['link_url'])) {
                return redirect()->to($ad['link_url']);
            }

            return redirect()->to('/');

        } catch (\Exception $e) {
            log_message('error', 'Error tracking ad click: ' . $e->getMessage());
            return redirect()->to('/');
        }
    }

    /**
     * Track view cho quảng cáo - PUBLIC AJAX
     */
    public function trackView($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Invalid request method'
            ]);
        }

        try {
            $ad = $this->adModel->find($id);
            
            if (!$ad || $ad['status'] !== 'active') {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'Ad not found or inactive'
                ]);
            }

            // Increment view count
            $this->adModel->update($id, [
                'view_count' => $ad['view_count'] + 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            return $this->response->setJSON(['success' => true]);

        } catch (\Exception $e) {
            log_message('error', 'Error tracking ad view: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'Server error'
            ]);
        }
    }

    /**
     * API lấy quảng cáo theo vị trí - PUBLIC
     */
    public function getAdsByPosition($position)
    {
        try {
            $ads = $this->adModel->getAdsByPosition($position, 'active');
            
            return $this->response->setJSON([
                'success' => true,
                'ads' => $ads
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting ads by position: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server error'
            ]);
        }
    }

    /**
     * API lấy tất cả quảng cáo đang hoạt động - PUBLIC
     */
    public function getActiveAds()
    {
        try {
            $leftAds = $this->adModel->getAdsByPosition('left_sidebar', 'active');
            $rightAds = $this->adModel->getAdsByPosition('right_sidebar', 'active');
            
            return $this->response->setJSON([
                'success' => true,
                'left_sidebar' => $leftAds,
                'right_sidebar' => $rightAds
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting active ads: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server error'
            ]);
        }
    }

    /**
     * ===== ADMIN METHODS (CẦN AUTH) =====
     */

    /**
     * Hiển thị danh sách quảng cáo
     */
    public function index()
    {
        if (!hasAdminAccess()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }

        $position = $this->request->getGet('position');
        $status = $this->request->getGet('status');

        try {
            $ads = $this->adModel->getAdsForAdmin($position, $status);
            $stats = $this->adModel->getAdStats();

            $data = [
                'title' => 'Quản lý quảng cáo',
                'ads' => $ads,
                'stats' => $stats,
                'filter_position' => $position,
                'filter_status' => $status
            ];

            return view('admin/ads/ads_managing', $data);

        } catch (\Exception $e) {
            log_message('error', 'Error loading ads list: ' . $e->getMessage());
            return redirect()->to('admin/dashboard')
                           ->with('error', 'Có lỗi xảy ra khi tải danh sách quảng cáo');
        }
    }

    /**
     * Form tạo quảng cáo mới
     */
    public function create()
    {
        if (!hasAdminAccess()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }

        $data = [
            'title' => 'Thêm quảng cáo mới',
            'ad' => null
        ];

        return view('admin/ads/create_ads', $data);
    }

    /**
     * Lưu quảng cáo mới
     */
    public function store()
    {
        if (!hasAdminAccess()) {
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }

        // Validation rules
        $rules = [
            'title' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'Tiêu đề không được để trống',
                    'min_length' => 'Tiêu đề phải có ít nhất 3 ký tự',
                    'max_length' => 'Tiêu đề không được vượt quá 255 ký tự'
                ]
            ],
            'position' => [
                'rules' => 'required|in_list[left_sidebar,right_sidebar]',
                'errors' => [
                    'required' => 'Vui lòng chọn vị trí hiển thị',
                    'in_list' => 'Vị trí hiển thị không hợp lệ'
                ]
            ],
            'display_order' => [
                'rules' => 'required|integer|greater_than[0]',
                'errors' => [
                    'required' => 'Thứ tự hiển thị không được để trống',
                    'integer' => 'Thứ tự hiển thị phải là số nguyên',
                    'greater_than' => 'Thứ tự hiển thị phải lớn hơn 0'
                ]
            ],
            'image' => [
                'rules' => 'uploaded[image]|is_image[image]|max_size[image,2048]',
                'errors' => [
                    'uploaded' => 'Vui lòng chọn file hình ảnh',
                    'is_image' => 'File phải là hình ảnh',
                    'max_size' => 'Kích thước file không được vượt quá 2MB'
                ]
            ]
        ];

        // Validate link_url if provided
        $linkUrl = trim($this->request->getPost('link_url'));
        if (!empty($linkUrl)) {
            $rules['link_url'] = [
                'rules' => 'valid_url',
                'errors' => [
                    'valid_url' => 'Link URL không hợp lệ'
                ]
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        try {
            // Handle image upload
            $imageUrl = $this->uploadImage();
            if (!$imageUrl) {
                return redirect()->back()
                               ->withInput()
                               ->with('error', 'Không thể upload hình ảnh');
            }

            // Prepare data
            $adData = [
                'title' => trim($this->request->getPost('title')),
                'content' => trim($this->request->getPost('content')),
                'image_url' => $imageUrl,
                'link_url' => !empty($linkUrl) ? $linkUrl : null,
                'position' => $this->request->getPost('position'),
                'status' => $this->request->getPost('status') ?: 'active',
                'display_order' => (int)$this->request->getPost('display_order'),
                'start_date' => $this->request->getPost('start_date') ?: null,
                'end_date' => $this->request->getPost('end_date') ?: null,
                'created_by' => session()->get('user_id') ?? 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $adId = $this->adModel->insert($adData);

            if ($adId) {
                return redirect()->to('admin/ads')
                               ->with('success', 'Tạo quảng cáo thành công!');
            } else {
                throw new \Exception('Không thể lưu dữ liệu vào database');
            }

        } catch (\Exception $e) {
            log_message('error', 'Error creating ad: ' . $e->getMessage());
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Form sửa quảng cáo
     */
    public function edit($id)
    {
        if (!hasAdminAccess()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Không có quyền truy cập');
        }

        $ad = $this->adModel->find($id);
        
        if (!$ad) {
            return redirect()->to('admin/ads')
                           ->with('error', 'Không tìm thấy quảng cáo');
        }

        $data = [
            'title' => 'Sửa quảng cáo',
            'ad' => $ad
        ];

        return view('admin/ads/edit_ads', $data);
    }

    /**
     * Cập nhật quảng cáo
     */
    public function update($id)
    {
        if (!hasAdminAccess()) {
            return redirect()->to('/')->with('error', 'Không có quyền truy cập');
        }

        $ad = $this->adModel->find($id);
        if (!$ad) {
            return redirect()->to('admin/ads')
                           ->with('error', 'Không tìm thấy quảng cáo');
        }

        // Validation rules
        $rules = [
            'title' => [
                'rules' => 'required|min_length[3]|max_length[255]',
                'errors' => [
                    'required' => 'Tiêu đề không được để trống',
                    'min_length' => 'Tiêu đề phải có ít nhất 3 ký tự',
                    'max_length' => 'Tiêu đề không được vượt quá 255 ký tự'
                ]
            ],
            'position' => [
                'rules' => 'required|in_list[left_sidebar,right_sidebar]',
                'errors' => [
                    'required' => 'Vui lòng chọn vị trí hiển thị',
                    'in_list' => 'Vị trí hiển thị không hợp lệ'
                ]
            ],
            'display_order' => [
                'rules' => 'required|integer|greater_than[0]',
                'errors' => [
                    'required' => 'Thứ tự hiển thị không được để trống',
                    'integer' => 'Thứ tự hiển thị phải là số nguyên',
                    'greater_than' => 'Thứ tự hiển thị phải lớn hơn 0'
                ]
            ]
        ];

        // Image validation only if uploading new image
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $rules['image'] = [
                'rules' => 'is_image[image]|max_size[image,2048]',
                'errors' => [
                    'is_image' => 'File phải là hình ảnh',
                    'max_size' => 'Kích thước file không được vượt quá 2MB'
                ]
            ];
        }

        // Validate link_url if provided
        $linkUrl = trim($this->request->getPost('link_url'));
        if (!empty($linkUrl)) {
            $rules['link_url'] = [
                'rules' => 'valid_url',
                'errors' => [
                    'valid_url' => 'Link URL không hợp lệ'
                ]
            ];
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                           ->withInput()
                           ->with('errors', $this->validator->getErrors());
        }

        try {
            // Prepare update data
            $updateData = [
                'title' => trim($this->request->getPost('title')),
                'content' => trim($this->request->getPost('content')),
                'link_url' => !empty($linkUrl) ? $linkUrl : null,
                'position' => $this->request->getPost('position'),
                'status' => $this->request->getPost('status') ?: 'active',
                'display_order' => (int)$this->request->getPost('display_order'),
                'start_date' => $this->request->getPost('start_date') ?: null,
                'end_date' => $this->request->getPost('end_date') ?: null,
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Handle new image upload
            if ($image && $image->isValid() && !$image->hasMoved()) {
                $newImageUrl = $this->uploadImage();
                if ($newImageUrl) {
                    // Delete old image
                    if ($ad['image_url'] && file_exists(FCPATH . $ad['image_url'])) {
                        unlink(FCPATH . $ad['image_url']);
                    }
                    $updateData['image_url'] = $newImageUrl;
                }
            }

            $result = $this->adModel->update($id, $updateData);

            if ($result) {
                return redirect()->to('admin/ads')
                               ->with('success', 'Cập nhật quảng cáo thành công!');
            } else {
                throw new \Exception('Không thể cập nhật dữ liệu');
            }

        } catch (\Exception $e) {
            log_message('error', 'Error updating ad: ' . $e->getMessage());
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Xóa quảng cáo
     */
    public function delete($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
        }

        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Không có quyền truy cập'
            ]);
        }

        try {
            $ad = $this->adModel->find($id);
            
            if (!$ad) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Không tìm thấy quảng cáo'
                ]);
            }

            // Delete image file
            if ($ad['image_url'] && file_exists(FCPATH . $ad['image_url'])) {
                unlink(FCPATH . $ad['image_url']);
            }

            $result = $this->adModel->delete($id);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Xóa quảng cáo thành công!'
                ]);
            } else {
                throw new \Exception('Không thể xóa dữ liệu');
            }

        } catch (\Exception $e) {
            log_message('error', 'Error deleting ad: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Toggle status quảng cáo
     */
    public function toggleStatus($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid request method'
            ]);
        }

        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Không có quyền truy cập'
            ]);
        }

        try {
            $ad = $this->adModel->find($id);
            
            if (!$ad) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Không tìm thấy quảng cáo'
                ]);
            }

            $newStatus = $ad['status'] === 'active' ? 'inactive' : 'active';
            
            $result = $this->adModel->update($id, [
                'status' => $newStatus,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            if ($result) {
                return $this->response->setJSON([
                    'success' => true,
                    'status' => $newStatus,
                    'message' => 'Thay đổi trạng thái thành công!'
                ]);
            } else {
                throw new \Exception('Không thể cập nhật trạng thái');
            }

        } catch (\Exception $e) {
            log_message('error', 'Error toggling ad status: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API thống kê quảng cáo
     */
    public function getStats()
    {
        if (!hasAdminAccess()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Không có quyền truy cập'
            ]);
        }

        try {
            $stats = $this->adModel->getAdStats();
            
            return $this->response->setJSON([
                'success' => true,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            log_message('error', 'Error getting ad stats: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server error'
            ]);
        }
    }

    /**
     * ===== PRIVATE HELPER METHODS =====
     */

    /**
     * Upload image helper
     */
    private function uploadImage()
    {
        $image = $this->request->getFile('image');
        
        if (!$image || !$image->isValid() || $image->hasMoved()) {
            return false;
        }

        // Create upload directory if not exists
        $uploadsDir = FCPATH . 'uploads/ads/';
        if (!is_dir($uploadsDir)) {
            if (!mkdir($uploadsDir, 0755, true)) {
                log_message('error', 'Cannot create ads directory: ' . $uploadsDir);
                return false;
            }
        }

        // Generate unique filename
        $newName = $image->getRandomName();
        
        // Move uploaded file
        if ($image->move($uploadsDir, $newName)) {
            return 'uploads/ads/' . $newName;
        }

        return false;
    }
}