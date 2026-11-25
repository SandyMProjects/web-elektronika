<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid">
    <h3>Atur Jadwal Pretest</h3>
    <div class="alert alert-warning">
        <i class="bi bi-info-circle"></i> <strong>Catatan:</strong> Hanya satu pertemuan yang boleh aktif. Mengaktifkan satu pertemuan akan otomatis mematikan pertemuan lainnya.
    </div>

    <?php if(session()->getFlashdata('sukses')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
        
    <div class="card shadow">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Sesi Pretest</h5>
            <a href="<?= base_url('atur-jadwal/stop') ?>" class="btn btn-danger btn-sm">
                <i class="bi bi-stop-circle"></i> Matikan Semua Pretest
            </a>
        </div>
        <div class="card-body">
           
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Pertemuan</th>
                        <th>Durasi (Menit)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($list_sesi as $s): ?>
                    <tr class="<?= $s['is_active'] ? 'table-success' : '' ?>">
                        <td class="fw-bold">Pertemuan Ke-<?= $s['pertemuan_ke'] ?></td>
                        
                        <td>
                            <form action="<?= base_url('atur-jadwal/update') ?>" method="post" class="d-flex gap-2">
                                <?= csrf_field(); ?>
                                <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                <input type="number" name="waktu" class="form-control form-control-sm" style="width: 80px" value="<?= $s['waktu_pengerjaan'] ?>">
                                <button type="submit" class="btn btn-sm btn-light border" title="Simpan Durasi">💾</button>
                            </form>
                        </td>

                        <td>
                            <?php if($s['is_active']): ?>
                                <span class="badge bg-success">SEDANG AKTIF</span>
                                <div class="mt-1">
                                    <span class="badge bg-primary text-white">
                                        <i class="bi bi-book"></i> <?= $s['mata_kuliah'] ?>
                                    </span>
                                </div>
                                <div class="small text-muted mt-1">Mulai: <?= $s['tanggal_mulai'] ?></div>
                            <?php else: ?>
                                <span class="badge bg-secondary">Nonaktif</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if(!$s['is_active']): ?>
                                <button type="button" 
                                        class="btn btn-primary btn-sm btn-aktifkan"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalAktifkan"
                                        data-id="<?= $s['id'] ?>"
                                        data-pertemuan="<?= $s['pertemuan_ke'] ?>">
                                    Aktifkan
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>Sedang Jalan</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="modalAktifkan" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="<?= base_url('atur-jadwal/aktifkan'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Aktifkan Sesi Pretest</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            Anda akan mengaktifkan <b id="label_pertemuan">Pertemuan X</b>.
                        </div>

                        <p class="mb-2">Silakan pilih kelas yang diizinkan masuk:</p>
                        
                        <input type="hidden" name="id_sesi" id="input_id_sesi">
                        
                        <div class="mb-3">
                            <label for="mata_kuliah" class="form-label fw-bold">Mata Kuliah</label>
                            <select name="mata_kuliah" id="mata_kuliah" class="form-select" required>
                                <option value="">-- Pilih Mata Kuliah --</option>
                                <option value="Elektronika 1">Elektronika 1</option>
                                <option value="Elektronika 2">Elektronika 2</option>
                            </select>
                        </div>
                        
                        <small class="text-danger fst-italic">
                            *Mengaktifkan sesi ini akan otomatis menonaktifkan sesi lain pada mata kuliah yang sama.
                        </small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Mulai Ujian</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Pastikan DOM sudah siap
    document.addEventListener("DOMContentLoaded", function(){
        
        // Ambil semua tombol dengan class 'btn-aktifkan'
        var tombolAktifkan = document.querySelectorAll('.btn-aktifkan');
        
        tombolAktifkan.forEach(function(tombol) {
            tombol.addEventListener('click', function() {
                // Ambil data dari atribut tombol
                var id = this.getAttribute('data-id');
                var pert = this.getAttribute('data-pertemuan');

                // Masukkan data ke dalam Modal
                document.getElementById('input_id_sesi').value = id;
                document.getElementById('label_pertemuan').textContent = 'Pertemuan Ke-' + pert;
            });
        });
    });
</script>

<?= $this->endSection(); ?>