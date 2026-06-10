<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('is_logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function processLogin()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return redirect()->to('/login')->with('error', 'Username dan password wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByUsername($username);

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->to('/login')->with('error', 'Username atau password salah.');
        }

        session()->set([
            'user_id'      => $user['id'],
            'name'         => $user['username'],
            'username'     => $user['username'],
            'role'         => $user['role'],
            'is_logged_in' => true,
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->remove(['user_id', 'name', 'username', 'role', 'is_logged_in']);
        return redirect()->to('/login');
    }
}
