<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php 
                $borderClass = 'border-bottom-danger';
                $iconClass   = 'fa-times-circle text-danger';
                $alertClass  = 'alert-danger';
                
                if ($boleh_praktek) {
                    $borderClass = 'border-bottom-success';
                    $iconClass   = 'fa-check-circle text-success';
                    $alertClass  = 'alert-success';
                } elseif (isset($tombol_remedial) && $tombol_remedial) {
                    // Status Kuning (Warning)
                    $borderClass = 'border-bottom-warning';
                    $iconClass   = 'fa-exclamation-circle text-warning';
                    $alertClass  = 'alert-warning';
                }
            ?>

            <div class="card shadow-sm text-center <?= $borderClass ?>">
                <div class="card-body p-5">
                    
                    <div class="mb-4">
                        <i class="fas <?= $iconClass ?>" style="font-size: 5rem;"></i>
                    </div>

                    <h2 class="h3 mb-3 text-gray-800">Status Pretest</h2>
                    
                    <p class="lead mb-2">
                        <?= $status_teks ?>
                    </p>

                    <div class="alert <?= $alertClass ?> d-inline-block px-5 my-3">
                        <span class="d-block text-uppercase small font-weight-bold">Nilai Akhir</span>
                        <span class="display-4 font-weight-bold"><?= $nilai ?></span>
                    </div>

                    <?php if($boleh_praktek): ?>
                        
                        <div class="alert alert-info">
                            <strong><i class="fas fa-flask"></i> IZIN PRAKTIKUM: DIBERIKAN</strong><br>
                            Selamat praktikum. Silakan tunjukkan layar ini kepada Asisten.
                        </div>

                    <?php elseif(isset($tombol_remedial) && $tombol_remedial): ?>

                        <div class="alert alert-warning border-warning text-left">
                            <strong><i class="fas fa-exclamation-triangle"></i> PERHATIAN</strong>
                            <ul class="mb-0 pl-3">
                                <li>Nilai Anda belum memenuhi syarat kelulusan (Min 60).</li>
                                <li>Anda memiliki <b>1 kali kesempatan Remedial</b>.</li>
                                <li>Silakan kembali ke <b>Dashboard</b> untuk memulai Remedial.</li>
                            </ul>
                        </div>
                        
                        <?php else: ?>

                        <div class="alert alert-danger">
                            <strong><i class="fas fa-ban"></i> IZIN PRAKTIKUM: DITOLAK</strong><br>
                            Mohon maaf, Anda tidak diperkenankan mengikuti praktikum modul ini.
                        </div>

                    <?php endif; ?>

                    <hr class="my-4">

                    <div class="d-flex justify-content-center mt-4">
                        <a href="<?= base_url('dashboard') ?>" class="btn btn-primary btn-lg shadow-sm px-5">
                            <i class="bi bi-speedometer2 me-2"></i> Kembali ke Dashboard
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>