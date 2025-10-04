<?php

namespace App\Controllers;

use App\Models\UserModel; // atau PenggunaModel tergantung nama kamu

class Login extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('login'); // tampilkan form login
    }

    public function auth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            // ✅ Simpan session user
            session()->set([
                'logged_in' => true,
                'role'      => $user['role'],
                'username'  => $user['username'],
                'nama'      => $user['nama_depan'] . ' ' . $user['nama_belakang'],
            ]);

            // ✅ Arahkan sesuai role
            if ($user['role'] === 'Admin') {
                return redirect()->to('/anggota'); // ke halaman admin
            } else {
                return redirect()->to('/transparansi'); // ke halaman public
            }
        } else {
            return redirect()->back()->with('error', 'Username atau password salah.');
        }
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }
}
