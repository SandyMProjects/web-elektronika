<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Riwayat extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userModel = new \App\Models\UserModel(); // Pastikan namespace benar

        // --- BAGIAN 1: Ambil Nilai Harian ---
        $builder = $db->table('nilai_mingguan');
        
        // PERBAIKAN PENTING DI SINI:
        // 1. Ambil 'nama_pertemuan' agar yang muncul teks "Pertemuan 1", bukan angka urutan global.
        // 2. Pastikan 'nilai_mingguan.hadir' terambil jelas.
        $builder->select('nilai_mingguan.*, master_pertemuan.urutan, master_pertemuan.nama_pertemuan');
        
        // Join ke master_pertemuan
        $builder->join('master_pertemuan', 'master_pertemuan.id = nilai_mingguan.pertemuan_ke', 'left');
        
        // Filter User
        $builder->where('nilai_mingguan.user_id', session()->get('id'));
        
        // Urutkan (Tetap pakai urutan master agar rapi 1, 2, 3...)
        $builder->orderBy('master_pertemuan.urutan', 'ASC'); 
        
        $dataRiwayat = $builder->get()->getResultArray();

        // --- BAGIAN 2: Ambil UTS/UAS ---
        $dataUser = $userModel->find(session()->get('id'));

        $data = [
            'title'     => 'Riwayat Nilai',
            'riwayat'   => $dataRiwayat,
            'nilai_uts' => !empty($dataUser['nilai_uts']) ? $dataUser['nilai_uts'] : '-',
            'nilai_uas' => !empty($dataUser['nilai_uas']) ? $dataUser['nilai_uas'] : '-'
        ];

        return view('mahasiswa/riwayat', $data);
    }
}