<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <h3>Data Mahasiswa</h3>

    <?php if(session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-body py-3">
            <form action="" method="get">
                <div class="row align-items-center">
                    <div class="col-md-auto">
                        <span class="fw-bold text-primary"><i class="bi bi-funnel-fill"></i> Filter Data:</span>
                    </div>
                    
                    <div class="col-md-3">
                        <select name="kelompok" class="form-select form-select-sm">
                            <option value="">-- Semua Kelompok --</option>
                            <?php foreach($kelompok as $k): ?>
                                <option value="<?= $k['id'] ?>" <?= ($sel_kelompok == $k['id']) ? 'selected' : '' ?>>
                                    <?= $k['nama_kelompok'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="matkul" class="form-select form-select-sm">
                            <option value="">-- Semua Mata Kuliah --</option>
                            <?php foreach($list_matkul as $lm): ?>
                                <option value="<?= $lm['mata_kuliah'] ?>" <?= ($sel_matkul == $lm['mata_kuliah']) ? 'selected' : '' ?>>
                                    <?= $lm['mata_kuliah'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary btn-sm shadow-sm">
                            Terapkan
                        </button>
                        <?php if(!empty($sel_kelompok) || !empty($sel_matkul)): ?>
                            <a href="<?= base_url('validasi-mahasiswa') ?>" class="btn btn-secondary btn-sm shadow-sm ms-1">
                                Reset
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col text-end">
                         <button type="button" class="btn btn-danger btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalWipeGroup">
                            <i class="bi bi-trash-fill"></i> Hapus 1 Kelompok
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <form action="<?= base_url('mahasiswa/bulk-action') ?>" method="post" id="formBulk">
        
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Daftar Praktikan</h5>
                        <?php if(!empty($sel_kelompok) || !empty($sel_matkul)): ?>
                            <small class="text-info fst-italic">
                                (Menampilkan <?= count($mahasiswa) ?> data hasil filter)
                            </small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-6 text-end">
                        <div class="input-group justify-content-end">
                            <select name="target_kelompok" class="form-select form-select-sm" style="max-width: 200px;">
                                <option value="">- Pindah ke Kelompok -</option>
                                <?php foreach($kelompok as $k): ?>
                                    <option value="<?= $k['id'] ?>"><?= $k['nama_kelompok'] ?></option>
                                <?php endforeach; ?>
                            </select>
                            
                            <button type="submit" name="action" value="pindah" class="btn btn-primary btn-sm" onclick="return confirm('Pindahkan mahasiswa yang dipilih?')">
                                Pindah
                            </button>
                            
                            <button type="submit" name="action" value="delete" class="btn btn-outline-danger btn-sm ms-2" onclick="return confirm('Yakin hapus mahasiswa yang dipilih secara permanen?')">
                                Hapus Terpilih
                            </button>
                        </div>
                        <small class="text-muted d-block mt-1">*Centang data di bawah untuk melakukan aksi massal</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%" class="text-center"><input type="checkbox" id="checkAll"></th>
                                <th>Status</th>
                                <th>NIM & Nama</th> 
                                <th>Info Kontak</th> 
                                <th>Kelompok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($mahasiswa)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-search fs-1 d-block mb-2"></i>
                                        Data mahasiswa tidak ditemukan dengan filter tersebut.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($mahasiswa as $m): ?>
                                <tr>
                                    <td class="text-center align-middle">
                                        <input type="checkbox" name="ids[]" value="<?= $m['id'] ?>" class="checkItem form-check-input">
                                    </td>

                                    <td class="text-center align-middle">
                                        <?php if($m['status_akun'] == 'pending'): ?>
                                            <span class="badge bg-warning text-dark">Menunggu<br>Validasi</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="align-middle">
                                        <div class="fw-bold text-dark"><?= esc($m['nim']) ?></div>
                                        <div><?= esc($m['nama_lengkap']) ?></div>
                                    </td>

                                    <td class="align-middle">
                                        <div class="badge bg-light text-dark border mb-1"><?= esc($m['mata_kuliah']) ?></div>
                                        <div class="small text-muted">
                                            <i class="bi bi-envelope-at"></i> <?= esc($m['email']) ?>
                                        </div>
                                    </td>

                                    <td class="align-middle"><?= esc($m['nama_kelompok'] ?? '-') ?></td>

                                    <td class="align-middle text-center">
                                        <?php if($m['status_akun'] == 'pending'): ?>
                                            <a href="<?= base_url('mahasiswa/terima/'.$m['id']) ?>" 
                                            class="btn btn-success btn-sm mb-1" 
                                            title="Terima / Aktifkan Akun">
                                                <i class="bi bi-check-lg"></i>
                                            </a>
                                        <?php endif; ?>

                                        <a href="<?= base_url('mahasiswa/edit/'.$m['id']) ?>" 
                                        class="btn btn-info btn-sm text-white mb-1" 
                                        title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <a href="<?= base_url('mahasiswa/hapus/'.$m['id']) ?>" 
                                        class="btn btn-danger btn-sm mb-1"
                                        title="Hapus Permanen"
                                        onclick="return confirm('Yakin hapus mahasiswa ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
</div>

<div class="modal fade" id="modalWipeGroup" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('mahasiswa/hapus-per-kelompok') ?>" method="post">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Hapus Data Per Kelompok</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i> 
                        PERINGATAN: Aksi ini akan menghapus <b>SEMUA</b> mahasiswa yang ada di kelompok yang dipilih. Data tidak bisa dikembalikan.
                    </div>
                    <label class="form-label">Pilih Kelompok yang akan dikosongkan:</label>
                    <select name="kelompok_id" class="form-select" required>
                        <option value="">-- Pilih Kelompok --</option>
                        <?php foreach($kelompok as $k): ?>
                            <option value="<?= $k['id'] ?>"><?= $k['nama_kelompok'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus Semua Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('checkAll').addEventListener('click', function() {
        let checkboxes = document.querySelectorAll('.checkItem');
        for (let checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
    });
</script>

<?= $this->endSection(); ?>