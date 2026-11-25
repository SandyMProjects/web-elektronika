<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Manajemen Admin & Asisten</h1>

    <?php if (session()->getFlashdata('sukses')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('sukses'); ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error'); ?></div>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pengguna (Admin/Asisten)</h6>
            
            <!-- Tombol Tambah Baru HANYA muncul untuk Admin -->
            <?php if (session()->get('role') == 'admin') : ?>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Baru
            </button>
            <?php endif; ?>
            
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <!-- Kolom Aksi HANYA muncul untuk Admin -->
                            <?php if (session()->get('role') == 'admin') : ?>
                                <th class="text-center">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($admins as $u) : ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= esc($u['nama_lengkap']); ?></td>
                                <td><?= esc($u['email']); ?></td>
                                <td>
                                    <?php if($u['role'] == 'admin'): ?>
                                        <span class="badge bg-primary">Admin</span>
                                    <?php else: ?>
                                        <span class="badge bg-info">Asisten</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?= $u['status_akun']; ?></span>
                                </td>
                                
                                <!-- Isi Kolom Aksi HANYA muncul untuk Admin -->
                                <?php if (session()->get('role') == 'admin') : ?>
                                <td class="text-center">
                                    <?php if($u['id'] != session()->get('id')): ?>
                                        
                                        <button type="button" class="btn btn-warning btn-sm btn-edit"
                                                data-bs-toggle="modal" data-bs-target="#modalEditAdmin"
                                                data-id="<?= $u['id'] ?>"
                                                data-nama="<?= esc($u['nama_lengkap']) ?>"
                                                data-email="<?= esc($u['email']) ?>"
                                                data-role="<?= $u['role'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <a href="<?= base_url('manajemen-admin/hapus/' . $u['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus akun ini?');">
                                            <i class="bi bi-trash"></i>
                                        </a>

                                    <?php else: ?>
                                        <small class="text-muted">Akun Saya</small>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                                
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Semua Kode Modal dan JS di bawah ini diblokir (disembunyikan) dari Asisten -->
<?php if (session()->get('role') == 'admin') : ?>

<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Admin / Asisten Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('manajemen-admin/store') ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Login</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select">
                            <option value="admin">Admin</option>
                            <option value="asisten">Asisten</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditAdmin" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold">Edit Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="post" id="formEditUser">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="editNama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="editEmail" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="editRole" class="form-select" required>
                            <option value="admin">Admin</option>
                            <option value="asisten">Asisten</option>
                        </select>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <label class="form-label text-danger small fw-bold">Ganti Password (Opsional)</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ubah password">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editButtons = document.querySelectorAll('.btn-edit');
        
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                // Isi input modal (Username sudah dihapus)
                document.getElementById('editNama').value = this.getAttribute('data-nama');
                document.getElementById('editEmail').value = this.getAttribute('data-email');
                document.getElementById('editRole').value = this.getAttribute('data-role');

                // Update Action Form
                document.getElementById('formEditUser').action = '<?= base_url('manajemen-admin/update/') ?>' + id;
            });
        });
    });
</script>

<?php endif; ?>

<?= $this->endSection(); ?>