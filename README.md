# Sistem Manajemen & Pretest CBT Laboratorium Elektronika

Aplikasi web berbasis **CodeIgniter 4** untuk mengelola operasional praktikum harian, pelaksanaan ujian *pretest* berbasis komputer (CBT), absensi, serta rekapitulasi nilai mahasiswa di Laboratorium Elektronika.

## Fitur Utama

- **Manajemen Multi-Role (`Admin`, `Asisten`, `Mahasiswa`)**: Pembagian hak akses terpisah antara koordinator/super admin, asisten praktikum, dan peserta praktikum.
- **Sistem Ujian Pretest (CBT)**:
  - Aktivasi sesi ujian secara *real-time* berdasarkan mata kuliah (*Elektronika 1* / *Elektronika 2*) dan modul pertemuan.
  - Penghitung waktu mundur (*timer*), pengecekan jawaban berbasis AJAX, dan pencatatan riwayat percobaan ujian.
- **Bank Soal Multimedia**: Pengelolaan CRUD soal pilihan ganda yang mendukung unggah gambar baik pada pertanyaan maupun pada masing-masing opsi jawaban (`A`–`D`).
- **Manajemen Praktikan & Kelompok**: Pendaftaran mandiri mahasiswa, validasi akun oleh asisten, pembagian jadwal kelompok/sesi, serta pemindahan atau penghapusan data mahasiswa secara massal (*bulk action*).
- **Kontrol Absensi RFID**: Sakelar aktivasi status absensi RFID langsung dari dasbor admin.
- **Penilaian & Rekapitulasi Excel**: Input nilai tugas pendahuluan/laporan, nilai *pretest* otomatis, absensi mingguan, serta nilai UTS & UAS dengan fitur ekspor rekap nilai ke format Excel.
- **Audit Trail (`Activity Logs`)**: Pencatatan otomatis setiap aktivitas penting (login, perubahan jadwal ujian, perubahan bank soal, hingga input nilai).

## Teknologi yang Digunakan

- **Backend**: PHP 8.1+, CodeIgniter 4 Framework
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (AJAX)

## Instalasi Lokal (XAMPP / Laragon)

1. **Clone repositori** ke dalam direktori web server dengan nama folder `web-elektronika` (sesuai konfigurasi *auto-detect* pada `app/Config/App.php`):
   ```bash
   cd C:\xampp\htdocs
   git clone https://github.com/SandyMProjects/web-elektronika.git
   ```

2. **Install dependensi Composer**:
   ```bash
   cd web-elektronika
   composer install
   ```

3. **Konfigurasi Environment**:
   Salin file `.env.example` menjadi `.env` dan sesuaikan konfigurasi database jika diperlukan:
   ```bash
   copy .env.example .env
   ```

4. **Import Database**:
   - Buat database baru bernama `db_elektronika_lab` di phpMyAdmin.
   - Import file `database/db_elektronika_lab.sql`.

5. **Jalankan Aplikasi**:
   Akses melalui browser di alamat:
   ```text
   http://localhost/web-elektronika/public/
   ```

## Akun Demo Default

| Role | Username / Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` / `admin@example.com` | `password` |
| **Asisten** | `asisten` / `asisten@example.com` | `password` |
| **Mahasiswa** | Login menggunakan NIM `10225001` | *(Tanpa password / sesuai alur login mahasiswa)* |