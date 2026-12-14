<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Data default users
        $data = [
            // Admin users
            [
                'name' => 'Admin GriyaGata',
                'email' => 'admin@griyagata.com',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
                'role' => 'admin',
                'phone' => '08123456789',
                'address' => 'Jalan Properti No. 1, Kota, Indonesia',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Admin Test',
                'email' => 'test@griyagata.com',
                'password' => password_hash('password123', PASSWORD_BCRYPT),
                'role' => 'admin',
                'phone' => '08999888777',
                'address' => 'Test Address',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Agen users
            [
                'name' => 'Agen Professional',
                'email' => 'agen@griyagata.com',
                'password' => password_hash('agen123', PASSWORD_BCRYPT),
                'role' => 'agen',
                'phone' => '08777666555',
                'address' => 'Jalan Agen No. 2, Kota, Indonesia',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Owner users
            [
                'name' => 'Pemilik Properti',
                'email' => 'owner@griyagata.com',
                'password' => password_hash('owner123', PASSWORD_BCRYPT),
                'role' => 'owner',
                'phone' => '08555444333',
                'address' => 'Jalan Owner No. 3, Kota, Indonesia',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Pembeli user
            [
                'name' => 'Pembeli Properti',
                'email' => 'pembeli@griyagata.com',
                'password' => password_hash('pembeli123', PASSWORD_BCRYPT),
                'role' => 'pembeli',
                'phone' => '08333222111',
                'address' => 'Jalan Pembeli No. 4, Kota, Indonesia',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Menggunakan Query Builder untuk insert data
        $this->db->table('users')->insertBatch($data);
    }
}

