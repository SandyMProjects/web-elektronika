<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Pertemuan</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle"></i> Tambah Pertemuan
        </button>
    </div>

    <?php if(session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%" class="text-center">Urutan</th>
                        <th>Nama Pertemuan</th>
                        <th width="15%" class="text-center">Tipe</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($pertemuan as $p): ?>
                    <tr>
                        <td class="text-center"><?= $p['urutan'] ?></td>
                        <td><?= $p['nama_pertemuan'] ?></td>
                        <td class="text-center">
                            <?php if($p['is_graded'] == 1): ?>
                                <span class="badge bg-success">Ada Nilai</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Hanya Absen</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-warning btn-sm text-white" 
                                    data-bs-toggle="modal" data-bs-target="#modalEdit<?= $p['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <a href="<?= base_url('pertemuan/hapus/'.$p['id']) ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus pertemuan ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?= $p['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="<?= base_url('pertemuan/update/'.$p['id']) ?>" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Pertemuan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Nama Pertemuan</label>
                                            <input type="text" name="nama_pertemuan" class="form-control" value="<?= $p['nama_pertemuan'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Urutan Ke-</label>
                                            <input type="number" name="urutan" class="form-control" value="<?= $p['urutan'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label>Tipe Penilaian</label>
                                            <select name="is_graded" class="form-select">
                                                <option value="1" <?= ($p['is_graded'] == 1) ? 'selected' : '' ?>>Ada Nilai (Pretest/Laporan)</option>
                                                <option value="0" <?= ($p['is_graded'] == 0) ? 'selected' : '' ?>>Hanya Absen (Kehadiran)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('pertemuan/simpan') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pertemuan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Pertemuan</label>
                        <input type="text" name="nama_pertemuan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Urutan Ke-</label>
                        <input type="number" name="urutan" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Tipe Penilaian</label>
                        <select name="is_graded" class="form-select">
                            <option value="1">Ada Nilai (Pretest/Laporan)</option>
                            <option value="0">Hanya Absen (Kehadiran)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>