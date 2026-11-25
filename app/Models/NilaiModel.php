<?php

namespace App\Models;

use CodeIgniter\Model;

class NilaiModel extends Model
{
    protected $table            = 'nilai_mingguan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    protected $allowedFields    = [
        'user_id', 
        'pertemuan_ke', 
        'nilai_pretest', 
        'nilai_pendahuluan', 
        'hadir', 
        'waktu_submit',
        'percobaan'
    ];
}