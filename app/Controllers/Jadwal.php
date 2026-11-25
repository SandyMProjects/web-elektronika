<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SesiModel;

class Jadwal extends BaseController
{
    public function index()
    {
        $model = new SesiModel();
        $data = [
            'list_sesi' => $model->findAll()
        ];
        return view('jadwal/index', $data);
    }

    public function update()
    {
        $model = new SesiModel();
        
        $id = $this->request->getPost('id');
        $waktu = $this->request->getPost('waktu');
        
        // Simpan perubahan durasi waktu
        $model->update($id, ['waktu_pengerjaan' => $waktu]);

        return redirect()->to('/atur-jadwal')->with('sukses', 'Durasi waktu berhasil diupdate.');
    }

    public function aktifkan()
    {
        $model = new SesiModel();
        $idSesi = $this->request->getPost('id_sesi');
        $matkul = $this->request->getPost('mata_kuliah');

        if(empty($matkul) || empty($idSesi)) {
            return redirect()->to('/atur-jadwal')->with('error', 'Mata kuliah harus dipilih!');
        }

        $sesi = $model->find($idSesi);
        if ($sesi) {
            // 2. Matikan SEMUA sesi dulu (Reset)
            $model->where('mata_kuliah', $matkul)->set('is_active', 0)->update();

            // 3. Aktifkan sesi yang dipilih
            $model->update($idSesi, [
                'is_active'     => 1,
                'mata_kuliah'   => $matkul,
                'tanggal_mulai' => date('Y-m-d') 
            ]);

            // 4. CATAT LOG (Sekarang variabel $sesi sudah aman dipakai)
            catat_log('JADWAL_UJIAN', "Mengaktifkan ujian untuk Pertemuan " . $sesi['pertemuan_ke'] . " pada Mata Kuliah $matkul");

            return redirect()->to('/atur-jadwal')->with('sukses', 'Pertemuan ' . $sesi['pertemuan_ke'] . ' berhasil diaktifkan! Mata Kuliah: ' . $matkul);
        }

        // Jika ID ngaco/tidak ketemu
        return redirect()->to('/atur-jadwal')->with('error', 'Sesi tidak ditemukan.');
    }

    public function nonaktifkan()
    {
        // Fitur Matikan Semua (Tombol Stop)
        $model = new SesiModel();
        $model->where('id !=', 0)->set('is_active', 0)->update();
        catat_log('JADWAL_UJIAN', "Memberhentikan/Menonaktifkan sesi ujian yang sedang berjalan.");
        return redirect()->to('/atur-jadwal')->with('sukses', 'Semua ujian dinonaktifkan.');
    }
}