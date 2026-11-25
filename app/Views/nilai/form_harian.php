<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Input: <?= $detail_pertemuan['nama_pertemuan'] ?></h3>
        
        <div>
            <a href="<?= base_url('input-nilai/harian') ?>" class="btn btn-secondary btn-sm me-1"><i class="bi bi-arrow-left"></i> Pilih Sesi</a>
            <a href="<?= base_url('input-nilai') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-grid-fill"></i> Menu Utama</a>
        </div>
    </div>

    <?php if(session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <form action="<?= base_url('input-nilai/simpan-harian') ?>" method="post">
                <input type="hidden" name="pertemuan" value="<?= $pertemuan_id ?>">
                <input type="hidden" name="kelompok_id" value="<?= $kelompok_id ?>">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>NIM</th>
                                <th class="text-start">Nama Mahasiswa</th>
                                
                                <?php if($detail_pertemuan['is_graded'] == 1): ?>
                                    <th width="10%">Pretest</th>
                                    <th width="15%">Lap. Pendahuluan</th>
                                <?php endif; ?>

                                <th width="10%">Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $no=1; foreach($mahasiswa as $m): ?>
                            <?php 
                                $dataMhs = isset($nilai_tersimpan[$m['id']]) ? $nilai_tersimpan[$m['id']] : null;
                                $valPendahuluan = $dataMhs ? $dataMhs['pendahuluan'] : 0;
                                $valPretest     = ($dataMhs && !empty($dataMhs['waktu_submit'])) ? $dataMhs['pretest'] : ''; // kosong kalau belum pretest
                                $statusHadir    = $dataMhs ? $dataMhs['hadir'] : 0;
                            ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center"><?= $m['nim'] ?></td>
                                <td><?= $m['nama_lengkap'] ?></td>
                                
                                <?php if($detail_pertemuan['is_graded'] == 1): ?>
                                    <td>
                                        <input type="number" name="nilai_pretest[<?= $m['id'] ?>]" class="form-control text-center" value="<?= $valPretest ?>" min="0" max="100">
                                    </td>
                                    <td>
                                        <input type="number" name="nilai_pendahuluan[<?= $m['id'] ?>]" class="form-control text-center" value="<?= $valPendahuluan ?>" min="0" max="100">
                                    </td>
                                <?php else: ?>
                                    <input type="hidden" name="nilai_pretest[<?= $m['id'] ?>]" value="">
                                    <input type="hidden" name="nilai_pendahuluan[<?= $m['id'] ?>]" value="0">
                                <?php endif; ?>

                                <td class="text-center">
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="hidden" name="hadir[<?= $m['id'] ?>]" value="0">
                                        <input type="checkbox" name="hadir[<?= $m['id'] ?>]" value="1" class="form-check-input" style="transform: scale(1.3);" <?= ($statusHadir == 1) ? 'checked' : '' ?>>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    </div> <div class="d-flex justify-content-end mt-4 mb-3">
                        <button type="submit" class="btn btn-success shadow-sm px-4 fw-bold">
                            <i class="bi bi-check-circle me-1"></i> Simpan Semua Nilai
                        </button>
                    </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>