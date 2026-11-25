<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa - Lab Elektronika UNIKOM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            /* ===== GANTI BACKGROUND DISINI =====
               Saya telah mengganti URL-nya dengan yang baru.
               Jika suatu saat gambar ini hilang lagi, saya sangat menyarankan untuk mendownload gambarnya
               dan menyimpannya di folder project Anda (misal: public/assets/img/bg-register.jpg)
               lalu ubah url('...') menjadi url('/assets/img/bg-register.jpg').
            */
            background: linear-gradient(rgba(20, 30, 48, 0.85), rgba(36, 59, 85, 0.9)),
                        url('https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            padding: 30px 15px;
        }

        .card-register {
            width: 100%;
            max-width: 550px;
            border: none;
            border-radius: 15px;
            /* Membuat kartu sedikit transparan dan putih bersih */
            background-color: rgba(255, 255, 255, 0.97);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        .card-title {
            font-weight: 700;
            color: #1e293b;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control, .form-select, .input-group-text {
            border-radius: 8px;
            padding: 10px 15px;
            border-color: #ced4da;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
        }

        .btn-outline-secondary {
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
        }
        
        .form-text {
            font-size: 0.85rem;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="card card-register shadow">
        <div class="card-body p-4 p-md-5">
            <p class="text-center text-muted mb-1 fw-medium small text-uppercase ls-1">Lab Elektronika UNIKOM</p>
            <h3 class="text-center mb-4 card-title">Pendaftaran Praktikum</h3>

            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger rounded-3 shadow-sm">
                    <ul class="mb-0 ps-3">
                        <?php foreach(session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger rounded-3 shadow-sm"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('auth/process_register') ?>" method="post" class="mt-4">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="number" class="form-control" name="nim" value="<?= old('nim') ?>" placeholder="Contoh: 10120001" required>
                    <div class="form-text">Gunakan 8-12 digit angka.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama_lengkap" value="<?= old('nama_lengkap') ?>" placeholder="Nama sesuai KTM" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Email UNIKOM</label>
                    <div class="input-group">
                        <input type="text" class="form-control" name="email_depan" value="<?= old('email_depan') ?>" placeholder="nama.nim" required>
                        <span class="input-group-text bg-light text-secondary">@mahasiswa.unikom.ac.id</span>
                    </div>
                    <div class="form-text text-danger"><i class="small">Wajib format: nama.nim (NIM harus sama dengan di atas)</i></div>
                </div>

                <div class="mb-5">
                    <label class="form-label">Mata Kuliah</label>
                    <select class="form-select" name="mata_kuliah" required>
                        <option value="" selected disabled>-- Pilih Mata Kuliah --</option>
                        <option value="Elektronika 1" <?= old('mata_kuliah') == 'Elektronika 1' ? 'selected' : '' ?>>Elektronika 1</option>
                        <option value="Elektronika 2" <?= old('mata_kuliah') == 'Elektronika 2' ? 'selected' : '' ?>>Elektronika 2</option>
                    </select>
                </div>

                <div class="d-grid gap-3">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">Daftar Sekarang</button>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-secondary">Kembali ke Login</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>