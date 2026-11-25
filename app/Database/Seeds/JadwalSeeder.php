<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JadwalSeeder extends Seeder
{
    public function run()
    {
        $data = [];
        // Kita buat data untuk Pertemuan 1 sampai 8
        for ($i = 1; $i <= 8; $i++) {
            $data[] = [
                'pertemuan_ke'      => $i,
                'waktu_pengerjaan'  => 10, // Default 10 menit
                'is_active'         => 0,  // Default Nonaktif
                'tanggal_mulai'     => null
            ];
        }

        // Masukkan ke tabel
        $this->db->table('sesi_praktikum')->insertBatch($data);
    }
}