<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ManajemenAdmin extends BaseController
{
    public function index()
    {
        // Cek Role: Izinkan 'admin' dan 'asisten' masuk ke halaman ini
        if (!in_array(session()->get('role'), ['admin', 'asisten'])) {
            return redirect()->to('/dashboard');
        }

        $userModel = new UserModel();
        
        // Ambil user yang role-nya admin atau asisten
        $data = [
            'title' => 'Manajemen Admin & Asisten',
            'admins' => $userModel->whereIn('role', ['admin', 'asisten'])
                                  ->orderBy('created_at', 'DESC')
                                  ->findAll()
        ];

        return view('admin/manajemen_index', $data);
    }

    public function store()
    {
        // Kunci fungsi ini HANYA untuk Admin
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard');

        $userModel = new UserModel();

        // Validasi Input
        if (!$this->validate([
            'nama_lengkap' => 'required',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'password'     => 'required|min_length[5]',
            'role'         => 'required|in_list[admin,asisten]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid atau Email sudah terdaftar.');
        }

        // Simpan Data
        $userModel->save([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $this->request->getPost('role'),
            'status_akun'  => 'aktif', // Langsung aktif
            'nim'          => null,    // Pastikan null
            'kelompok_id'  => null
        ]);
        catat_log('TAMBAH_ADMIN', 'Menambahkan akun admin baru: ' . $this->request->getPost('email'));
        return redirect()->to('/manajemen-admin')->with('sukses', 'Akun Admin/Asisten berhasil ditambahkan.');
    }

    public function delete($id)
    {
        // Kunci fungsi ini HANYA untuk Admin
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard');
        
        $userModel = new UserModel();
        
        // Mencegah hapus akun sendiri
        if ($id == session()->get('id')) {
            return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // --- AMBIL DATA SEBELUM DIHAPUS (UNTUK LOG) ---
        $targetUser = $userModel->find($id);

        if ($targetUser) {
            $namaTarget = $targetUser['nama_lengkap']; // Ambil nama
            $roleTarget = $targetUser['role'];

            $userModel->delete($id);
            
            // Catat Log
            catat_log('MANAJEMEN_ADMIN', "Menghapus akun $roleTarget: $namaTarget");
            
            return redirect()->to('/manajemen-admin')->with('sukses', 'Akun berhasil dihapus.');
        }

        return redirect()->to('/manajemen-admin')->with('error', 'Data tidak ditemukan.');
    }

    public function edit($id)
    {
        // Kunci fungsi ini HANYA untuk Admin
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard');

        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/manajemen-admin')->with('error', 'User tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Admin/Asisten',
            'user'  => $user
        ];

        return view('admin/edit', $data);
    }

    public function update($id)
    {
        // Kunci fungsi ini HANYA untuk Admin
        if (session()->get('role') != 'admin') return redirect()->to('/dashboard');

        $userModel = new UserModel();
        
        $dataUpdate = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'role'         => $this->request->getPost('role'),
        ];

        // Cek password
        $passwordBaru = $this->request->getPost('password');
        if (!empty($passwordBaru)) {
            $dataUpdate['password'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        $userModel->update($id, $dataUpdate);

        catat_log('MANAJEMEN_ADMIN', "Mengedit data akun: " . $this->request->getPost('nama_lengkap'));

        return redirect()->to('/manajemen-admin')->with('sukses', 'Data akun berhasil diperbarui.');
    }
}