<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMangaSubscribesTableNew extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'manga_id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'created_at' => [
                'type'           => 'datetime',
                'null'           => true,
            ],
            'updated_at' => [
                'type'           => 'datetime',
                'null'           => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'manga_id']);
        $this->forge->addKey('user_id');
        $this->forge->addKey('manga_id');
              
        $this->forge->createTable('manga_subscribes');
    }

    public function down()
    {
        $this->forge->dropTable('manga_subscribes');
    }
}
