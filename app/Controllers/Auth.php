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
            'applied_position' => $user['applied_position'] ?? null,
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
            'password' => 'required|min_length[8]|max_length[255]',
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

        session()->setFlashdata('success', 'Akun berhasil dibuat. Gunakan alamat akses portal yang diberikan panitia untuk melanjutkan.');
        return redirect()->to('/register/success');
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
        $emailAddress = strtolower(trim((string) $this->request->getPost('email')));
        $validation = service('validation');
        $validation->setRules(['email' => 'required|valid_email|max_length[190]']);
        if (! $validation->run(['email' => $emailAddress])) {
            session()->setFlashdata('error', 'Masukkan alamat email dengan format yang benar.');
            return redirect()->to('/forgot-password')->withInput();
        }

        $genericMessage = 'Jika alamat email terdaftar, tautan untuk mengatur ulang password akan dikirim. Tautan berlaku selama 60 menit.';
        $db = db_connect();

        try {
            $user = $db->table('portal_users')
                ->select('id, fullname, email')
                ->where('email', $emailAddress)
                ->get()->getRowArray();

            if ($user) {
                $now = time();
                $requestedAt = date('Y-m-d H:i:s', $now);
                $recentRequest = $db->table('password_reset_tokens')
                    ->where('user_id', $user['id'])
                    ->where('requested_at >', date('Y-m-d H:i:s', $now - 60))
                    ->countAllResults();

                if ($recentRequest === 0) {
                    $token = bin2hex(random_bytes(32));
                    $db->transBegin();
                    $db->table('password_reset_tokens')->where('user_id', $user['id'])->delete();
                    $inserted = $db->table('password_reset_tokens')->insert([
                        'user_id' => $user['id'],
                        'token_hash' => hash('sha256', $token),
                        'expires_at' => date('Y-m-d H:i:s', $now + 3600),
                        'requested_at' => $requestedAt,
                    ]);
                    if (! $inserted || $db->transStatus() === false) {
                        throw new \RuntimeException('Unable to persist password reset token.');
                    }
                    $db->transCommit();

                    $this->sendPasswordResetEmail($user, $token);
                }
            }
        } catch (\Throwable $e) {
            if ($db->transStatus() !== false) {
                $db->transRollback();
            }
            log_message('error', 'Unable to process password reset request: {exception}', ['exception' => $e->getMessage()]);
        }

        session()->setFlashdata('success', $genericMessage);
        return redirect()->to('/forgot-password');
    }

    public function resetPassword()
    {
        $token = trim((string) $this->request->getGet('token'));
        return view('auth/reset_password', [
            'token' => $token,
            'tokenValid' => $this->findValidPasswordResetToken($token) !== null,
        ]);
    }

    public function processResetPassword()
    {
        $token = trim((string) $this->request->getPost('token'));
        $password = (string) $this->request->getPost('password');
        $confirmPassword = (string) $this->request->getPost('confirm_password');
        $validation = service('validation');
        $validation->setRules([
            'password' => 'required|min_length[8]|max_length[255]',
            'confirm_password' => 'required|matches[password]',
        ]);

        if (! $validation->run([
            'password' => $password,
            'confirm_password' => $confirmPassword,
        ])) {
            session()->setFlashdata('error', implode(' ', $validation->getErrors()));
            return redirect()->to('/reset-password?token=' . rawurlencode($token));
        }

        $resetToken = $this->findValidPasswordResetToken($token);
        if ($resetToken === null) {
            session()->setFlashdata('error', 'Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru untuk melanjutkan.');
            return redirect()->to('/forgot-password');
        }

        $db = db_connect();
        try {
            $db->transBegin();
            $db->table('password_reset_tokens')
                ->where('token_hash', hash('sha256', $token))
                ->where('expires_at >', date('Y-m-d H:i:s'))
                ->delete();
            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                session()->setFlashdata('error', 'Tautan reset sudah digunakan atau kedaluwarsa. Minta tautan baru untuk melanjutkan.');
                return redirect()->to('/forgot-password');
            }

            $updated = $db->table('portal_users')
                ->where('id', $resetToken['user_id'])
                ->update([
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            $db->table('password_reset_tokens')->where('user_id', $resetToken['user_id'])->delete();
            if (! $updated || $db->transStatus() === false) {
                throw new \RuntimeException('Unable to update account password.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Unable to reset account password: {exception}', ['exception' => $e->getMessage()]);
            session()->setFlashdata('error', 'Password gagal diperbarui karena terjadi kendala. Silakan coba kembali.');
            return redirect()->to('/reset-password?token=' . rawurlencode($token));
        }

        session()->setFlashdata('success', 'Password berhasil diperbarui.');
        return redirect()->to('/');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    private function findValidPasswordResetToken(string $token): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }

        $record = db_connect()->table('password_reset_tokens')
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->get()->getRowArray();

        return $record ?: null;
    }

    private function sendPasswordResetEmail(array $user, string $token): void
    {
        try {
            $email = service('email');
            $emailConfig = config('Email');
            $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
            $email->setTo($user['email']);
            $email->setSubject('Tautan untuk mengatur ulang password Seleksi RRI');
            $email->setMessage(
                "Yth. " . $user['fullname'] . ",\n\n"
                . "Kami menerima permintaan untuk mengatur ulang password akun Seleksi Calon Dewan Direksi LPP RRI.\n"
                . "Gunakan tautan berikut dalam 60 menit. Tautan hanya dapat digunakan satu kali:\n\n"
                . base_url('reset-password?token=' . rawurlencode($token)) . "\n\n"
                . "Jika Anda tidak meminta pengaturan ulang password, abaikan email ini.\n\n"
                . "Salam,\nPanitia Seleksi LPP RRI"
            );

            if (! $email->send()) {
                log_message('error', 'Password reset email delivery failed for account ID {userId}.', [
                    'userId' => $user['id'],
                ]);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Password reset email delivery failed for account ID {userId}: {exception}', [
                'userId' => $user['id'],
                'exception' => $e->getMessage(),
            ]);
        }
    }
}
