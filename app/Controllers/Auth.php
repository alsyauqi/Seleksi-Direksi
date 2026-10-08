<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $user = db_connect()->table('portal_users')->where('email', $email)->get()->getRowArray();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            session()->setFlashdata('error', 'Email atau password tidak sesuai.');
            return redirect()->back()->withInput();
        }

        session()->regenerate();
        session()->set([
            'user_id' => (int) $user['id'],
            'nik' => $user['nik'],
            'fullname' => $user['fullname'],
            'email' => $user['email'],
            'role' => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to($user['role'] === 'admin' ? '/admin' : '/candidate');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $data = [
            'nik' => trim((string) $this->request->getPost('nik')),
            'fullname' => trim((string) $this->request->getPost('fullname')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
        ];
        $validation = service('validation');
        $validation->setRules([
            'nik' => 'required|min_length[8]|max_length[32]',
            'fullname' => 'required|min_length[2]|max_length[160]',
            'email' => 'required|valid_email|max_length[190]',
            'password' => 'required|min_length[12]|max_length[255]',
        ]);

        if (! $validation->run($data)) {
            session()->setFlashdata('error', implode(' ', $validation->getErrors()));
            return redirect()->back()->withInput();
        }

        $db = db_connect();
        $duplicate = $db->table('portal_users')
            ->groupStart()
            ->where('email', $data['email'])
            ->orWhere('nik', $data['nik'])
            ->groupEnd()
            ->countAllResults();

        if ($duplicate > 0) {
            session()->setFlashdata('error', 'Email atau NIK sudah terdaftar.');
            return redirect()->back()->withInput();
        }

        $created = $db->table('portal_users')->insert([
            'nik' => $data['nik'],
            'fullname' => $data['fullname'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => 'candidate',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        if (! $created) {
            log_message('error', 'Unable to create candidate account: {error}', ['error' => json_encode($db->error())]);
            session()->setFlashdata('error', 'Akun gagal dibuat. Periksa data dan coba kembali.');
            return redirect()->back()->withInput();
        }

        session()->setFlashdata('success', 'Akun berhasil dibuat. Silakan masuk untuk melanjutkan.');
        return redirect()->to('/login');
    }

    public function registrationSuccess()
    {
        return view('auth/registration_success');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password');
    }

    public function processForgotPassword()
    {
        // Placeholder for password recovery logic
        return redirect()->to('/reset-password');
    }

    public function resetPassword()
    {
        return view('auth/reset_password');
    }

    public function processResetPassword()
    {
        // Placeholder for password reset logic
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
