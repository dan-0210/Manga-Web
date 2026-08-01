<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ManagerSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Super Manager',
                'email'      => 'manager@gmail.com',
                'password'   => password_hash('manager111', PASSWORD_DEFAULT),
                'is_admin'   => 0,
                'is_manager' => 1,
                'status'     => 'active',
                'avatar'     => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'last_login' => null,
                'role_id'    => 0
            ],
        ];

        // Kiểm tra xem Manager đã tồn tại chưa
        $builder = $this->db->table('users');
        
        foreach ($data as $manager) {
            $existingManager = $builder->where('email', $manager['email'])->get()->getRow();
            
            if (!$existingManager) {
                $builder->insert($manager);
                echo "Đã tạo Manager: " . $manager['email'] . "\n";
            } else {
                echo "Manager đã tồn tại: " . $manager['email'] . "\n";
            }
        }
    }
}