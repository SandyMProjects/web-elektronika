<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Export Nilai Akhir</h3>
        <a href="<?= base_url('input-nilai') ?>" class="btn btn-secondary btn-sm">
            <i class="bi bi-grid-fill"></i> Menu Utama
        </a>
    </div>

    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="bi bi-download"></i> Download Data Nilai</h5>
        </div>
        <div class="card-body">
            <form action="<?= base_url('input-nilai/download-excel') ?>" method="post">
                <div class="mb-3">
                    <label>Pilih Mata Kuliah</label>
                    <select name="mata_kuliah" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach($list_matkul as $mk): ?>
                            <option value="<?= $mk['mata_kuliah'] ?>"><?= $mk['mata_kuliah'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="alert alert-info small">
                    <i class="bi bi-info-circle"></i> File akan didownload dalam format Excel (.xls). Rumus Nilai Akhir: (Pretest 20%) + (Laporan 20%) + (UTS 30%) + (UAS 30%).
                </div>
                <button type="submit" class="btn btn-warning w-100 fw-bold">Download Excel</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>