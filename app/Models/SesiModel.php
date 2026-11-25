<?php

namespace App\Models;

use CodeIgniter\Model;

class SesiModel extends Model
{
    protected $table            = 'sesi_praktikum';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['pertemuan_ke', 'mata_kuliah', 'waktu_pengerjaan', 'is_active', 'tanggal_mulai'];
}