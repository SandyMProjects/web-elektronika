<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table            = 'pengaturan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['nama_setting', 'nilai'];

    // Ambil nilai berdasarkan nama_setting
    public function getVal($key) {
        $data = $this->where('nama_setting', $key)->first();
        return $data ? $data['nilai'] : null;
    }

    // Update atau Buat baru jika belum ada
    public function updateVal($key, $value) {
        $existing = $this->where('nama_setting', $key)->first();
        
        if ($existing) {
            return $this->update($existing['id'], ['nilai' => $value]);
        } else {
            return $this->insert(['nama_setting' => $key, 'nilai' => $value]);
        }
    }
}