<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin',
            'email'    => 'admin@example.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'     => 'admin',
        ];

        // Check if admin already exists
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $existing = $builder->where('email', 'admin@example.com')->get()->getRow();

        if (!$existing) {
            $this->db->table('users')->insert($data);
            echo "Admin user created successfully.\nEmail: admin@example.com\nPassword: admin123";
        } else {
            echo "Admin user already exists.";
        }
    }
}
