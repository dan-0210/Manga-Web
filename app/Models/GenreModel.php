<?php


namespace App\Models;

use CodeIgniter\Model;

class GenreModel extends Model
{
    protected $table = 'genres';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'name',
        'slug',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = false; // Tự quản lý timestamps
    protected $dateFormat = 'datetime';

    // Validation rules
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[50]',
        'slug' => 'permit_empty|max_length[100]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Tên thể loại không được để trống',
            'min_length' => 'Tên thể loại phải có ít nhất 2 ký tự',
            'max_length' => 'Tên thể loại không được vượt quá 50 ký tự'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];
}