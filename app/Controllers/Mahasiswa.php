<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SesiModel;
use App\Models\NilaiModel;
use App\Models\BankSoalModel;

class Mahasiswa extends BaseController
{
    // =========================================================================
    // 1. INDEX: MENAMPILKAN DATA & FILTER (FITUR BARU)
    // =========================================================================
    public function index()
    {
        // --- A. JIKA YANG LOGIN MAHASISWA (Redirect ke Dashboard) ---
        if (session()->get('role') == 'mahasiswa') {
            return redirect()->to('/dashboard');
        }

        // --- B. JIKA YANG LOGIN ADMIN (Logika Filter Data) ---
        $db = \Config\Database::connect();
        $request = \Config\Services::request(); 

        // 1. Ambil Parameter Filter dari URL (GET)
        $filterKelompok = $request->getGet('kelompok');
        $filterMatkul   = $request->getGet('matkul');

        // 2. Siapkan Builder Database
        $builder = $db->table('users');
        $builder->select('users.*, master_kelompok.nama_kelompok');
        $builder->join('master_kelompok', 'master_kelompok.id = users.kelompok_id', 'left');
        $builder->where('role', 'mahasiswa');

        // 3. Terapkan Filter (Jika dropdown dipilih)
        if (!empty($filterKelompok)) {
            $builder->where('users.kelompok_id', $filterKelompok);
        }
        if (!empty($filterMatkul)) {
            $builder->where('users.mata_kuliah', $filterMatkul);
        }

        // Urutkan data
        $builder->orderBy('users.created_at', 'DESC');
        
        // EKSEKUSI QUERY (Ini variabel yang error sebelumnya)
        $mahasiswa = $builder->get()->getResultArray();

        // 4. Siapkan Data Dropdown (Agar View Tidak Error)
        // A. Daftar Semua Kelompok
        $listKelompok = $db->table('master_kelompok')->orderBy('nama_kelompok', 'ASC')->get()->getResultArray();
        
        // B. Daftar Mata Kuliah Unik
        $listMatkul = $db->table('users')
                         ->select('mata_kuliah')
                         ->distinct()
                         ->where('role', 'mahasiswa')
                         ->where('mata_kuliah !=', '')
                         ->where('mata_kuliah IS NOT NULL')
                         ->orderBy('mata_kuliah', 'ASC')
                         ->get()->getResultArray();

        // 5. PACKING DATA KE VIEW
        $data = [
            'title'          => 'Data Mahasiswa',
            'mahasiswa'      => $mahasiswa,     // <--- Pastikan baris ini ada!
            'kelompok'       => $listKelompok,  // Dikirim sebagai $kelompok di View
            'list_matkul'    => $listMatkul,
            'sel_kelompok'   => $filterKelompok, 
            'sel_matkul'     => $filterMatkul
        ];

        return view('mahasiswa/index', $data);
    }

    // =========================================================================
    // 2. FITUR-FITUR LAIN (JANGAN DIHAPUS)
    // =========================================================================
    
    public function terima($id)
    {
        $model = new UserModel();
        $model->update($id, ['status_akun' => 'aktif']);
        return redirect()->back()->with('sukses', 'Mahasiswa berhasil diaktifkan.');
    }

    public function hapus($id)
    {
        $model = new UserModel();
        $model->delete($id);
        catat_log('HAPUS_MAHASISWA', "Menghapus mahasiswa ID: $id secara permanen.");
        return redirect()->back()->with('sukses', 'Data mahasiswa dihapus.');
    }

    public function edit($id)
    {
        $userModel = new UserModel();
        $db = \Config\Database::connect();

        $mahasiswa = $userModel->find($id);
        if (!$mahasiswa) {
            return redirect()->to('/validasi-mahasiswa')->with('error', 'Data tidak ditemukan.');
        }

        $kelompok = $db->table('master_kelompok')->get()->getResultArray();

        $data = [
            'm' => $mahasiswa,
            'list_kelompok' => $kelompok
        ];

        return view('mahasiswa/edit', $data);
    }

    public function update($id)
    {
        $userModel = new UserModel();
        
        $email = $this->request->getPost('email');
        $matkul = $this->request->getPost('mata_kuliah');

        // Validasi Domain Email
        if (!str_ends_with($email, '@mahasiswa.unikom.ac.id')) {
            return redirect()->back()->withInput()->with('error', 'Format email harus @mahasiswa.unikom.ac.id');
        }

        $dataUpdate = [
            'nim'          => $this->request->getPost('nim'),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'kelompok_id'  => $this->request->getPost('kelompok_id'),
            'email'        => $email,
            'mata_kuliah'  => $matkul
        ];

        $pass = $this->request->getPost('password');
        if(!empty($pass)){
            $dataUpdate['password'] = password_hash($pass, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $dataUpdate);
        catat_log('EDIT_MAHASISWA', 'Mengedit data mahasiswa NIM: ' . $this->request->getPost('nim'));
        return redirect()->to('/validasi-mahasiswa')->with('sukses', 'Data berhasil diperbarui.');
    }

    public function bulkAction()
    {
        $userModel = new UserModel();
        $ids = $this->request->getPost('ids'); 
        $action = $this->request->getPost('action'); 

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Tidak ada data mahasiswa yang dipilih.');
        }
        $dataSiswa = $userModel->whereIn('id', $ids)->findAll();
        $listNama = implode(', ', array_column($dataSiswa, 'nama_lengkap'));

        if ($action == 'delete') {
            $userModel->delete($ids);
            catat_log('HAPUS_MASSAL', 'Menghapus ' . count($ids) . ' mahasiswa: ' . $listNama);
            $msg = count($ids) . ' Mahasiswa berhasil dihapus.';
        } 
        elseif ($action == 'pindah') {
            $targetKelompok = $this->request->getPost('target_kelompok');
            
            if (empty($targetKelompok)) {
                return redirect()->back()->with('error', 'Silakan pilih kelompok tujuan.');
            }

            $db = \Config\Database::connect();
            $dataKelompok = $db->table('master_kelompok')->where('id', $targetKelompok)->get()->getRowArray();
            $namaGroup = $dataKelompok ? $dataKelompok['nama_kelompok'] : $targetKelompok;
            $userModel->whereIn('id', $ids)
                      ->set(['kelompok_id' => $targetKelompok])
                      ->update();
            catat_log('PINDAH_KELOMPOK', "Memindahkan ke $namaGroup: $listNama");
            $msg = count($ids) . ' Mahasiswa berhasil dipindahkan kelompoknya.';
        }

        return redirect()->to('/validasi-mahasiswa')->with('sukses', $msg);
    }

    public function hapusPerKelompok()
    {
        $userModel = new UserModel();
        $kelompokId = $this->request->getPost('kelompok_id');

        if (empty($kelompokId)) {
            return redirect()->back()->with('error', 'Pilih kelompok yang ingin dikosongkan.');
        }

        $db = \Config\Database::connect();
        $dataKelompok = $db->table('master_kelompok')->where('id', $kelompokId)->get()->getRowArray();
        $namaKelompok = $dataKelompok ? $dataKelompok['nama_kelompok'] : "ID $kelompokId";
        $userModel->where('kelompok_id', $kelompokId)
                  ->where('role', 'mahasiswa')
                  ->delete();
        catat_log('WIPE_GROUP', "Menghapus SEMUA mahasiswa di Kelompok $namaKelompok");
        return redirect()->to('/validasi-mahasiswa')->with('sukses', 'Semua data mahasiswa di kelompok tersebut telah dihapus.');
    }
}