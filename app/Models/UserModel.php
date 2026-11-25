<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users'; // Nama tabel di database
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Kolom apa saja yang boleh diisi/diedit oleh aplikasi
    protected $allowedFields    = [
        'username', 
        'password', 
        'role', 
        'nama_lengkap', 
        'nim', 
        'kelompok_id', 
        'rfid_uid', 
        'status_akun',
        'nilai_uts',
        'nilai_uas',
        'email', 
        'mata_kuliah'
    ];

    // Mengaktifkan fitur tanggal otomatis (created_at)
    protected $useTimestamps = true; 
}