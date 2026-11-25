<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PertemuanModel;

class Pertemuan extends BaseController
{
    public function index()
    {
        $model = new PertemuanModel();
        $data['pertemuan'] = $model->orderBy('urutan', 'ASC')->findAll();
        return view('pertemuan/index', $data);
    }

    public function simpan()
    {
        $model = new PertemuanModel();
        $model->save([
            'nama_pertemuan' => $this->request->getPost('nama_pertemuan'),
            'urutan'         => $this->request->getPost('urutan'),
            'is_graded'      => $this->request->getPost('is_graded') // 1 atau 0
        ]);
        catat_log('MASTER_PERTEMUAN', "Menambahkan data pertemuan baru: " . $this->request->getPost('nama_pertemuan'));
        return redirect()->to('/pertemuan')->with('sukses', 'Data pertemuan ditambahkan.');
    }

    public function update($id)
    {
        $model = new PertemuanModel();
        $model->update($id, [
            'nama_pertemuan' => $this->request->getPost('nama_pertemuan'),
            'urutan'         => $this->request->getPost('urutan'),
            'is_graded'      => $this->request->getPost('is_graded')
        ]);
        catat_log('MASTER_PERTEMUAN', "Memperbarui data pertemuan: " . $this->request->getPost('nama_pertemuan'));
        return redirect()->to('/pertemuan')->with('sukses', 'Data pertemuan diperbarui.');
    }

    public function hapus($id)
    {
        $model = new PertemuanModel();
        $dataLama = $model->find($id);

        if ($dataLama) {

            $namaPertemuan = $dataLama['nama_pertemuan'];
            $model->delete($id);

            catat_log('MASTER_PERTEMUAN', "Menghapus data pertemuan: $namaPertemuan");
            return redirect()->to('/pertemuan')->with('sukses', 'Data pertemuan dihapus.');
        }

        return redirect()->to('/pertemuan')->with('error', 'Data tidak ditemukan.');
    }
}