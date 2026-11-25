<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel; // Pastikan Anda sudah punya UserModel

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Jika sudah login, redirect sesuai role
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('role') == 'admin' ? '/dashboard' : '/mahasiswa');
        }
        return view('auth/login');
    }

    public function process_login()
    {
        $identity = $this->request->getPost('identity'); // Bisa NIM atau Email
        $password = $this->request->getPost('password');

        // 1. Cek apakah Input berupa NIM (Angka Saja)
        if (is_numeric($identity)) {
            // --- LOGIKA MAHASISWA (Login Tanpa Password) ---
            $user = $this->userModel->where('nim', $identity)->first();

            if ($user) {
                if ($user['role'] != 'mahasiswa') {
                    return redirect()->back()->with('error', 'NIM ini terdaftar sebagai Admin. Gunakan Email untuk login.');
                }
                
                // Cek Status Akun
                if ($user['status_akun'] == 'pending') {
                    return redirect()->back()->with('error', 'Akun Anda masih menunggu persetujuan Admin/Asisten.');
                }

                // Login Berhasil
                $this->setUserSession($user);
                return redirect()->to('/mahasiswa'); // Arahkan ke halaman mahasiswa
            } else {
                return redirect()->back()->with('error', 'NIM tidak ditemukan.');
            }

        } else {
            // --- LOGIKA ADMIN (Login Dengan Password) ---
            $user = $this->userModel->where('email', $identity)->first();

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    $this->setUserSession($user);
                    catat_log('LOGIN', 'User melakukan login ke sistem.');
                    return redirect()->to('/dashboard'); // Arahkan ke dashboard admin
                } else {
                    return redirect()->back()->with('error', 'Password salah.');
                }
            } else {
                return redirect()->back()->with('error', 'Email tidak terdaftar.');
            }
        }
    }

    public function register()
    {
        return view('auth/register');
    }

    public function process_register()
    {
        // 1. Validasi Dasar
        if (!$this->validate([
            'nim' => [
                'rules' => 'required|numeric|min_length[8]|max_length[12]|is_unique[users.nim]',
                'errors' => [
                    'is_unique' => 'NIM sudah terdaftar.',
                    'numeric' => 'NIM harus berupa angka.'
                ]
            ],
            'nama_lengkap' => 'required',
            'email_depan' => 'required', // Inputan user sebelum @
            'mata_kuliah' => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Validasi Logika Khusus (Email harus mengandung NIM)
        $nim = $this->request->getPost('nim');
        $emailDepan = $this->request->getPost('email_depan');
        
        // Pecah string berdasarkan titik. Contoh: 'budi.10120001' -> ['budi', '10120001']
        $parts = explode('.', $emailDepan);
        $lastPart = end($parts); // Ambil bagian terakhir

        if ($lastPart !== $nim) {
            return redirect()->back()->withInput()->with('error', 'Format Email salah! Bagian akhir nama email harus sama dengan NIM. (Contoh: nama.'.$nim.')');
        }

        // 3. Simpan Data
        $fullEmail = $emailDepan . '@mahasiswa.unikom.ac.id';
        
        $this->userModel->save([
            'nim' => $nim,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email' => $fullEmail,
            'password' => null, // Password kosong
            'role' => 'mahasiswa',
            'mata_kuliah' => $this->request->getPost('mata_kuliah'),
            'status_akun' => 'pending', // Default pending
            'kelompok_id' => null
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan tunggu akun diaktifkan oleh Admin/Asisten.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    private function setUserSession($user)
    {
        $data = [
            'id' => $user['id'],
            'nim' => $user['nim'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role' => $user['role'],
            'isLoggedIn' => true
        ];
        session()->set($data);
    }
}