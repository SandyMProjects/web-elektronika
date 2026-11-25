<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\SesiModel;
use App\Models\PengaturanModel;
use App\Models\BankSoalModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (session()->get('role') == 'mahasiswa') {
            $db = \Config\Database::connect();
            $sesiModel = new SesiModel();
            $userModel = new UserModel();
            $userId = session()->get('id');
            $userData = $userModel->find($userId);

            $sesiAktif = $sesiModel->where('is_active', 1)
                                   ->where('mata_kuliah', $userData['mata_kuliah'] ?? '')
                                   ->orderBy('id', 'ASC')
                                   ->first();
            $statusUjian = 'TIDAK_ADA';
            $dataNilaiSaatIni = null;
            $nilaiUts = $userData['nilai_uts'] ?? 0;
            $nilaiUas = $userData['nilai_uas'] ?? 0;

            if ($sesiAktif) {
                $angkaMateri = $sesiAktif['pertemuan_ke'];
                $masterData = $db->table('master_pertemuan')
                                 ->where('nama_pertemuan', "Pertemuan $angkaMateri")
                                 ->orderBy('id', 'ASC')
                                 ->get()->getRowArray();
                $idPertemuanFix = $masterData ? $masterData['id'] : $angkaMateri;
                $dataNilaiSaatIni = $db->table('nilai_mingguan')->where([
                    'user_id' => $userId, 'pertemuan_ke' => $idPertemuanFix
                ])->get()->getRowArray();

                if (!$dataNilaiSaatIni) {
                    $statusUjian = 'BELUM_MULAI';
                } else {
                    // Baris tanpa waktu_submit = belum pernah pretest,
                    // walau nilai_pretest-nya 0.
                    $sudahMengerjakan = !empty($dataNilaiSaatIni['waktu_submit'])
                        && (int)($dataNilaiSaatIni['percobaan'] ?? 0) >= 1;
                    if (!$sudahMengerjakan) {
                        $statusUjian = 'BELUM_MULAI';
                    } elseif ($dataNilaiSaatIni['percobaan'] == 1 && $dataNilaiSaatIni['nilai_pretest'] < 60) {
                        $statusUjian = 'REMEDIAL';
                    } else {
                        $statusUjian = 'SELESAI';
                    }
                }
            }

            $builder = $db->table('nilai_mingguan');
            $builder->select('nilai_mingguan.*, master_pertemuan.nama_pertemuan');
            $builder->join('master_pertemuan', 'master_pertemuan.id = nilai_mingguan.pertemuan_ke');
            $builder->where('nilai_mingguan.user_id', $userId);
            $builder->orderBy('master_pertemuan.id', 'ASC');
            $riwayat = $builder->get()->getResultArray();

            $data = [
                'title'         => 'Dashboard Mahasiswa',
                'sesi_aktif'    => $sesiAktif,
                'status_ujian'  => $statusUjian,
                'nilai_pretest' => $dataNilaiSaatIni,
                'riwayat'       => $riwayat,
                'nilai_uts'     => $nilaiUts,
                'nilai_uas'     => $nilaiUas
            ];
            return view('dashboard/index', $data);
        }

        $db = \Config\Database::connect();
        $pengaturanModel = new PengaturanModel();
        $userModel = new UserModel();
        $sesiModel = new SesiModel();
        $bankSoalModel = new BankSoalModel();

        $totalAktif   = $userModel->where('role', 'mahasiswa')->where('status_akun', 'aktif')->countAllResults();
        $totalPending = $userModel->where('role', 'mahasiswa')->where('status_akun', 'pending')->countAllResults();

        $sesiAktif = $sesiModel->where('is_active', 1)->first();
        $namaSesi = "Tidak Ada";
        $jumlahSoal = 0;

        if ($sesiAktif) {
            $namaSesi = "Pertemuan " . $sesiAktif['pertemuan_ke'];
            $jumlahSoal = $bankSoalModel->where('bab_pertemuan', $sesiAktif['pertemuan_ke'])->countAllResults();
        }

        $logs = $db->table('activity_logs')
                   ->select('activity_logs.*, users.nama_lengkap')
                   ->join('users', 'users.id = activity_logs.user_id', 'left')
                   ->orderBy('activity_logs.created_at', 'DESC')
                   ->limit(5)
                   ->get()->getResultArray();

        $rfidStatus = $pengaturanModel->getVal('rfid_activation');

        $data = [
            'title'         => 'Dashboard Admin',
            'total_aktif'   => $totalAktif,
            'total_pending' => $totalPending,
            'sesi_nama'     => $namaSesi,
            'jumlah_soal'   => $jumlahSoal,
            'logs'          => $logs,
            'rfid_status'   => $rfidStatus
        ];

        return view('dashboard/index', $data);
    }

    public function toggleRfid()
    {
        if (session()->get('role') != 'admin') {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'msg' => 'Akses ditolak']);
        }

        if (!$this->request->isAJAX()) {
             return $this->response->setStatusCode(404);
        }

        $status = $this->request->getPost('status');

        $pengaturanModel = new \App\Models\PengaturanModel();

        $simpan = $pengaturanModel->updateVal('rfid_activation', $status);

        if ($simpan) {
            $textStatus = ($status == 1) ? 'AKTIF' : 'NON-AKTIF';
            if (function_exists('catat_log')) {
                catat_log('RFID_UPDATE', "Mengubah status Absensi RFID menjadi: $textStatus");
            }

            return $this->response->setJSON(['success' => true]);
        } else {
            return $this->response->setJSON(['success' => false, 'msg' => 'Gagal update DB']);
        }
    }
}
