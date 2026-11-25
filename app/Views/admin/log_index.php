<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Log Aktivitas Sistem</h1>
        <a href="<?= base_url('log-aktivitas/bersihkan') ?>" class="btn btn-sm btn-warning shadow-sm" onclick="return confirm('Hapus log yang lebih lama dari 30 hari?')">
            <i class="bi bi-trash"></i> Bersihkan Log Lama
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">500 Aktivitas Terakhir</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-sm" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 150px;">Waktu</th>
                            <th>Pelaku</th>
                            <th>Role</th>
                            <th>Aksi</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log) : ?>
                            <tr>
                                <td><?= $log['created_at'] ?></td>
                                <td class="font-weight-bold">
                                    <?= $log['nama_lengkap'] ?? '<span class="text-muted">User Terhapus</span>' ?>
                                </td>
                                <td>
                                    <?php if(isset($log['role'])): ?>
                                        <span class="badge bg-secondary"><?= strtoupper($log['role']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                        $warna = 'secondary';
                                        if($log['action'] == 'LOGIN') $warna = 'success';
                                        if($log['action'] == 'LOGOUT') $warna = 'warning';
                                        if($log['action'] == 'HAPUS') $warna = 'danger';
                                        if($log['action'] == 'INPUT_NILAI') $warna = 'primary';
                                        if($log['action'] == 'RFID_UPDATE') $warna = 'info';
                                    ?>
                                    <span class="badge bg-<?= $warna ?>"><?= $log['action'] ?></span>
                                </td>
                                <td><?= $log['description'] ?></td>
                                <td class="small font-monospace"><?= $log['ip_address'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection(); ?>