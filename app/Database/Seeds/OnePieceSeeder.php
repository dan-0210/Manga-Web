<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OnePieceSeeder extends Seeder
{
    public function run()
    {
        $mangaData = [
            'title' => 'One Piece',
            'slug' => 'one-piece',
            'author' => 'Eiichiro Oda',
            'description' => 'One Piece là câu chuyện về Monkey D. Luffy, một cậu bé có khả năng co giãn như cao su sau khi vô tình ăn phải Gomu Gomu no Mi - một trái ác quỷ. Luffy khám phá vùng biển Grand Line cùng băng hải tặc Mũ Rơm của mình để tìm kiếm kho báu vĩ đại nhất được gọi là "One Piece" và trở thành Vua Hải Tặc tiếp theo.',
            'cover_image' => 'images/Onepiece-card.jpg',
            'status' => 'ongoing',
        ];
        $this->db->table('mangas')->insert($mangaData);
        $mangaId = $this->db->insertID();

        $genreIds = $this->db->table('genres')
            ->select('id')
            ->whereIn('name', ['Hành động', 'Phiêu lưu', 'Hài hước', 'Drama'])
            ->get()
            ->getResultArray();

        foreach ($genreIds as $genre) {
            $this->db->table('manga_genres')->insert([
                'manga_id' => $mangaId,
                'genre_id' => $genre['id'],
            ]);
        }
    }
}

