<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReadingHistoriesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'manga_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'chapter_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'chapter_number' => [
                'type' => 'DECIMAL',
                'constraint' => '5,2',
            ],
            'last_read_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'progress' => [
                'type' => 'INT',
                'constraint' => 3,
                'default' => 0,
                'comment' => 'Reading progress percentage (0-100)',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'manga_id'], false, true); // Unique key
        $this->forge->addKey('user_id');
        $this->forge->addKey('manga_id');
        $this->forge->addKey('chapter_id');
        $this->forge->addKey('last_read_at');
        
        // Foreign keys
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('manga_id', 'mangas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('chapter_id', 'chapters', 'id', 'CASCADE', 'CASCADE');
        
        $this->forge->createTable('reading_histories');
        
        echo "Table reading_histories created successfully.\n";
    }

    public function down()
    {
        $this->forge->dropTable('reading_histories');
    }
}
