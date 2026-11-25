<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class LogAktivitas extends BaseController
{
    public function index()
    {
        // 1. KEAMANAN: Cek apakah Admin?
        if (session()->get('role') != 'admin') {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('activity_logs');
        
        // 2. JOIN: Ambil nama pelaku dari tabel users
        $builder->select('activity_logs.*, users.nama_lengkap, users.role');
        $builder->join('users', 'users.id = activity_logs.user_id', 'left');
        
        // 3. ORDER: Yang terbaru paling atas
        $builder->orderBy('activity_logs.created_at', 'DESC');
        
        // Batasi 500 log terakhir agar tidak berat
        $data = [
            'title' => 'Log Aktivitas Sistem',
            'logs'  => $builder->get(500)->getResultArray()
        ];

        return view('admin/log_index', $data);
    }
    
    // Fitur Hapus Log (Opsional: Bersihkan log lama)
    public function bersihkan()
    {
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard');
        
        $db = \Config\Database::connect();
        // Hapus log yang lebih tua dari 30 hari
        $db->query("DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
        
        // Catat bahwa admin membersihkan log
        catat_log('BERSIH_LOG', 'Admin membersihkan log aktivitas lama.');
        
        return redirect()->to('/log-aktivitas')->with('sukses', 'Log aktivitas lama berhasil dibersihkan.');
    }
}