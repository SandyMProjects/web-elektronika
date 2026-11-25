<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Elektronika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        .wrapper { display: flex; flex: 1; }
        
        /* Sidebar Styles */
        .sidebar { min-width: 250px; max-width: 250px; background: #212529; color: white; min-height: 100vh; }
        .sidebar a { 
            color: #adb5bd; 
            text-decoration: none; 
            padding: 10px 20px; 
            display: block; 
            transition: all 0.3s ease; /* Tambahkan transisi agar halus */
        }

        /* 1. Warna saat menu AKTIF (Tetap Biru) */
        .sidebar a.active { 
            background: #0d6efd; 
            color: white; 
        }

        /* 2. Warna saat menu DI-HOVER (Beda warna, misal abu-abu transparan) */
        /* :not(.active) artinya style ini tidak berlaku jika menu itu sedang aktif */
        .sidebar a:hover:not(.active) { 
            background: rgba(255, 255, 255, 0.1); /* Efek highlight halus */
            color: white; 
            padding-left: 25px; /* Efek geser sedikit saat di hover (opsional) */
        }
        
        .content { flex: 1; padding: 20px; background: #f8f9fa; }
    </style>
</head>
<body>

    <?php if(session()->get('role') != 'mahasiswa'): ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary d-md-none">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Lab Elektronika</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>
    <?php endif; ?>

    <div class="wrapper">
        
        <?php if(session()->get('role') != 'mahasiswa'): ?>
        <div class="sidebar collapse d-md-block" id="sidebarMenu">
            <div class="p-3 text-center border-bottom border-secondary">
                <h4 class="mb-0">Lab Elka</h4>
                <small><?= session()->get('nama_lengkap') ?></small><br>
                <span class="badge bg-success"><?= strtoupper(session()->get('role')) ?></span>
            </div>
            
            <nav class="mt-3">
                <a href="<?= base_url('dashboard') ?>" class="<?= uri_string() == 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>

                <div class="text-uppercase small text-secondary px-3 mt-3 mb-1">Menu Admin</div>

                <a href="<?= base_url('manajemen-admin') ?>" class="<?= strpos(uri_string(), 'manajemen-admin') === 0 ? 'active' : '' ?>">
                    <i class="bi bi-shield-lock me-2"></i> Manajemen Admin
                </a>

                <?php if(session()->get('role') == 'admin'): ?>
                    <a href="<?= base_url('log-aktivitas') ?>" class="<?= strpos(uri_string(), 'log-aktivitas') === 0 ? 'active' : '' ?>">
                        <i class="bi bi-activity me-2"></i> Log Aktivitas
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('bank-soal') ?>" class="<?= strpos(uri_string(), 'bank-soal') === 0 ? 'active' : '' ?>">
                    <i class="bi bi-hdd-stack me-2"></i> Bank Soal
                </a>

                <a href="<?= base_url('atur-jadwal') ?>" class="<?= strpos(uri_string(), 'atur-jadwal') === 0 ? 'active' : '' ?>">
                    <i class="bi bi-calendar-event me-2"></i> Atur Jadwal Pretest
                </a>

                <a href="<?= base_url('validasi-mahasiswa') ?>" class="<?= strpos(uri_string(), 'validasi-mahasiswa') === 0 ? 'active' : '' ?>">
                    <i class="bi bi-people me-2"></i> Data Mahasiswa
                </a>

                <a href="<?= base_url('pertemuan') ?>" class="<?= strpos(uri_string(), 'pertemuan') === 0 ? 'active' : '' ?>">
                    <i class="bi bi-calendar-check me-2"></i> Edit Pertemuan
                </a>

                <a href="<?= base_url('kelompok') ?>" class="<?= strpos(uri_string(), 'kelompok') === 0 ? 'active' : '' ?>">
                    <i class="bi bi-person-gear me-2"></i> Edit Kelompok
                </a>

                <a href="<?= base_url('input-nilai') ?>" class="<?= strpos(uri_string(), 'input-nilai') === 0 ? 'active' : '' ?>">
                    <i class="bi bi-pencil-square me-2"></i> Input Nilai
                </a>

                <div class="border-top border-secondary my-3"></div>
                <a href="<?= base_url('logout') ?>" class="text-danger">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </a>
            </nav>
        </div>
        <?php endif; ?>

        <div class="content">
            <?= $this->renderSection('content') ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>