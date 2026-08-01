<?php

namespace App\Models;

use CodeIgniter\Model;

class ChapterImageModel extends Model
{
    protected $table = 'chapter_images';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    
    protected $allowedFields = [
        'chapter_id',
        'image_url',
        'image_order',
        'created_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';  // Set to empty since we don't have updated_at
    
    protected $validationRules = [
        'chapter_id' => 'required|numeric',
        'image_url' => 'required',
        'image_order' => 'required|numeric'
    ];
}