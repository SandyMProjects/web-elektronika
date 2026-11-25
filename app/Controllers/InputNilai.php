<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\NilaiModel;

class InputNilai extends BaseController
{
    public function index()
    {
        return view('nilai/index_menu');
    }

    public function harian()
    {
        $db = \Config\Database::connect();
        $kelompok = $db->table('master_kelompok')->get()->getResultArray();

        $pertemuanModel = new \App\Models\PertemuanModel();
        $listPertemuan = $pertemuanModel->orderBy('urutan', 'ASC')->findAll();

        return view('nilai/pilih_harian', [
            'kelompok' => $kelompok,
            'list_pertemuan' => $listPertemuan
        ]);
    }

    public function formHarian()
    {
        $kelompokID = $this->request->getVar('kelompok');
        $pertemuanID = $this->request->getVar('pertemuan');

        if (!$kelompokID || !$pertemuanID) return redirect()->to('/input-nilai/harian');

        $pertemuanModel = new \App\Models\PertemuanModel();
        $detailPertemuan = $pertemuanModel->find($pertemuanID);

        $userModel = new UserModel();
        $mahasiswa = $userModel->where('kelompok_id', $kelompokID)
                               ->where('role', 'mahasiswa')
                               ->orderBy('nama_lengkap', 'ASC')
                               ->findAll();

        $nilaiModel = new NilaiModel();
        $dataNilai = $nilaiModel->where('pertemuan_ke', $pertemuanID)->findAll();

        $nilaiTersimpan = [];
        foreach ($dataNilai as $n) {
            $nilaiTersimpan[$n['user_id']] = [
                'pendahuluan'  => $n['nilai_pendahuluan'],
                'pretest'      => $n['nilai_pretest'],
                'hadir'        => $n['hadir'],
                'percobaan'    => $n['percobaan'],
                'waktu_submit' => $n['waktu_submit'] ?? null
            ];
        }

        $data = [
            'mahasiswa'       => $mahasiswa,
            'pertemuan_id'    => $pertemuanID,
            'detail_pertemuan'=> $detailPertemuan,
            'kelompok_id'     => $kelompokID,
            'nilai_tersimpan' => $nilaiTersimpan
        ];

        return view('nilai/form_harian', $data);
    }

    public function simpanHarian()
    {
        $nilaiModel = new NilaiModel();
        $db = \Config\Database::connect();

        $pertemuanId = $this->request->getPost('pertemuan');
        $kelompokID  = $this->request->getPost('kelompok_id');

        $postNilai   = $this->request->getPost('nilai_pendahuluan');
        $postPretest = $this->request->getPost('nilai_pretest');
        $postHadir   = $this->request->getPost('hadir');

        if ($postNilai) {
            foreach ($postNilai as $userId => $nilaiLaporan) {

                $isHadir = isset($postHadir[$userId]) ? 1 : 0;

                $dataLama = $nilaiModel->where('user_id', $userId)
                                       ->where('pertemuan_ke', $pertemuanId)
                                       ->first();

                // Nilai pretest hanya ditulis kalau aslab mengisinya.
                // Kolom kosong ('') berarti jangan tulis dan jangan timpa
                // nilai pretest online yang sudah ada.
                $rawPretest = $postPretest[$userId] ?? null;
                $diisiManual = $rawPretest !== null && $rawPretest !== '';

                $pernahPretest = $dataLama && !empty($dataLama['waktu_submit']);

                $dataSimpan = [
                    'user_id'           => $userId,
                    'pertemuan_ke'      => $pertemuanId,
                    'nilai_pendahuluan' => $nilaiLaporan,
                    'hadir'             => $isHadir
                ];

                if ($diisiManual) {
                    $dataSimpan['nilai_pretest'] = $rawPretest;
                    // Nilai manual dihitung sudah dikerjakan.
                    if (!$pernahPretest) {
                        $dataSimpan['waktu_submit'] = date('Y-m-d H:i:s');
                    }
                }

                if ($dataLama) {
                    $dataSimpan['id'] = $dataLama['id'];
                    if ($diisiManual) {
                        $dataSimpan['percobaan'] = ((int)($dataLama['percobaan'] ?? 0) === 0)
                            ? 1 : $dataLama['percobaan'];
                    } else {
                        $dataSimpan['percobaan'] = $pernahPretest
                            ? $dataLama['percobaan'] : 0;
                    }
                } else {
                    $dataSimpan['percobaan'] = $diisiManual ? 1 : 0;
                }

                $nilaiModel->save($dataSimpan);
            }
        }

        $dataKelompok = $db->table('master_kelompok')->where('id', $kelompokID)->get()->getRowArray();
        $namaKelompok = $dataKelompok ? $dataKelompok['nama_kelompok'] : "ID $kelompokID";

        $dataPertemuan = $db->table('master_pertemuan')->where('id', $pertemuanId)->get()->getRowArray();
        $namaPertemuan = $dataPertemuan ? $dataPertemuan['nama_pertemuan'] : "Pertemuan ID $pertemuanId";

        catat_log('INPUT_NILAI', "Menginput/Mengubah Nilai Laporan, Pretest, & Absen untuk Kelompok: $namaKelompok pada $namaPertemuan");

        return redirect()->to("/input-nilai/form-harian?kelompok=$kelompokID&pertemuan=$pertemuanId")->with('sukses', 'Nilai Harian & Pretest berhasil disimpan!');
    }

    public function ujian()
    {
        $db = \Config\Database::connect();
        $matkul = $db->table('users')
                      ->select('mata_kuliah')
                      ->distinct()
                      ->where('role', 'mahasiswa')
                      ->where('mata_kuliah !=', null)
                      ->where('mata_kuliah !=', '')
                      ->get()->getResultArray();

        return view('nilai/pilih_ujian', ['list_matkul' => $matkul]);
    }

    public function formUjian()
    {
        $matkul = $this->request->getVar('mata_kuliah');
        if (!$matkul) return redirect()->to('/input-nilai/ujian');

        $userModel = new UserModel();

        $mahasiswa = $userModel->where('mata_kuliah', $matkul)
                               ->where('role', 'mahasiswa')
                               ->orderBy('nama_lengkap', 'ASC')
                               ->findAll();

        return view('nilai/form_ujian', [
            'mahasiswa' => $mahasiswa,
            'matkul'    => $matkul
        ]);
    }

    public function simpanUjian()
    {
        $userModel = new UserModel();
        $matkul = $this->request->getPost('mata_kuliah');

        $nilaiUts = $this->request->getPost('nilai_uts');
        $nilaiUas = $this->request->getPost('nilai_uas');

        if ($nilaiUts) {
            foreach ($nilaiUts as $userId => $valUts) {
                $valUas = isset($nilaiUas[$userId]) ? $nilaiUas[$userId] : 0;
                $userModel->update($userId, [
                    'nilai_uts' => $valUts,
                    'nilai_uas' => $valUas
                ]);
            }
        }

        catat_log('INPUT_NILAI', "Menginput Nilai UTS & UAS untuk Mata Kuliah: $matkul");
        return redirect()->to("/input-nilai/form-ujian?mata_kuliah=$matkul")->with('sukses', 'Nilai UTS & UAS berhasil disimpan!');
    }

    public function export()
    {
        $db = \Config\Database::connect();
        $matkul = $db->table('users')
                      ->select('mata_kuliah')
                      ->distinct()
                      ->where('role', 'mahasiswa')
                      ->where('mata_kuliah !=', null)
                      ->where('mata_kuliah !=', '')
                      ->get()->getResultArray();

        return view('nilai/pilih_export', ['list_matkul' => $matkul]);
    }

    public function downloadExcel()
    {
        $matkul = $this->request->getPost('mata_kuliah');
        if (!$matkul) return redirect()->to('/input-nilai/export');

        $userModel = new UserModel();
        $nilaiModel = new NilaiModel();

        $db = \Config\Database::connect();
        $listPertemuan = $db->table('master_pertemuan')->get()->getResultArray();

        $mahasiswa = $userModel->where('mata_kuliah', $matkul)
                               ->where('role', 'mahasiswa')
                               ->orderBy('nim', 'ASC')
                               ->findAll();

        $dataRekap = [];

        foreach ($mahasiswa as $m) {
            $nilaiHarian = $nilaiModel->where('user_id', $m['id'])->findAll();

            $mapNilai = [];
            $totalPretest = 0;
            $totalLaporan = 0;
            $jumlahData = 0;

            foreach ($nilaiHarian as $n) {
                $mapNilai[$n['pertemuan_ke']] = [
                    'pretest' => $n['nilai_pretest'],
                    'laporan' => $n['nilai_pendahuluan']
                ];

                $totalPretest += $n['nilai_pretest'];
                $totalLaporan += $n['nilai_pendahuluan'];
                $jumlahData++;
            }

            $pembagi = ($jumlahData > 0) ? $jumlahData : 1;

            $avgPretest = $totalPretest / $pembagi;
            $avgLaporan = $totalLaporan / $pembagi;

            $uts = $m['nilai_uts'] ?? 0;
            $uas = $m['nilai_uas'] ?? 0;

            $nilaiAkhir = ($avgPretest * 0.2) + ($avgLaporan * 0.2) + ($uts * 0.3) + ($uas * 0.3);

            $grade = 'E';
            if ($nilaiAkhir >= 80) $grade = 'A';
            elseif ($nilaiAkhir >= 70) $grade = 'B';
            elseif ($nilaiAkhir >= 60) $grade = 'C';
            elseif ($nilaiAkhir >= 50) $grade = 'D';

            $dataRekap[] = [
                'nim'       => $m['nim'],
                'nama'      => $m['nama_lengkap'],
                'detail'    => $mapNilai,
                'uts'       => $uts,
                'uas'       => $uas,
                'na'        => number_format($nilaiAkhir, 2),
                'grade'     => $grade
            ];
        }

        $data = [
            'matkul' => $matkul,
            'rekap' => $dataRekap,
            'list_pertemuan' => $listPertemuan
        ];

        catat_log('DOWNLOAD_REKAP', "Mendownload file Excel Rekap Nilai untuk Mata Kuliah: $matkul");

        return view('nilai/excel_output', $data);
    }
}
