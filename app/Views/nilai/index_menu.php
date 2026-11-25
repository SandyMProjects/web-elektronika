<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<div class="container-fluid">
    <h3 class="mb-4">Input Nilai</h3>
    <div class="row">
        
        <div class="col-md-6 mb-4">
            <div class="card shadow border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Mingguan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Nilai Praktikum Harian</div>
                            <p class="text-muted mt-2 small">Input nilai Pretest (Otomatis), Laporan Pendahuluan, dan Kehadiran per Kelompok.</p>
                            <a href="<?= base_url('input-nilai/harian') ?>" class="btn btn-primary mt-2">Pilih Kelompok <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-calendar-check display-4 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Akhir Semester</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Nilai UTS & UAS</div>
                            <p class="text-muted mt-2 small">Input nilai Ujian Tengah Semester dan Akhir Semester berdasarkan Mata Kuliah.</p>
                            <a href="<?= base_url('input-nilai/ujian') ?>" class="btn btn-success mt-2">Pilih Mata Kuliah <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-award display-4 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mb-4"> <div class="card shadow border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Rekapitulasi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Export Nilai Akhir (Excel)</div>
                            <p class="text-muted mt-2 small">Download rekap nilai lengkap (Pretest, Laporan, UTS, UAS, Nilai Akhir) format .xls berdasarkan Mata Kuliah.</p>
                            <a href="<?= base_url('input-nilai/export') ?>" class="btn btn-warning text-dark mt-2">
                                <i class="bi bi-file-earmark-spreadsheet"></i> Download Rekap Nilai
                            </a>
                        </div>
                        <div class="col-auto">
                            <i class="bi bi-file-earmark-excel display-4 text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection(); ?>