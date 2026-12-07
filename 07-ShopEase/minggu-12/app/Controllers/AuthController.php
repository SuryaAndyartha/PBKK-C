<?php

namespace App\Controllers;

use App\Models\UserModel;

/**
 * Login & logout admin.
 *   GET  /login   -> form login
 *   POST /login   -> periksa email & password
 *   POST /logout  -> keluar
 */
class AuthController extends BaseController
{
    public function login()
    {
        // Sudah login sebagai admin -> langsung ke dashboard
        if (session('logged_in') && session('role') === 'admin') {
            return redirect()->to(url_to('admin.dashboard'));
        }

        return view('auth/login', ['title' => 'Login Admin - ShopEase']);
    }

    public function attempt()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];
        $messages = [
            'email'    => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.'],
            'password' => ['required' => 'Password wajib diisi.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->findByEmail((string) $this->request->getPost('email'));

        // Cocokkan password dengan hash di database, dan pastikan role-nya admin
        if ($user === null
            || ! password_verify((string) $this->request->getPost('password'), $user['password'])
            || $user['role'] !== 'admin') {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        // Ganti ID session (mencegah pembajakan session), lalu simpan data login
        session()->regenerate(true);
        session()->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'name'      => $user['name'],
            'role'      => $user['role'],
        ]);

        return redirect()->to(url_to('admin.dashboard'));
    }

    public function logout()
    {
        session()->remove(['logged_in', 'user_id', 'name', 'role']);
        session()->regenerate(true);

        return redirect()->to(url_to('login'))->with('success', 'Anda telah logout.');
    }
}
