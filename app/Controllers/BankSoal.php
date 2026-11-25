<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BankSoalModel;

class BankSoal extends BaseController
{
   public function index()
    {
        $model = new BankSoalModel();
        
        // Ambil filter bab dan matkul dari URL
        $bab = $this->request->getVar('bab') ?? 1;
        $matkul = $this->request->getVar('matkul'); // [BARU] Filter Matkul

        // Query Dasar
        $builder = $model->where('bab_pertemuan', $bab);

        // [BARU] Jika ada filter matkul, tambahkan kondisinya
        if(!empty($matkul)) {
            $builder->where('mata_kuliah', $matkul);
        }

        $data = [
            'list_soal' => $builder->findAll(),
            'bab_aktif' => $bab,
            'matkul_aktif' => $matkul // Kirim balik ke view agar dropdown terpilih
        ];

        return view('bank_soal/index', $data);
    }

    public function tambah()
    {
        return view('bank_soal/tambah');
    }

    private function _uploadGambar($file, $path = 'uploads/soal')
    {
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $namaBaru = $file->getRandomName();
            $file->move($path, $namaBaru);
            return $namaBaru;
        }
        return null;
    }

    private function _hapusFile($namaFile)
    {
        if ($namaFile && file_exists('uploads/soal/' . $namaFile)) {
            unlink('uploads/soal/' . $namaFile);
        }
    }

    public function simpan()
    {
        $model = new BankSoalModel();
        $bab = $this->request->getPost('bab');
        $matkul = $this->request->getPost('mata_kuliah');

        // A. Validasi Pertanyaan (Minimal Text / Gambar)
        $pertanyaan = $this->request->getPost('pertanyaan');
        $fileSoal   = $this->request->getFile('gambar');

        if (empty($pertanyaan) && (!$fileSoal || !$fileSoal->isValid())) {
            return redirect()->back()->withInput()->with('error', 'Pertanyaan utama harus diisi (Teks atau Gambar).');
        }

        // B. Validasi Opsi A-D (Wajib ada isi)
        $opsiList = ['a', 'b', 'c', 'd'];
        foreach ($opsiList as $k) {
            $txt = $this->request->getPost('opsi_' . $k);
            $img = $this->request->getFile('gambar_' . $k);
            
            // Cek: Teks kosong DAN Gambar kosong?
            if (empty($txt) && (!$img || !$img->isValid())) {
                return redirect()->back()->withInput()->with('error', 'Opsi ' . strtoupper($k) . ' tidak boleh kosong (Isi Teks atau Gambar).');
            }
        }

        // C. Proses Upload & Simpan (Sama seperti sebelumnya)
        $namaSoal = $this->_uploadGambar($this->request->getFile('gambar'));
        $namaA    = $this->_uploadGambar($this->request->getFile('gambar_a'));
        $namaB    = $this->_uploadGambar($this->request->getFile('gambar_b'));
        $namaC    = $this->_uploadGambar($this->request->getFile('gambar_c'));
        $namaD    = $this->_uploadGambar($this->request->getFile('gambar_d'));

        $model->save([
            'bab_pertemuan' => $this->request->getPost('bab'),
            'mata_kuliah'   => $matkul,
            'pertanyaan'    => $pertanyaan,
            'gambar'        => $namaSoal,
            'opsi_a'        => $this->request->getPost('opsi_a'),
            'gambar_a'      => $namaA,
            'opsi_b'        => $this->request->getPost('opsi_b'),
            'gambar_b'      => $namaB,
            'opsi_c'        => $this->request->getPost('opsi_c'),
            'gambar_c'      => $namaC,
            'opsi_d'        => $this->request->getPost('opsi_d'),
            'gambar_d'      => $namaD,
            'kunci_jawaban' => $this->request->getPost('kunci'),
            'created_at'    => date('Y-m-d H:i:s')
        ]);
        catat_log('TAMBAH_SOAL', "Menambahkan soal baru untuk Pertemuan $bab dan Mata Kuliah $matkul");
        return redirect()->to('/bank-soal?bab=' . $bab . '&matkul=' . $matkul)
                         ->with('sukses', 'Soal berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $model = new BankSoalModel();
        $data['soal'] = $model->find($id);

        if (!$data['soal']) {
            return redirect()->to('/bank-soal')->with('error', 'Data tidak ditemukan.');
        }
        
        return view('bank_soal/edit', $data);
    }

    public function update($id)
    {
        $model = new BankSoalModel();
        $soalLama = $model->find($id);
        $bab = $this->request->getPost('bab');
        $matkul = $this->request->getPost('mata_kuliah');

        // A. Validasi Opsi A-D (Harus ada: Teks Baru OR Gambar Baru OR Gambar Lama)
        $opsiList = ['a', 'b', 'c', 'd'];
        foreach ($opsiList as $k) {
            $txt = $this->request->getPost('opsi_' . $k);
            $newImg = $this->request->getFile('gambar_' . $k);
            $oldImg = $soalLama['gambar_' . $k]; // Cek di database

            $hasText   = !empty($txt);
            $hasNewImg = ($newImg && $newImg->isValid());
            $hasOldImg = !empty($oldImg);

            if (!$hasText && !$hasNewImg && !$hasOldImg) {
                return redirect()->back()->withInput()->with('error', 'Opsi ' . strtoupper($k) . ' tidak boleh kosong sepenuhnya.');
            }
        }

        // B. Proses Update (Sama seperti sebelumnya)
        $files = [
            'gambar' => 'gambar', 'gambar_a' => 'gambar_a', 
            'gambar_b' => 'gambar_b', 'gambar_c' => 'gambar_c', 'gambar_d' => 'gambar_d'
        ];

        $dataUpdate = [
            'bab_pertemuan' => $bab,
            'mata_kuliah'   => $matkul,
            'pertanyaan'    => $this->request->getPost('pertanyaan'),
            'opsi_a' => $this->request->getPost('opsi_a'),
            'opsi_b' => $this->request->getPost('opsi_b'),
            'opsi_c' => $this->request->getPost('opsi_c'),
            'opsi_d' => $this->request->getPost('opsi_d'),
            'kunci_jawaban' => $this->request->getPost('kunci'),
            'updated_at'    => date('Y-m-d H:i:s')
        ];

        foreach($files as $inputName => $dbCol) {
            $file = $this->request->getFile($inputName);
            if ($file && $file->isValid() && ! $file->hasMoved()) {
                $namaBaru = $file->getRandomName();
                $file->move('uploads/soal', $namaBaru);
                $dataUpdate[$dbCol] = $namaBaru;
                $this->_hapusFile($soalLama[$dbCol]);
            }
        }

        $model->update($id, $dataUpdate);
        catat_log('EDIT_SOAL', "Mengedit konten soal ID: $id pada Pertemuan $bab dan Mata Kuliah $matkul");
        return redirect()->to('/bank-soal?bab=' . $bab . '&matkul=' . $matkul)
                         ->with('sukses', 'Soal berhasil diperbarui!');
    }

    public function hapusGambar($id, $kolom)
    {
        $model = new BankSoalModel();
        $soal = $model->find($id);

        // Security: Pastikan kolom yang diminta valid
        $allowedCols = ['gambar', 'gambar_a', 'gambar_b', 'gambar_c', 'gambar_d'];
        if (!in_array($kolom, $allowedCols)) {
            return redirect()->back()->with('error', 'Kolom tidak valid.');
        }

        // Cek apakah gambar ada?
        if ($soal[$kolom]) {
            // Hapus file fisik
            $this->_hapusFile($soal[$kolom]);
            
            // Set kolom database jadi NULL
            $model->update($id, [$kolom => null]);
        }

        return redirect()->to('/bank-soal/edit/' . $id)->with('sukses', 'Gambar berhasil dihapus.');
    }

    public function hapus($id)
    {
        $model = new BankSoalModel();
        $soal = $model->find($id);
        $bab = $this->request->getPost('bab');


        if($soal) {
            $bab = $soal['bab_pertemuan'];
            // Hapus semua 5 gambar jika ada
            $this->_hapusFile($soal['gambar']);
            $this->_hapusFile($soal['gambar_a']);
            $this->_hapusFile($soal['gambar_b']);
            $this->_hapusFile($soal['gambar_c']);
            $this->_hapusFile($soal['gambar_d']);
            
            $model->delete($id);
            catat_log('HAPUS_SOAL', "Menghapus soal ID: $id pada Pertemuan $bab");
            return redirect()->to('/bank-soal?bab=' . $bab)->with('sukses', 'Data berhasil dihapus.');
        }
        return redirect()->to('/bank-soal')->with('error', 'Data tidak ditemukan.');
    }
}