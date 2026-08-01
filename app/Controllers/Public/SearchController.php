<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\MangaModel;

class SearchController extends BaseController
{
     public function __construct()
    {
        helper('text');  // Add this line to load the text helper
    }
    
    public function index()
    {
        $query = $this->request->getGet('query');
        $mangaModel = new MangaModel();
        
        $data = [
            'title' => 'Kết quả tìm kiếm',
            'query' => $query,
            'results' => []
        ];

        if ($query) {
            $data['results'] = $mangaModel->search($query);
        }

        return view('public/search', $data);
    }
}