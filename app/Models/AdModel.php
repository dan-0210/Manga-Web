<?php

namespace App\Models;

use CodeIgniter\Model;

class AdModel extends Model
{
    protected $table = 'ads';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'title',
        'content',
        'image_url',
        'link_url',
        'position',
        'status',
        'display_order',
        'click_count',
        'view_count',
        'start_date',
        'end_date',
        'created_by'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'title' => 'required|min_length[3]|max_length[255]',
        'position' => 'required|in_list[left_sidebar,right_sidebar]',
        'status' => 'in_list[active,inactive]',
        'display_order' => 'integer',
        // Bỏ hoặc sửa rule này vì link_url có thể null
        // 'link_url' => 'valid_url_strict',
    ];
    protected $validationMessages = [
    'title' => [
        'required' => 'Tiêu đề là bắt buộc',
        'min_length' => 'Tiêu đề phải có ít nhất 3 ký tự',
        'max_length' => 'Tiêu đề không được vượt quá 255 ký tự'
    ],
    'position' => [
        'required' => 'Vị trí hiển thị là bắt buộc',
        'in_list' => 'Vị trí không hợp lệ'
    ]
    ];

    /**
     * Lấy quảng cáo theo vị trí và status
     */
    public function getAdsByPosition($position, $status = 'active')
    {
        return $this->where(['position' => $position, 'status' => $status])
                    ->where('(start_date IS NULL OR start_date <= NOW())')
                    ->where('(end_date IS NULL OR end_date >= NOW())')
                    ->orderBy('display_order', 'ASC')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Lấy quảng cáo cho admin quản lý
     */
    public function getAdsForAdmin($position = null, $status = null)
    {
        $builder = $this->builder();
        
        if ($position) {
            $builder->where('position', $position);
        }
        
        if ($status) {
            $builder->where('status', $status);
        }
        
        return $builder->orderBy('display_order', 'ASC')
                      ->orderBy('created_at', 'DESC')
                      ->get()
                      ->getResultArray();
    }

    /**
     * Cập nhật số lượt click
     */
    public function incrementClick($id)
    {
        $ad = $this->find($id);
        if ($ad) {
            return $this->update($id, [
                'click_count' => $ad['click_count'] + 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        return false;
    }

    /**
     * Cập nhật số lượt view
     */
    public function incrementView($id)
    {
        $ad = $this->find($id);
        if ($ad) {
            return $this->update($id, [
                'view_count' => $ad['view_count'] + 1,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        return false;
    }

    /**
     * Lấy thống kê quảng cáo
     */
    public function getAdStats()
    {
        return [
            'total' => $this->countAll(),
            'active' => $this->where('status', 'active')->countAllResults(),
            'inactive' => $this->where('status', 'inactive')->countAllResults(),
            'left_sidebar' => $this->where('position', 'left_sidebar')->countAllResults(),
            'right_sidebar' => $this->where('position', 'right_sidebar')->countAllResults(),
            'total_clicks' => $this->selectSum('click_count')->first()['click_count'] ?? 0,
            'total_views' => $this->selectSum('view_count')->first()['view_count'] ?? 0,
        ];
    }

    /**
     * Tạo quảng cáo mới
     */
    public function createAd($adData)
    {
        try {
            // Thêm log để debug
            log_message('info', 'Creating ad with data: ' . json_encode($adData));
            
            $adId = $this->insert($adData);
            
            if ($adId) {
                log_message('info', 'Ad created successfully with ID: ' . $adId);
                return ['success' => true, 'id' => $adId];
            } else {
                // Kiểm tra lỗi từ model
                $errors = $this->errors();
                log_message('error', 'Ad insert failed. Model errors: ' . json_encode($errors));
                return ['success' => false, 'errors' => $errors];
            }
        } catch (\Exception $e) {
            log_message('error', 'Create ad error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}