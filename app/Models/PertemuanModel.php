<?php

namespace App\Models;

use CodeIgniter\Model;

class PertemuanModel extends Model
{
    protected $table            = 'master_pertemuan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_pertemuan', 'urutan', 'is_graded'];
    
    // Kita urutkan berdasarkan 'urutan' biar rapi di dropdown
    public function getPertemuan() {
        return $this->orderBy('urutan', 'ASC')->findAll();
    }
}