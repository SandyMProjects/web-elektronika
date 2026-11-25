<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Data Mahasiswa</h6>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('mahasiswa/update/' . $m['id']) ?>" method="post">
                
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" value="<?= esc($m['nim']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="<?= esc($m['nama_lengkap']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= esc($m['email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="mata_kuliah" class="form-select" required>
                        <option value="Elektronika 1" <?= ($m['mata_kuliah'] == 'Elektronika 1') ? 'selected' : '' ?>>Elektronika 1</option>
                        <option value="Elektronika 2" <?= ($m['mata_kuliah'] == 'Elektronika 2') ? 'selected' : '' ?>>Elektronika 2</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kelompok Praktikum</label>
                    <select name="kelompok_id" class="form-select" required>
                        <option value="">-- Pilih Kelompok --</option>
                        <?php foreach($list_kelompok as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= ($m['kelompok_id'] == $k['id']) ? 'selected' : '' ?>>
                                <?= $k['nama_kelompok'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Reset Password (Opsional)</label>
                    <input type="password" name="password" class="form-control" placeholder="Isi hanya jika ingin mengganti password user">
                </div>

                <a href="<?= base_url('validasi-mahasiswa') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>