<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<div class="container">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Pilih Kelompok & Pertemuan</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('input-nilai/form-harian') ?>" method="get">
                <div class="mb-3">
                    <label>Kelompok Praktikum</label>
                    <select name="kelompok" class="form-select" required>
                        <option value="">-- Pilih Kelompok --</option>
                        <?php foreach($kelompok as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= $k['nama_kelompok'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Pilih Pertemuan</label>
                    <select name="pertemuan" class="form-select" required>
                        <option value="">-- Pilih Pertemuan --</option>
                        <?php foreach($list_pertemuan as $p): ?>
                            <option value="<?= $p['id'] ?>">
                                <?= $p['nama_pertemuan'] ?> 
                                <?= ($p['is_graded'] == 0) ? '(Absen Only)' : '' ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100 mb-3">Lanjut Input Nilai</button>
                <a href="<?= base_url('input-nilai') ?>" class="btn btn-secondary w-100">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>