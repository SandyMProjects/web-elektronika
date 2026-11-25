<?php

namespace App\Models;

use CodeIgniter\Model;

class KelompokModel extends Model
{
    protected $table            = 'master_kelompok';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_kelompok'];
}