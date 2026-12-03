<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function loginForm(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('user_role') === 'admin' ? '/admin/dashboard' : '/');
        }

        return view('auth/login', $this->sharedViewData([
            'title' => 'Masuk Akun — Pop Fashion',
        ]));
    }

    public function login(): RedirectResponse
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->findByEmail((string) $this->request->getPost('email'));

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        $this->setUserSession($user);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang kembali, ' . $user['name'] . '.');
        }

        $redirectUrl = session()->get('redirect_url');
        session()->remove('redirect_url');

        return redirect()->to($redirectUrl ?: '/')->with('success', 'Login berhasil. Selamat berbelanja di Pop Fashion!');
    }

    public function registerForm(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        return view('auth/register', $this->sharedViewData([
            'title' => 'Daftar Akun — Pop Fashion',
        ]));
    }

    public function register(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required|min_length[8]|max_length[30]',
            'address'          => 'required|min_length[10]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $email     = strtolower(trim((string) $this->request->getPost('email')));

        $userId = $userModel->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => $email,
            'phone'         => trim((string) $this->request->getPost('phone')),
            'address'       => trim((string) $this->request->getPost('address')),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'customer',
        ], true);

        $user = $userModel->find($userId);
        $this->setUserSession($user);

        return redirect()->to('/')->with('success', 'Akun berhasil dibuat! Selamat datang di Pop Fashion.');
    }

    public function adminLoginForm(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn') && session()->get('user_role') === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        return view('auth/admin_login', $this->sharedViewData([
            'title' => 'Admin Login — Pop Fashion Console',
        ]));
    }

    public function adminLogin(): RedirectResponse
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->findByEmail((string) $this->request->getPost('email'));

        if (! $user || $user['role'] !== 'admin' || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Kredensial administrator tidak valid.');
        }

        $this->setUserSession($user);

        return redirect()->to('/admin/dashboard')->with('success', 'Login administrator berhasil.');
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/')->with('success', 'Anda telah keluar dari akun.');
    }

    private function setUserSession(array $user): void
    {
        session()->regenerate();
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);
    }
}
