<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'role'          => 'admin',
                'username'      => 'admin',
                'password'      => password_hash('admin123', PASSWORD_DEFAULT), // Password: admin123
                'nama_lengkap'  => 'Super Admin',
                'nim'           => null,
                'kelompok_id'   => null,
                'status_akun'   => 'aktif',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'role'          => 'mahasiswa',
                'username'      => null,
                'password'      => null,
                'nama_lengkap'  => 'Mahasiswa Percobaan',
                'nim'           => '101010', // Ini NIM percobaan
                'kelompok_id'   => null,
                'status_akun'   => 'aktif', // Langsung aktif biar bisa login
                'created_at'    => date('Y-m-d H:i:s'),
            ]
        ];

        // Insert data ke tabel users
        $this->db->table('users')->insertBatch($data);
    }
}