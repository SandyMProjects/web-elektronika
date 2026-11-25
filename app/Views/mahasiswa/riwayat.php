<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Riwayat Hasil Praktikum</h1>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Nilai UTS</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $nilai_uts ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Nilai UAS</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                <?= $nilai_uas ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Detail Nilai Per Pertemuan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Pertemuan</th>
                            <th>Nilai Pretest</th>
                            <th>Nilai Laporan</th>
                            <th>Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($riwayat)): ?>
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data nilai.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($riwayat as $r): ?>
                            <tr>
                                <td class="font-weight-bold">
                                    <?= esc($r['nama_pertemuan']) ?>
                                </td> 
                                
                                <td><?= $r['nilai_pretest'] ?></td>
                                <td><?= $r['nilai_pendahuluan'] ?></td>
                                
                                <td class="text-center">
                                    <?php 
                                        // Debugging: Uncomment baris bawah ini jika ingin melihat angka aslinya (0/1/Null)
                                        //echo $r['hadir']; 

                                        $status = $r['hadir'];
                                    ?>
                                    
                                    <?php if($status == 1 || $status == '1'): ?>
                                        <span class="badge badge-success px-3 py-2" style="background-color: #1cc88a !important; color: #000000 !important;">
                                            <i class="fas fa-check-circle"></i> Hadir
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-danger px-3 py-2" style="background-color: #e74a3b !important; color: #ffffff !important;">
                                            <i class="fas fa-times-circle"></i> Absen / Belum
                                        </span>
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

</div>
<?= $this->endSection(); ?>