<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/register', ['title' => 'Daftar Akun']);
    }

    public function prosesRegister()
    {
        // Konfirmasi password dicek di controller, aturan lain ada di UserModel
        if (! $this->validate(['password_confirm' => 'required|matches[password]'], ['password_confirm' => ['matches' => 'Konfirmasi password tidak sama.']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $simpan    = $userModel->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'role'     => 'customer', // registrasi publik selalu customer
        ]);

        if (! $simpan) {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }

        return redirect()->to('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function prosesLogin()
    {
        $email    = $this->request->getPost('email');
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->cariByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            session()->regenerate();
            session()->set([
                'user_id'   => $user['id'],
                'name'      => $user['name'],
                'email'     => $user['email'],
                'role'      => $user['role'],
                'logged_in' => true,
            ]);

            // Arahkan ke halaman sesuai role
            $tujuan = match ($user['role']) {
                'admin'    => '/admin/dashboard',
                'operator' => '/operator/stok',
                default    => '/',
            };

            return redirect()->to($tujuan)->with('success', 'Selamat datang, ' . $user['name'] . '!');
        }

        // Pesan sengaja umum supaya tidak membocorkan email terdaftar atau tidak
        return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Kamu sudah logout.');
    }
}
