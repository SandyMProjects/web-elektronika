<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// --- Auth Routes ---
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('auth/process_login', 'Auth::process_login');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/process_register', 'Auth::process_register');
$routes->get('logout', 'Auth::logout');
// Routes tujuan setelah login
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']); // Untuk Admin
$routes->get('mahasiswa', 'Mahasiswa::index', ['filter' => 'auth']); // Untuk Mahasiswa
// Route untuk Bank Soal
$routes->get('/bank-soal', 'BankSoal::index');
$routes->get('/bank-soal/tambah', 'BankSoal::tambah');
$routes->post('/bank-soal/simpan', 'BankSoal::simpan');
$routes->get('/bank-soal/hapus/(:num)', 'BankSoal::hapus/$1');
$routes->get('bank-soal/edit/(:num)', 'BankSoal::edit/$1');
$routes->post('bank-soal/update/(:num)', 'BankSoal::update/$1');
$routes->get('bank-soal/hapus-gambar/(:num)/(:segment)', 'BankSoal::hapusGambar/$1/$2');
// Route Jadwal
$routes->get('/atur-jadwal', 'Jadwal::index');
$routes->get('/atur-jadwal/stop', 'Jadwal::nonaktifkan');
$routes->post('atur-jadwal/aktifkan', 'Jadwal::aktifkan');
$routes->post('atur-jadwal/update', 'Jadwal::update');
// Route Daftar Mahasiswa
$routes->get('/daftar', 'Auth::daftar');
$routes->post('/daftar/proses', 'Auth::prosesDaftar');
// Route Validasi Mahasiswa
$routes->get('/validasi-mahasiswa', 'Mahasiswa::index');
$routes->get('/mahasiswa/terima/(:num)', 'Mahasiswa::terima/$1');
$routes->get('/mahasiswa/hapus/(:num)', 'Mahasiswa::hapus/$1');
$routes->get('mahasiswa/edit/(:num)', 'Mahasiswa::edit/$1');
$routes->post('mahasiswa/update/(:num)', 'Mahasiswa::update/$1');
$routes->post('mahasiswa/bulk-action', 'Mahasiswa::bulkAction');
$routes->post('mahasiswa/hapus-per-kelompok', 'Mahasiswa::hapusPerKelompok');
// Route Ujian
$routes->get('/pretest', 'Pretest::index');
$routes->post('/pretest/submit', 'Pretest::submit');
$routes->post('pretest/gagal_pretest', 'Pretest::gagal_pretest');
$routes->post('pretest/ajax_check_jawaban', 'Pretest::ajax_check_jawaban');
// Route Riwayat
$routes->get('/riwayat-nilai', 'Riwayat::index');
// Route Harian
$routes->get('/input-nilai', 'InputNilai::index');
$routes->get('/input-nilai/harian', 'InputNilai::harian');
$routes->get('/input-nilai/form-harian', 'InputNilai::formHarian');
$routes->post('/input-nilai/simpan-harian', 'InputNilai::simpanHarian');
// Route Input UTS UAS
$routes->get('/input-nilai/ujian', 'InputNilai::ujian');
$routes->get('/input-nilai/form-ujian', 'InputNilai::formUjian');
$routes->post('/input-nilai/simpan-ujian', 'InputNilai::simpanUjian');
// Route Export Excel
$routes->get('input-nilai/export', 'InputNilai::export');
$routes->post('input-nilai/download-excel', 'InputNilai::downloadExcel');
// Manajemen Kelompok (Master Data)
$routes->get('kelompok', 'Kelompok::index');
$routes->post('kelompok/simpan', 'Kelompok::simpan');
$routes->post('kelompok/update/(:num)', 'Kelompok::update/$1');
$routes->get('kelompok/hapus/(:num)', 'Kelompok::hapus/$1');
// Master Pertemuan
$routes->get('pertemuan', 'Pertemuan::index');
$routes->post('pertemuan/simpan', 'Pertemuan::simpan');
$routes->post('pertemuan/update/(:num)', 'Pertemuan::update/$1');
$routes->get('pertemuan/hapus/(:num)', 'Pertemuan::hapus/$1');
// Route untuk Toggle RFID
$routes->post('dashboard/toggle-rfid', 'Dashboard::toggleRfid');
// Route Admin
$routes->get('/manajemen-admin', 'ManajemenAdmin::index');
$routes->post('/manajemen-admin/store', 'ManajemenAdmin::store');
$routes->get('/manajemen-admin/hapus/(:num)', 'ManajemenAdmin::delete/$1');
$routes->get('/log-aktivitas', 'LogAktivitas::index');
$routes->get('/log-aktivitas/bersihkan', 'LogAktivitas::bersihkan');
$routes->post('manajemen-admin/update/(:num)', 'ManajemenAdmin::update/$1');