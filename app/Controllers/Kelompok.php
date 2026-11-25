<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KelompokModel;
use App\Models\UserModel;

class Kelompok extends BaseController
{
    public function index()
    {
        $model = new KelompokModel();
        
        // Kita hitung juga jumlah mahasiswa per kelompok untuk info
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT mk.*, COUNT(u.id) as jumlah_mhs 
            FROM master_kelompok mk 
            LEFT JOIN users u ON u.kelompok_id = mk.id AND u.role = 'mahasiswa'
            GROUP BY mk.id
            ORDER BY mk.nama_kelompok ASC
        ");

        $data['kelompok'] = $query->getResultArray();
        return view('kelompok/index', $data);
    }

    public function simpan()
    {
        $model = new KelompokModel();
        $namaKelompok = $this->request->getPost('nama_kelompok'); // Ambil input

        $model->save([
            'nama_kelompok' => $namaKelompok
        ]);

        catat_log('MASTER_KELOMPOK', "Menambahkan data kelompok baru: $namaKelompok");
        
        return redirect()->to('/kelompok')->with('sukses', 'Kelompok baru berhasil ditambahkan.');
    }

    public function update($id)
    {
        $model = new KelompokModel();
        $namaBaru = $this->request->getPost('nama_kelompok'); // Ambil input nama baru

        $model->update($id, [
            'nama_kelompok' => $namaBaru
        ]);

        catat_log('MASTER_KELOMPOK', "Mengubah nama kelompok ID $id menjadi: $namaBaru");
        
        return redirect()->to('/kelompok')->with('sukses', 'Nama kelompok diperbarui.');
    }

    public function hapus($id)
    {
        $model = new KelompokModel();
        $userModel = new UserModel();

        // Ambil data dulu sebelum dihapus
        $dataKelompok = $model->find($id);

        if (!$dataKelompok) {
            return redirect()->to('/kelompok')->with('error', 'Data tidak ditemukan.');
        }

        $cekUser = $userModel->where('kelompok_id', $id)->countAllResults();
        
        if ($cekUser > 0) {
            return redirect()->to('/kelompok')->with('error', "Gagal hapus! Masih ada $cekUser mahasiswa di kelompok ini.");
        }

        $namaKelompok = $dataKelompok['nama_kelompok']; // Simpan nama
        $model->delete($id);

        catat_log('MASTER_KELOMPOK', "Menghapus kelompok: $namaKelompok");
        
        return redirect()->to('/kelompok')->with('sukses', 'Kelompok berhasil dihapus.');
    }
}