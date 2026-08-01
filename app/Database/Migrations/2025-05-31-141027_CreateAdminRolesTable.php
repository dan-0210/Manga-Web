<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminRoles extends Migration
{
    public function up()
    {
        // Bảng admin_roles
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'unique' => true,
            ],
            'display_name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'permissions' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('admin_roles');
        
        $this->forge->addColumn('users', [
            'role_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'default' => 0,
            ]
        ]);
        
        // Insert default roles
        $this->db->table('admin_roles')->insertBatch([
            [
                'name' => 'content_admin',
                'display_name' => 'Content Admin',
                'description' => 'Quản lý nội dung truyện và chapter',
                'permissions' => json_encode([
                    'manage_manga', 'manage_chapters'
                ]),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'ui_admin',
                'display_name' => 'UI Admin',
                'description' => 'Quản lý giao diện và quảng cáo',
                'permissions' => json_encode([
                    'manage_ads', 'manage_settings'
                ]),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'system_admin',
                'display_name' => 'System Admin',
                'description' => 'Quản lý hệ thống và người dùng',
                'permissions' => json_encode([
                    'manage_users'
                ]),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('admin_roles');
        $this->forge->dropColumn('users', 'role_id');
    }
}