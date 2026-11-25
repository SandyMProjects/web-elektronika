<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Input Nilai Ujian: <?= $matkul ?></h3>
        
        <div>
            <a href="<?= base_url('input-nilai/ujian') ?>" class="btn btn-secondary btn-sm me-1">
                <i class="bi bi-arrow-left"></i> Pilih Matkul
            </a>
            
            <a href="<?= base_url('input-nilai') ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-grid-fill"></i> Menu Utama
            </a>
        </div>
    </div>

    <?php if(session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <form action="<?= base_url('input-nilai/simpan-ujian') ?>" method="post">
                <input type="hidden" name="mata_kuliah" value="<?= $matkul ?>">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th>NIM</th>
                                <th class="text-start">Nama Mahasiswa</th>
                                <th width="20%">Nilai UTS</th>
                                <th width="20%">Nilai UAS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach($mahasiswa as $m): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td class="text-center"><?= $m['nim'] ?></td>
                                <td>
                                    <?= $m['nama_lengkap'] ?>
                                    <br><small class="text-muted">Kelompok ID: <?= $m['kelompok_id'] ?></small>
                                </td>
                                <td>
                                    <input type="number" name="nilai_uts[<?= $m['id'] ?>]" class="form-control text-center" value="<?= $m['nilai_uts'] ?>" min="0" max="100">
                                </td>
                                <td>
                                    <input type="number" name="nilai_uas[<?= $m['id'] ?>]" class="form-control text-center" value="<?= $m['nilai_uas'] ?>" min="0" max="100">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="bi bi-save"></i> Simpan Nilai Ujian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>