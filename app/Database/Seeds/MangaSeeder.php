<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MangaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'OnePiece',
                'slug' => 'one-piece',
                'description' => 'OnePiece',
                'cover_image' => 'images/Onepiece-card.jpg',
            ],
            [
                'title' => 'Naruto',
                'slug' => 'naruto',
                'description' => 'Desc.',
                'cover_image' => 'images/Naruto-card.jpg',
            ],
            [
                'title' => 'Gintama',
                'slug' => 'gintama',
                'description' => 'Desc.',
                'cover_image' => 'images/Gintama-card.jpg',
            ],
            [
                'title' => 'Soso No Frieren',
                'slug' => 'frieren',
                'description' => 'Desc.',
                'cover_image' => 'images/Frieren-card.jpg',
            ],
            [
                'title' => 'Attack on Titan',
                'slug' => 'attack-on-titan',
                'description' => 'Desc.',
                'cover_image' => 'images/Attack-on-titan-card.jpg',
            ],
            [
                'title' => 'Dragon Ball',
                'slug' => 'dragon-ball',
                'description' => 'Desc.',
                'cover_image' => 'images/Dragon-ball-card.jpg',
            ],
            [
                'title' => 'Demon Slayer',
                'slug' => 'demon-slayer',
                'description' => 'Desc.',
                'cover_image' => 'images/DemonSlayer-card.jpg',
            ],
            [
                'title' => 'Doraemon',
                'slug' => 'doraemon',
                'description' => 'Desc.',
                'cover_image' => 'images/Doraemon-card.jpg',
            ],
                        [
                'title' => 'Bleach',
                'slug' => 'bleach',
                'description' => 'Desc.',
                'cover_image' => 'images/Bleach-card.jpg',
            ],
                        [
                'title' => 'Toriko',
                'slug' => 'toriko',
                'description' => 'Desc.',
                'cover_image' => 'images/Toriko-card.jpg',
            ],
                        [
                'title' => 'Death Note',
                'slug' => 'death-note',
                'description' => 'Desc.',
                'cover_image' => 'images/deathnote-card.jpg',
            ],
                        [
                'title' => 'Fairytail',
                'slug' => 'fairytail',
                'description' => 'Desc.',
                'cover_image' => 'images/Fairytail-card.jpg',
            ]
        ];
        
        $this->db->table('mangas')->insertBatch($data);
    }
}