<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<div class="container">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Input Nilai UTS & UAS</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('input-nilai/form-ujian') ?>" method="get">
                <div class="mb-3">
                    <label>Pilih Mata Kuliah</label>
                    <select name="mata_kuliah" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach($list_matkul as $mk): ?>
                            <option value="<?= $mk['mata_kuliah'] ?>"><?= $mk['mata_kuliah'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success w-100 mb-3">Tampilkan Mahasiswa</button>
                <a href="<?= base_url('input-nilai') ?>" class="btn btn-secondary w-100">Kembali</a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>