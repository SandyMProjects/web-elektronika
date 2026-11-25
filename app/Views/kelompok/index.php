<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Kelompok</h3>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle"></i> Tambah Kelompok
        </button>
    </div>

    <?php if(session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th>Nama Kelompok</th>
                            <th width="20%" class="text-center">Jumlah Mahasiswa</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach($kelompok as $k): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="fw-bold"><?= $k['nama_kelompok'] ?></td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark"><?= $k['jumlah_mhs'] ?> Orang</span>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm text-white" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEdit<?= $k['id'] ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <a href="<?= base_url('kelompok/hapus/'.$k['id']) ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus kelompok ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit<?= $k['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?= base_url('kelompok/update/'.$k['id']) ?>" method="post">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kelompok</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label>Nama Kelompok</label>
                                            <input type="text" name="nama_kelompok" class="form-control" value="<?= $k['nama_kelompok'] ?>" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('kelompok/simpan') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kelompok Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label>Nama Kelompok</label>
                    <input type="text" name="nama_kelompok" class="form-control" placeholder="Contoh: Senin Sesi 1" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>