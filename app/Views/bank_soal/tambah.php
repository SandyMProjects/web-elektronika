<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Tambah Soal Baru</h6>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('bank-soal/simpan') ?>" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label fw-bold">Mata Kuliah</label>
                    <select name="mata_kuliah" id="mata_kuliah" class="form-select w-25" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <option value="Elektronika 1" <?= (old('mata_kuliah') == 'Elektronika 1') ? 'selected' : '' ?>>Elektronika 1</option>
                        <option value="Elektronika 2" <?= (old('mata_kuliah') == 'Elektronika 2') ? 'selected' : '' ?>>Elektronika 2</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Pertemuan Ke-</label>
                    <select name="bab" class="form-select w-25" required>
                        <?php for($i=1; $i<=8; $i++): ?>
                            <option value="<?= $i ?>">Pertemuan <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="mb-3 p-3 bg-light border rounded">
                    <label class="form-label fw-bold">Pertanyaan (Soal)</label>
                    <p class="small text-muted mb-1">* Isi teks, upload gambar, atau keduanya. Minimal salah satu harus diisi.</p>
                    <textarea name="pertanyaan" class="form-control mb-2" rows="3" placeholder="Tulis pertanyaan di sini..."></textarea>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>

                <div class="row">
                    <?php 
                        $opsi = ['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D']; 
                        foreach($opsi as $key => $label): 
                    ?>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-header py-1 fw-bold bg-secondary text-white">
                                Opsi <?= $label ?>
                            </div>
                            <div class="card-body p-2">
                                <input type="text" name="opsi_<?= $key ?>" class="form-control mb-2" placeholder="Teks jawaban <?= $label ?>">
                                <input type="file" name="gambar_<?= $key ?>" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mb-4 mt-3">
                    <label class="form-label fw-bold">Kunci Jawaban Benar</label>
                    <select name="kunci" class="form-select w-25" required>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>

                <a href="<?= base_url('bank-soal') ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Soal</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>