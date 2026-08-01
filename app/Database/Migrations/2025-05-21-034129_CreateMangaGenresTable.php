<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMangaGenresTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'manga_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'genre_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
        ]);
        
        $this->forge->addKey(['manga_id', 'genre_id'], true);
        $this->forge->addForeignKey('manga_id', 'mangas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('genre_id', 'genres', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('manga_genres');
    }

    public function down()
    {
        $this->forge->dropTable('manga_genres');
    }
}