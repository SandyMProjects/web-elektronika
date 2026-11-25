<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Bank Soal</h3>
        <a href="<?= base_url('bank-soal/tambah') ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Soal Baru
        </a>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body py-3">
            <form action="" method="get">
                <input type="hidden" name="bab" value="<?= $bab_aktif ?>">
                
                <div class="row align-items-center">
                    <label for="matkul" class="col-auto col-form-label fw-bold">Pilih Mata Kuliah:</label>
                    <div class="col-md-4">
                        <select name="matkul" id="matkul" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Pilih Mata Kuliah --</option>
                            <option value="Elektronika 1" <?= (isset($matkul_aktif) && $matkul_aktif == 'Elektronika 1') ? 'selected' : '' ?>>Elektronika 1</option>
                            <option value="Elektronika 2" <?= (isset($matkul_aktif) && $matkul_aktif == 'Elektronika 2') ? 'selected' : '' ?>>Elektronika 2</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="<?= base_url('bank-soal?bab='.$bab_aktif) ?>" class="btn btn-secondary" title="Hapus Filter Mata Kuliah">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <small class="text-muted fw-bold text-uppercase">Navigasi Pertemuan</small>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <?php for($i=1; $i<=8; $i++): ?>
                    <a href="<?= base_url('bank-soal?bab='.$i . '&matkul=' . ($matkul_aktif ?? '')) ?>" 
                       class="btn <?= ($bab_aktif == $i) ? 'btn-primary' : 'btn-outline-secondary' ?> px-4">
                       Pertemuan <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            
            <?php if(session()->getFlashdata('sukses')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="45%">Pertanyaan & Opsi</th>
                            <th width="5%" class="text-center">Kunci</th>
                            <th width="15%" class="text-center">Gambar Soal</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($list_soal)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="bi bi-clipboard-x display-4 d-block mb-3"></i>
                                    <h5>Data Kosong</h5>
                                    <p>Belum ada soal untuk kriteria ini.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($list_soal as $index => $soal): ?>
                            <tr>
                                <td class="text-center fw-bold"><?= $index + 1 ?></td>
                                
                                <td>
                                    <div class="mb-2">
                                        <span class="badge bg-primary text-white">
                                            <i class="bi bi-bookmarks"></i> <?= $soal['mata_kuliah'] ?>
                                        </span>

                                        <span class="badge bg-secondary text-white">
                                            <i class="bi bi-calendar-event"></i> Pertemuan <?= $soal['bab_pertemuan'] ?>
                                        </span>
                                    </div>
                                    <?php if(!empty($soal['pertanyaan'])): ?>
                                        <div class="fw-bold mb-2 fs-6"><?= esc($soal['pertanyaan']) ?></div>
                                    <?php else: ?>
                                        <div class="text-muted fst-italic mb-2">(Soal berupa gambar, lihat kolom samping)</div>
                                    <?php endif; ?>
                                    
                                    <hr class="my-1 border-light">
                                    
                                    <div class="small text-muted ps-2 border-start border-3">
                                        <?php 
                                            $opsiArr = ['a', 'b', 'c', 'd'];
                                            foreach($opsiArr as $k): 
                                                $label = strtoupper($k);
                                                $teks = $soal['opsi_'.$k];
                                                $img  = $soal['gambar_'.$k];
                                        ?>
                                            <div class="mb-1 d-flex align-items-center">
                                                <span class="fw-bold me-2 text-dark"><?= $label ?>.</span>
                                                
                                                <?php if($teks): ?>
                                                    <span class="me-2"><?= esc($teks) ?></span>
                                                <?php endif; ?>

                                                <?php if($img): ?>
                                                    <img src="<?= base_url('uploads/soal/'.$img) ?>" height="40" class="border rounded ms-1">
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </td>

                                <td class="text-center fw-bold fs-4 text-success bg-light">
                                    <?= $soal['kunci_jawaban'] ?>
                                </td>

                                <td class="text-center">
                                    <?php if($soal['gambar']): ?>
                                        <a href="<?= base_url('uploads/soal/'.$soal['gambar']) ?>" target="_blank">
                                            <img src="<?= base_url('uploads/soal/'.$soal['gambar']) ?>" class="img-thumbnail shadow-sm" style="max-height: 100px;">
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <div class="d-grid gap-2">
                                        <a href="<?= base_url('bank-soal/edit/'.$soal['id']) ?>" 
                                           class="btn btn-warning btn-sm text-white">
                                           <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <a href="<?= base_url('bank-soal/hapus/'.$soal['id']) ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin hapus soal ini?')">
                                           <i class="bi bi-trash"></i> Hapus
                                        </a>
                                    </div>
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