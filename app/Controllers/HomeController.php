<?php

namespace App\Controllers;
use App\Models\MangaModel;
use App\Models\GenreModel;

class HomeController extends BaseController
{
    protected $mangaModel;
    protected $genreModel;

    public function __construct()
    {
        $this->mangaModel = new MangaModel();
        $this->genreModel = new GenreModel();
    }

    public function index()
    {
        $perPage = 10;
        $page = (int)($this->request->getGet('page') ?? 1);
        $offset = ($page - 1) * $perPage;

        $data['genres'] = $this->genreModel->findAll();

        $allMangas = $this->mangaModel->getWithGenres();
        $total = count($allMangas);
        $totalPages = ceil($total / $perPage);
        $paginatedMangas = array_slice($allMangas, $offset, $perPage);

        $data['posts'] = [
            [
                "title" => "",
                "id" => "manga-list",
                "buttons" => $paginatedMangas
            ]
        ];

        $data['pager'] = [
            'totalPages' => $totalPages,
            'current' => $page
        ];

        return view('home/index', $data);
    }
}
