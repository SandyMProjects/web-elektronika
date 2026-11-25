<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lab Elektronika UNIKOM</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            /* PENTING: Ganti URL di bawah ini dengan path gambar Anda sendiri jika sudah ada.
               Contoh: url('/assets/img/bg-lab.jpg');
               Saya menggunakan gambar stok dari Unsplash sebagai contoh.
            */
            background: linear-gradient(rgba(10, 25, 47, 0.8), rgba(10, 25, 47, 0.85)),
                        url('https://images.unsplash.com/photo-1603732551681-2e91159b9dc2?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-container {
            /* Membungkus judul dan kartu agar rapi */
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .welcome-text {
            color: white;
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
        }

        .card-login {
            /* Membuat kartu sedikit transparan dan lebih modern */
            background-color: rgba(255, 255, 255, 0.96);
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-primary {
            /* Menyesuaikan warna tombol agar serasi dengan background biru tua */
            background-color: #0d6efd;
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
        }
        
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

    <div class="login-container">
        <h2 class="welcome-text">
            Selamat Datang<br>di Lab Elektronika<br>UNIKOM
        </h2>

        <div class="card card-login shadow">
            <div class="card-body p-4 p-md-5">
                <h4 class="text-center mb-4 fw-bold text-dark">Login Lab</h4>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
                <?php endif; ?>
                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>

                <form action="<?= base_url('auth/process_login') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="identity" class="form-label fw-semibold">Identitas NIM</label>
                        <input type="text" class="form-control" id="identity" name="identity" placeholder="Masukkan NIM" required autofocus>
                    </div>

                    <div class="mb-4" id="password-group" style="display: none;">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password Admin">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">Masuk</button>
                </form>

                <div class="text-center">
                    <small class="text-muted">Belum punya akun? <a href="<?= base_url('auth/register') ?>" class="text-decoration-none fw-semibold">Daftar Mahasiswa</a></small>
                </div>
            </div>
        </div>
    </div>

    <script>
        const identityInput = document.getElementById('identity');
        const passwordGroup = document.getElementById('password-group');
        const passwordInput = document.getElementById('password');

        identityInput.addEventListener('input', function() {
            // Logika Baru: Hanya muncul jika ada karakter '@'
            if (this.value.includes('@')) {
                passwordGroup.style.display = 'block';
                passwordInput.setAttribute('required', 'required');
                // Opsional: Tambahkan animasi halus saat muncul
                passwordGroup.style.animation = "fadeIn 0.5s";
            } else {
                passwordGroup.style.display = 'none';
                passwordInput.removeAttribute('required');
                passwordInput.value = '';
            }
        });
    </script>

    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>