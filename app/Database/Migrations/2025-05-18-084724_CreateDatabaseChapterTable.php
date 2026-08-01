<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDatabaseChapterTable extends Migration
{
    public function up()
    {
        // Create chapters table first
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'manga_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'chapter_number' => [
                'type'       => 'INT',
                'constraint' => '11', 
            ],
            'title' => [                    // Optional chapter title
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'      => true,
            ],
            'views' => [                    // Track chapter views
                'type'       => 'INT',
                'constraint' => 11,
                'default'   => 0,
            ],
            'status' => [                   // For draft/published status
                'type'       => 'ENUM',
                'constraint' => ['draft', 'published'],
                'default'   => 'published',
            ],
            'created_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ],
            'updated_at' => [
                'type'    => 'DATETIME',
                'null'    => true,
            ]
        ]);

        // Add keys and constraints
        $this->forge->addKey('id', true);
        $this->forge->addKey(['manga_id', 'chapter_number'], false, true); // Unique constraint
        $this->forge->addForeignKey('manga_id', 'mangas', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('chapters');

        // Create chapter_images table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'chapter_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'image_order' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'image_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [               // Track when images are added
                'type'    => 'DATETIME',
                'null'    => true,
            ]
        ]);

        // Add keys and constraints for chapter_images
        $this->forge->addKey('id', true);
        $this->forge->addKey(['chapter_id', 'image_order'], false, true); // Unique constraint
        $this->forge->addForeignKey('chapter_id', 'chapters', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('chapter_images');
    }

    public function down()
    {
        // Drop tables in reverse order due to foreign key constraints
        $this->forge->dropTable('chapter_images');
        $this->forge->dropTable('chapters');
    }
}