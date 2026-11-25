<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KelompokSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_kelompok' => 'Kelompok A (Senin Sesi 1)'],
            ['nama_kelompok' => 'Kelompok B (Senin Sesi 2)'],
            ['nama_kelompok' => 'Kelompok C (Selasa Sesi 1)'],
            ['nama_kelompok' => 'Kelompok D (Selasa Sesi 2)'],
            ['nama_kelompok' => 'Kelompok E (Rabu Sesi 1)'],
            ['nama_kelompok' => 'Kelompok F (Rabu Sesi 2)'],
            // Tambahkan sesuai kebutuhan lab Anda
        ];

        $this->db->table('master_kelompok')->insertBatch($data);
    }
}