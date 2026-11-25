<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Soal</h6>
        </div>
        <div class="card-body">

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('sukses')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('bank-soal/update/' . $soal['id']) ?>" method="post" enctype="multipart/form-data">
                
                <input type="hidden" name="gambar_lama" value="<?= $soal['gambar'] ?>">

                <div class="mb-3">
                    <label for="mata_kuliah" class="form-label fw-bold">Mata Kuliah</label>
                    <select name="mata_kuliah" id="mata_kuliah" class="form-select w-25" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <option value="Elektronika 1" <?= ($soal['mata_kuliah'] == 'Elektronika 1') ? 'selected' : '' ?>>Elektronika 1</option>
                        <option value="Elektronika 2" <?= ($soal['mata_kuliah'] == 'Elektronika 2') ? 'selected' : '' ?>>Elektronika 2</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Pertemuan Ke-</label>
                    <select name="bab" class="form-select w-25" required>
                        <?php for($i=1; $i<=8; $i++): ?>
                            <option value="<?= $i ?>" <?= ($soal['bab_pertemuan'] == $i) ? 'selected' : '' ?>>
                                Pertemuan <?= $i ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="mb-3 p-3 bg-light border rounded">
                    <label class="form-label fw-bold">Pertanyaan</label>
                    <textarea name="pertanyaan" class="form-control mb-2" rows="3"><?= esc($soal['pertanyaan']) ?></textarea>
                    
                    <?php if($soal['gambar']): ?>
                        <div class="mb-2 p-2 border bg-white rounded d-inline-block">
                            <img src="<?= base_url('uploads/soal/'.$soal['gambar']) ?>" style="max-height: 200px; width: auto; display: block;" class="mb-2">
                            
                            <a href="<?= base_url('bank-soal/hapus-gambar/'.$soal['id'].'/gambar') ?>" 
                               class="btn btn-danger btn-sm w-100" 
                               onclick="return confirm('Hapus gambar soal ini?')">
                                <i class="bi bi-trash"></i> Hapus Gambar
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-2">
                        <label class="small text-muted">Ganti Gambar (Opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="row">
                    <?php 
                        $opsi = ['a' => 'A', 'b' => 'B', 'c' => 'C', 'd' => 'D']; 
                        foreach($opsi as $key => $label): 
                    ?>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-header py-1 fw-bold bg-secondary text-white d-flex justify-content-between">
                                <span>Opsi <?= $label ?></span>
                            </div>
                            <div class="card-body p-2">
                                <input type="text" name="opsi_<?= $key ?>" class="form-control mb-2" value="<?= esc($soal['opsi_'.$key]) ?>">
                                
                                <?php if($soal['gambar_'.$key]): ?>
                                    <div class="mb-2 p-1 border bg-white rounded d-flex align-items-center justify-content-between">
                                        <img src="<?= base_url('uploads/soal/'.$soal['gambar_'.$key]) ?>" style="max-height: 80px; width: auto;">
                                        
                                        <a href="<?= base_url('bank-soal/hapus-gambar/'.$soal['id'].'/gambar_'.$key) ?>" 
                                           class="btn btn-outline-danger btn-sm" 
                                           title="Hapus gambar"
                                           onclick="return confirm('Hapus gambar opsi <?= $label ?>?')">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <input type="file" name="gambar_<?= $key ?>" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mb-4 mt-3">
                    <label class="form-label fw-bold">Kunci Jawaban</label>
                    <select name="kunci" class="form-select w-25" required>
                        <?php foreach(['A','B','C','D'] as $k): ?>
                            <option value="<?= $k ?>" <?= ($soal['kunci_jawaban'] == $k) ? 'selected' : '' ?>>
                                <?= $k ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <a href="<?= base_url('bank-soal?bab='.$soal['bab_pertemuan']) ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>