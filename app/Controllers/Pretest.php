<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SesiModel;
use App\Models\BankSoalModel;
use App\Models\NilaiModel;
use App\Models\UserModel;

class Pretest extends BaseController
{
    // Menentukan boleh ujian atau tidak, lalu memuat soal.
    public function index()
    {
        $sesiModel = new SesiModel();
        $nilaiModel = new NilaiModel();
        $bankSoalModel = new BankSoalModel();
        $userModel = new UserModel();
        $db = \Config\Database::connect();

        $userId = session()->get('id');
        $user = $userModel->find($userId);

        if (!$user || empty($user['mata_kuliah'])) {
            return view('pretest/belum_mulai', ['pesan' => 'Akun Anda belum memiliki Mata Kuliah. Hubungi Asisten.']);
        }

        $matkulUser = $user['mata_kuliah'];

        $sesiAktif = $sesiModel->where('is_active', 1)
                               ->where('mata_kuliah', $matkulUser)
                               ->orderBy('id', 'ASC')
                               ->first();
        if (!$sesiAktif) return view('pretest/belum_mulai', ['pesan' => 'Tidak ada jadwal aktif.']);

        $angkaMateri = $sesiAktif['pertemuan_ke'];
        $masterData = $db->table('master_pertemuan')
                         ->where('nama_pertemuan', "Pertemuan $angkaMateri")
                         ->orderBy('id', 'ASC')
                         ->get()->getRowArray();
        $idPertemuanFix = $masterData ? $masterData['id'] : $angkaMateri;

        $dataNilai = $nilaiModel->where([
            'user_id'      => $userId,
            'pertemuan_ke' => $idPertemuanFix
        ])->first();

        $waktuPengerjaan = 10;
        $percobaanKe = 1;

        // Sudah mengerjakan hanya kalau waktu_submit terisi. Baris tanpa
        // waktu_submit (nilai dari input aslab, belum pretest) dianggap
        // belum pernah mengerjakan, walau nilai_pretest-nya 0.
        $sudahMengerjakan = $dataNilai
            && !empty($dataNilai['waktu_submit'])
            && (int)($dataNilai['percobaan'] ?? 0) >= 1;

        if ($sudahMengerjakan) {
            if ($dataNilai['percobaan'] == 1 && $dataNilai['nilai_pretest'] >= 60) {
                return $this->tampilanSudahMengerjakan($sesiAktif, $dataNilai, 'LULUS_MURNI');
            }

            if ($dataNilai['percobaan'] >= 2) {
                $status = ($dataNilai['nilai_pretest'] >= 50) ? 'LULUS_REMEDIAL' : 'GAGAL_REMEDIAL';
                return $this->tampilanSudahMengerjakan($sesiAktif, $dataNilai, $status);
            }

            if ($dataNilai['percobaan'] == 1 && $dataNilai['nilai_pretest'] < 60) {
                if (session()->getFlashdata('baru_selesai_ujian')) {
                    return $this->tampilanSudahMengerjakan($sesiAktif, $dataNilai, 'GAGAL_PERCOBAAN_1');
                }

                $percobaanKe = 2;
                $waktuPengerjaan = 5;
                session()->setFlashdata('info_ujian', 'REMEDIAL: Percobaan terakhir. Waktu 5 Menit.');
            }
        }

        // Refresh di tengah ujian: lanjutkan soal dan sisa waktu yang sama,
        // jangan acak ulang soal dan jangan reset jawaban.
        $ujianBerjalan = session()->get('ujian_pertemuan') == $idPertemuanFix
            && session()->get('percobaan_saat_ini') == $percobaanKe
            && is_array(session()->get('ujian_soal_ids'))
            && !empty(session()->get('ujian_soal_ids'))
            && session()->get('ujian_deadline');

        $soal = [];
        if ($ujianBerjalan) {
            $idsTersimpan = session()->get('ujian_soal_ids');
            $soalTersimpan = $bankSoalModel->whereIn('id', $idsTersimpan)->findAll();
            $mapSoal = [];
            foreach ($soalTersimpan as $s) {
                $mapSoal[$s['id']] = $s;
            }
            foreach ($idsTersimpan as $idSoal) {
                if (isset($mapSoal[$idSoal])) {
                    $soal[] = $mapSoal[$idSoal];
                }
            }
            if (count($soal) < 10) {
                $ujianBerjalan = false;
                $soal = [];
            }
        }

        if (!$ujianBerjalan) {
            $soal = $bankSoalModel->where('bab_pertemuan', $sesiAktif['pertemuan_ke'])
                                  ->where('mata_kuliah', $matkulUser)
                                  ->orderBy('RAND()')
                                  ->findAll(10);

            if (count($soal) < 10) {
                return view('pretest/belum_mulai', ['pesan' => "Soal untuk $matkulUser belum lengkap (Butuh 10, Tersedia ".count($soal).")."]);
            }

            session()->set('jumlah_salah', 0);
            session()->set('jumlah_benar', 0);
            session()->set('percobaan_saat_ini', $percobaanKe);
            session()->set('ujian_matkul', $matkulUser);
            session()->set('ujian_pertemuan', $idPertemuanFix);
            session()->set('ujian_soal_ids', array_column($soal, 'id'));
            session()->set('ujian_jawaban', []);
            session()->set('ujian_deadline', time() + ($waktuPengerjaan * 60));
            $sisaDetik = $waktuPengerjaan * 60;
        } else {
            $sisaDetik = session()->get('ujian_deadline') - time();
            if ($sisaDetik < 0) {
                $sisaDetik = 0;
            }
        }

        $jawabanTersimpan = session()->get('ujian_jawaban');
        if (!is_array($jawabanTersimpan)) {
            $jawabanTersimpan = [];
        }

        $salahAwal = 0;
        foreach ($jawabanTersimpan as $jawaban) {
            if (empty($jawaban['benar'])) {
                $salahAwal++;
            }
        }

        $mulaiDari = count($soal) - 1;
        foreach ($soal as $i => $s) {
            if (!array_key_exists($s['id'], $jawabanTersimpan)) {
                $mulaiDari = $i;
                break;
            }
        }

        $data = [
            'sesi'              => $sesiAktif,
            'soal'              => $soal,
            'durasi'            => $waktuPengerjaan,
            'sisa_detik'        => $sisaDetik,
            'percobaan'         => $percobaanKe,
            'jawaban_tersimpan' => $jawabanTersimpan,
            'salah_awal'        => $salahAwal,
            'mulai_dari'        => $mulaiDari
        ];

        return view('pretest/lembar_ujian', $data);
    }

    // Menyimpan nilai dan mengupdate status percobaan.
    public function submit()
    {
        $nilaiModel = new NilaiModel();
        $sesiModel = new SesiModel();
        $userModel = new UserModel();
        $db = \Config\Database::connect();

        $userId = session()->get('id');
        $user = $userModel->find($userId);
        if (!$user || empty($user['mata_kuliah'])) {
            return redirect()->to('/dashboard');
        }
        $matkulUser = $user['mata_kuliah'];

        $sesiAktif = $sesiModel->where('is_active', 1)
                               ->where('mata_kuliah', $matkulUser)
                               ->orderBy('id', 'ASC')
                               ->first();
        if (!$sesiAktif) return redirect()->to('/dashboard');

        $angkaMateri = $sesiAktif['pertemuan_ke'];
        $masterData = $db->table('master_pertemuan')
                         ->where('nama_pertemuan', "Pertemuan $angkaMateri")
                         ->orderBy('id', 'ASC')
                         ->get()->getRowArray();
        $idPertemuanFix = $masterData ? $masterData['id'] : $angkaMateri;

        // Tolak submit tanpa ujian berjalan. Submit kedua (klik ganda,
        // refresh, tombol back) tidak lagi menimpa nilai dengan 0.
        if (session()->get('ujian_pertemuan') != $idPertemuanFix
            || !is_array(session()->get('ujian_jawaban'))) {
            return redirect()->to('/pretest');
        }

        $jawaban = session()->get('ujian_jawaban');
        $jumlahBenar = 0;
        foreach ($jawaban as $j) {
            if (!empty($j['benar'])) {
                $jumlahBenar++;
            }
        }

        $dataLama = $nilaiModel->where('user_id', $userId)
                               ->where('pertemuan_ke', $idPertemuanFix)
                               ->first();

        // Percobaan ditentukan dari data tersimpan: baris yang sudah ada
        // waktu_submit-nya berarti percobaan 1 sudah dikerjakan, jadi
        // submit ini adalah remedial. Baris tanpa waktu_submit (dari
        // input aslab) tidak dihitung.
        $pernahSubmit = $dataLama
            && !empty($dataLama['waktu_submit'])
            && (int)($dataLama['percobaan'] ?? 0) >= 1;

        if ($pernahSubmit) {
            $gagalPercobaan1 = (int)$dataLama['percobaan'] == 1
                && $dataLama['nilai_pretest'] < 60;
            if (!$gagalPercobaan1) {
                $this->hapusStateUjian();
                return redirect()->to('/pretest');
            }
            $percobaanKe = 2;
        } else {
            $percobaanKe = 1;
        }

        $nilaiMurni = ($jumlahBenar / 10) * 100;

        if ($percobaanKe == 1) {
            $nilaiAkhir = $nilaiMurni;
        } else {
            // Protokol lab: remedial >= 60 lulus dengan nilai 50,
            // remedial < 60 gagal dengan nilai 0.
            $nilaiAkhir = ($nilaiMurni >= 60) ? 50 : 0;
        }

        $dataSimpan = [
            'user_id'       => $userId,
            'pertemuan_ke'  => $idPertemuanFix,
            'nilai_pretest' => $nilaiAkhir,
            'percobaan'     => $percobaanKe,
            'hadir'         => 1,
            'waktu_submit'  => date('Y-m-d H:i:s')
        ];

        if ($dataLama) {
            $dataSimpan['id'] = $dataLama['id'];
        }

        $nilaiModel->save($dataSimpan);
        $this->hapusStateUjian();

        if ($percobaanKe == 1 && $nilaiAkhir < 60) {
            session()->setFlashdata('baru_selesai_ujian', true);
        }

        if ($percobaanKe == 2 && $nilaiAkhir == 0) {
            $msgType = 'error'; $msgText = 'Remedial Gagal. Nilai 0. Tidak boleh praktek.';
        } elseif ($percobaanKe == 2 && $nilaiAkhir == 50) {
            $msgType = 'sukses'; $msgText = 'Remedial Lulus. Nilai 50. Boleh praktek.';
        } else {
            $msgType = ($nilaiAkhir >= 60) ? 'sukses' : 'warning';
            $msgText = ($nilaiAkhir >= 60) ? 'Pretest Lulus.' : 'Pretest Gagal. Silakan Remedial.';
        }

        $settingModel = new \App\Models\PengaturanModel();
        if ($settingModel->getVal('rfid_activation') == '1') {
            return redirect()->to('/verifikasi-rfid');
        }

        return redirect()->to('/pretest')->with($msgType, $msgText);
    }

    private function hapusStateUjian()
    {
        session()->remove([
            'jumlah_benar', 'jumlah_salah', 'percobaan_saat_ini',
            'ujian_matkul', 'ujian_pertemuan', 'ujian_soal_ids',
            'ujian_jawaban', 'ujian_deadline'
        ]);
    }

    private function tampilanSudahMengerjakan($sesi, $dataNilai, $status)
    {
        $bolehPraktek = false;
        $tombolRemedial = false;
        $pesan = '';

        if ($status == 'LULUS_MURNI') {
            $pesan = "Selamat! Anda Lulus Pretest (Percobaan 1).";
            $bolehPraktek = true;
        }

        if ($status == 'LULUS_REMEDIAL') {
            $pesan = "Lulus Remedial (Nilai diset 50).";
            $bolehPraktek = true;
        }

        if ($status == 'GAGAL_REMEDIAL') {
            $pesan = "Mohon maaf, Anda Gagal Remedial (Nilai 0). Tidak boleh praktikum.";
            $bolehPraktek = false;
        }

        if ($status == 'GAGAL_PERCOBAAN_1') {
            $pesan = "Anda belum lulus Percobaan 1. Silakan lanjut Remedial.";
            $bolehPraktek = false;
            $tombolRemedial = true;
        }

        return view('pretest/sudah_mengerjakan', [
            'sesi' => $sesi,
            'nilai' => $dataNilai['nilai_pretest'],
            'status_teks' => $pesan,
            'boleh_praktek' => $bolehPraktek,
            'tombol_remedial' => $tombolRemedial
        ]);
    }

    public function ajax_check_jawaban()
    {
        if (!$this->request->isAJAX()) return $this->response->setStatusCode(404);
        $idSoal = (string)$this->request->getPost('id_soal');
        $jawabanUser = $this->request->getPost('jawaban');
        $bankSoalModel = new BankSoalModel();
        $soal = $bankSoalModel->find($idSoal);

        // Jawaban dicatat per soal. Soal yang sama dijawab ulang tidak
        // dihitung dua kali: hasil pertama yang dipakai.
        $jawaban = session()->get('ujian_jawaban');
        if (!is_array($jawaban)) {
            $jawaban = [];
        }

        if ($soal && !array_key_exists($idSoal, $jawaban)) {
            $benar = strtoupper((string)$jawabanUser) == strtoupper($soal['kunci_jawaban']);
            $jawaban[$idSoal] = ['jawaban' => $jawabanUser, 'benar' => $benar ? 1 : 0];
            session()->set('ujian_jawaban', $jawaban);
        }

        $isCorrect = isset($jawaban[$idSoal]) ? (bool)$jawaban[$idSoal]['benar'] : false;

        $jumlahBenar = 0;
        $jumlahSalah = 0;
        foreach ($jawaban as $j) {
            if (!empty($j['benar'])) {
                $jumlahBenar++;
            } else {
                $jumlahSalah++;
            }
        }
        session()->set('jumlah_benar', $jumlahBenar);
        session()->set('jumlah_salah', $jumlahSalah);

        return $this->response->setJSON([
            'status' => 'success', 'is_correct' => $isCorrect,
            'total_salah' => $jumlahSalah, 'token' => csrf_hash()
        ]);
    }
}
