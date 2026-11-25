<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<?php
    // [LOGIKA UTAMA]
    // Ambil data user langsung dari Database untuk memastikan mata_kuliah tidak kosong
    $db = \Config\Database::connect();
    $userId = session()->get('id');
    
    // Ambil data user terbaru
    $userQuery = $db->table('users')->where('id', $userId)->get()->getRowArray();
    $userMatkul = $userQuery['mata_kuliah'] ?? ''; // Ambil mata kuliah dari DB

    // Ambil data mata kuliah dari Sesi Aktif (jika ada)
    $sesiMatkul = isset($sesi_aktif['mata_kuliah']) ? $sesi_aktif['mata_kuliah'] : null;

    // Cek Kecocokan
    $isMatkulSama = ($userMatkul === $sesiMatkul);
?>

<div class="container-fluid">

    <?php if(in_array(session()->get('role'), ['admin', 'asisten'])): ?>
    
    <div class="alert alert-info shadow-sm mb-4">
        <h4 class="alert-heading">Selamat Datang, <?= session()->get('nama_lengkap') ?>!</h4>
        <p class="mb-0">Anda telah login sebagai <strong><?= strtoupper(session()->get('role')) ?></strong>.</p>
    </div>

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Laboratorium</h1>
        <span class="badge bg-secondary"><?= date('d M Y') ?></span>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Mahasiswa Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_aktif ?> Orang</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-people-fill fs-2 text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Validasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pending ?> Orang</div>
                        </div>
                        <div class="col-auto"><i class="bi bi-person-exclamation fs-2 text-gray-300"></i></div>
                    </div>
                    <?php if($total_pending > 0): ?>
                        <a href="<?= base_url('validasi-mahasiswa') ?>" class="stretched-link text-decoration-none text-xs text-warning ps-3">
                            Lihat Data <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Sesi Berlangsung</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $sesi_nama ?></div>
                        </div>
                        <div class="col-auto"><i class="bi bi-calendar-check fs-2 text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= ($jumlah_soal == 0 && $sesi_nama != 'Tidak Ada') ? 'danger' : 'primary' ?> shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Bank Soal (Sesi Ini)
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jumlah_soal ?> Soal</div>
                            
                            <?php if($jumlah_soal == 0 && $sesi_nama != 'Tidak Ada'): ?>
                                <div class="text-xs text-danger font-weight-bold mt-1">
                                    <i class="bi bi-exclamation-circle"></i> Soal Kosong!
                                </div>
                            <?php elseif($sesi_nama == 'Tidak Ada'): ?>
                                <div class="text-xs text-muted mt-1">-</div>
                            <?php else: ?>
                                <div class="text-xs text-success mt-1">Siap Ujian</div>
                            <?php endif; ?>
                        </div>
                        <div class="col-auto"><i class="bi bi-hdd-stack fs-2 text-gray-300"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Kontrol Absensi RFID</h6>
                </div>
                <div class="card-body text-center">
                    <i class="bi bi-broadcast fs-1 mb-3 d-block text-gray-400"></i>
                    <h5 class="font-weight-bold" id="statusText">
                        <?= (isset($rfid_status) && $rfid_status == '1') ? 'AKTIF' : 'NON-AKTIF' ?>
                    </h5>
                    <p class="mb-4">Status alat perekam kehadiran mahasiswa.</p>
                    
                    <div class="form-check form-switch d-flex justify-content-center">
                        <input class="form-check-input" type="checkbox" id="rfidSwitch" 
                               style="transform: scale(1.8);" 
                               <?= (isset($rfid_status) && $rfid_status == '1') ? 'checked' : '' ?>>
                    </div>
                    <small class="text-muted mt-2 d-block">Klik tombol untuk mengubah</small>
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
                    <a href="<?= base_url('log-aktivitas') ?>" class="btn btn-sm btn-primary shadow-sm">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-borderless">
                            <thead>
                                <tr class="border-bottom">
                                    <th>Waktu</th>
                                    <th>Pelaku</th>
                                    <th>Aksi</th>
                                    <th>Ket</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($logs)): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-3">Belum ada aktivitas.</td></tr>
                                <?php else: ?>
                                    <?php foreach($logs as $log): ?>
                                    <tr>
                                        <td width="20%" class="small text-muted">
                                            <?= date('d/m H:i', strtotime($log['created_at'])) ?>
                                        </td>
                                        <td width="25%" class="fw-bold small">
                                            <?= esc($log['nama_lengkap'] ?? 'System') ?>
                                        </td>
                                        <td width="20%">
                                            <?php 
                                                $bg = 'secondary';
                                                if($log['action'] == 'LOGIN') $bg = 'success';
                                                if($log['action'] == 'LOGOUT') $bg = 'warning';
                                                if($log['action'] == 'RFID_UPDATE') $bg = 'info';
                                                if($log['action'] == 'HAPUS') $bg = 'danger';
                                            ?>
                                            <span class="badge bg-<?= $bg ?> small"><?= $log['action'] ?></span>
                                        </td>
                                        <td class="small text-truncate" style="max-width: 150px;">
                                            <?= esc($log['description']) ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        const switchEl = document.getElementById('rfidSwitch');
        if(switchEl) {
            switchEl.addEventListener('change', function() {
                let isChecked = this.checked ? 1 : 0;
                let statusText = document.getElementById('statusText');
                let originalText = statusText.innerText;
                
                statusText.innerText = 'Menyimpan...';
                statusText.classList.remove('text-primary');
                statusText.classList.add('text-muted');

                let formData = new FormData();
                formData.append('status', isChecked);
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                fetch('<?= base_url('dashboard/toggle-rfid') ?>', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) { throw new Error(response.statusText); }
                    return response.json();
                })
                .then(data => {
                    if(data.success) {
                        statusText.classList.remove('text-muted');
                        statusText.classList.add('text-primary');
                        statusText.innerText = (isChecked == 1) ? 'AKTIF' : 'NON-AKTIF';
                    } else { throw new Error('Gagal'); }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal update');
                    this.checked = !this.checked;
                    statusText.innerText = originalText;
                });
            });
        }
    </script>

    <?php elseif(session()->get('role') == 'mahasiswa'): ?>
    
    <div class="d-flex align-items-center justify-content-between mb-4 mt-2">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Dashboard Laboratorium</h1>
            <div class="text-muted mt-1">
                Selamat Datang, <strong><?= session()->get('nama_lengkap') ?></strong>
                <span class="mx-2">|</span>
                Kelas: <span class="badge bg-info text-white"><?= esc($userMatkul) ?></span>
            </div>
        </div>
        <a href="<?= base_url('logout') ?>" class="btn btn-danger shadow-sm">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            
            <?php if ($status_ujian == 'TIDAK_ADA'): ?>
                <div class="card border-left-secondary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Status Laboratorium</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Tidak ada jadwal praktikum aktif saat ini.</div>
                            </div>
                            <div class="col-auto"><i class="bi bi-calendar-x fs-1 text-gray-300"></i></div>
                        </div>
                    </div>
                </div>

            <?php elseif ($status_ujian == 'BELUM_MULAI'): ?>
                
                <?php if($isMatkulSama): ?>
                    <div class="card border-left-primary shadow h-100 py-2 bg-gray-100">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Jadwal Aktif: Pertemuan <?= $sesi_aktif['pertemuan_ke'] ?>
                                    </div>
                                    <div class="h4 mb-2 font-weight-bold text-gray-800">
                                        Pretest <?= $sesiMatkul ?> Tersedia
                                    </div>
                                    <p class="mb-3">Silakan kerjakan pretest sebelum waktu habis.</p>
                                    <a href="<?= base_url('pretest') ?>" class="btn btn-primary btn-lg shadow-sm">
                                        <i class="bi bi-pencil-square me-2"></i> Mulai Pretest
                                    </a>
                                </div>
                                <div class="col-auto"><i class="bi bi-laptop fs-1 text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="card border-left-secondary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Status Laboratorium</div>
                                    <div class="h5 mb-2 font-weight-bold text-gray-800">
                                        Sesi Aktif: Pretest <?= $sesiMatkul ?>
                                    </div>
                                    <div class="alert alert-warning py-2 small mb-0 d-inline-block">
                                        <i class="bi bi-lock-fill"></i>
                                        Anda terdaftar di kelas <strong><?= $userMatkul ?></strong>.
                                        Jadwal ini khusus untuk kelas <strong><?= $sesiMatkul ?></strong>.
                                    </div>
                                </div>
                                <div class="col-auto"><i class="bi bi-lock fs-1 text-gray-300"></i></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

            <?php elseif ($status_ujian == 'REMEDIAL'): ?>
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Remedial Diperlukan</div>
                                <div class="h5 mb-2 font-weight-bold text-gray-800">Nilai Anda: <?= $nilai_pretest['nilai_pretest'] ?></div>
                                <p class="mb-3 text-danger">Nilai dibawah 60. Anda memiliki 1x kesempatan remedial.</p>
                                <a href="<?= base_url('pretest') ?>" class="btn btn-warning btn-icon-split text-white">
                                    <span class="icon text-white-50"><i class="bi bi-exclamation-triangle"></i></span>
                                    <span class="text ms-2">Kerjakan Remedial</span>
                                </a>
                            </div>
                            <div class="col-auto"><i class="bi bi-arrow-repeat fs-1 text-gray-300"></i></div>
                        </div>
                    </div>
                </div>

            <?php elseif ($status_ujian == 'SELESAI'): ?>
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pretest Selesai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">Nilai Akhir: <?= $nilai_pretest['nilai_pretest'] ?></div>
                                <small class="text-muted">Pertemuan <?= $sesi_aktif['pertemuan_ke'] ?> - <?= $userMatkul ?></small>
                            </div>
                            <div class="col-auto"><i class="bi bi-check-circle fs-1 text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6 mb-2">
            <div class="card shadow h-100 border-bottom-info">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Nilai UTS</div>
                            <div class="h2 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($nilai_uts, 0) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-file-earmark-bar-graph fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-2">
            <div class="card shadow h-100 border-bottom-warning">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Nilai UAS</div>
                            <div class="h2 mb-0 font-weight-bold text-gray-800">
                                <?= number_format($nilai_uas, 0) ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-award fs-1 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Riwayat Nilai Praktikum</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Pertemuan</th>
                            <th>Nilai Pretest</th>
                            <th>Nilai Laporan</th>
                            <th class="text-center">Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($riwayat)): ?>
                            <tr><td colspan="4" class="text-center">Belum ada data nilai.</td></tr>
                        <?php else: ?>
                            <?php foreach ($riwayat as $r): ?>
                                <tr>
                                    <td class="font-weight-bold"><?= esc($r['nama_pertemuan']) ?></td>
                                    <td><?= $r['nilai_pretest'] ?></td>
                                    <td><?= $r['nilai_pendahuluan'] ?></td> 
                                    <td class="text-center">
                                        <?php if ($r['hadir'] == 1): ?>
                                            <span class="badge bg-success"><i class="bi bi-check"></i> Hadir</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><i class="bi bi-x"></i> Absen</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Jadwal Praktikum</h6>
        </div>
        <div class="card-body text-center">
            
            <?php 
                // Tentukan gambar berdasarkan string mata kuliah di database
                $gambarJadwal = '';
                $altText = '';
                
                // Menggunakan stripos agar tidak case-sensitive (huruf besar/kecil tidak masalah)
                if (stripos($userMatkul, 'Elektronika 1') !== false) {
                    $gambarJadwal = 'Jadwal1.png';
                    $altText = 'Jadwal Elektronika 1';
                } elseif (stripos($userMatkul, 'Elektronika 2') !== false) {
                    $gambarJadwal = 'Jadwal2.png';
                    $altText = 'Jadwal Elektronika 2';
                }
            ?>

            <?php if (!empty($gambarJadwal)): ?>
                <div class="alert alert-info py-2 small mb-3">
                    <i class="bi bi-info-circle me-1"></i> 
                    Menampilkan Jadwal untuk mata kuliah: <strong><?= esc($userMatkul) ?></strong>
                </div>
                <img src="<?= base_url($gambarJadwal) ?>" alt="<?= $altText ?>" class="img-fluid rounded shadow-sm border" style="max-height: 900px;">
            <?php else: ?>
                <div class="alert alert-secondary">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Maaf, jadwal spesifik untuk mata kuliah <strong><?= esc($userMatkul) ?></strong> belum tersedia.
                    <br>Silakan hubungi Asisten Laboratorium.
                </div>
            <?php endif; ?>

        </div>
    </div>
    <?php endif; ?>

</div>
<?= $this->endSection(); ?>