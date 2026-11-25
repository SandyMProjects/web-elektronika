<?php

namespace App\Models;

use CodeIgniter\Model;

class BankSoalModel extends Model
{
    protected $table            = 'bank_soal';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Pastikan 'created_by' ada disini agar bisa disimpan
    protected $allowedFields    = [
        'bab_pertemuan', 
        'mata_kuliah',
        'pertanyaan', 
        'gambar', 
        'opsi_a', 'gambar_a',
        'opsi_b', 'gambar_b',
        'opsi_c', 'gambar_c',
        'opsi_d', 'gambar_d',
        'kunci_jawaban',
        'created_by' 
    ];
    
    // Ini yang bikin butuh kolom created_at DAN updated_at
    protected $useTimestamps = true; 
}