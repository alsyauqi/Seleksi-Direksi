<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group = 'Portal';
    protected $name = 'admin:create';
    protected $description = 'Create or update the portal administrator from environment credentials.';
    protected $usage = 'admin:create';

    public function run(array $params)
    {
        $nik = trim((string) env('ADMIN_NIK'));
        $name = trim((string) env('ADMIN_NAME'));
        $email = strtolower(trim((string) env('ADMIN_EMAIL')));
        $password = (string) env('ADMIN_PASSWORD');

        if ($nik === '' || $name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($password, 'UTF-8') < 8) {
            CLI::error('Set ADMIN_NIK, ADMIN_NAME, ADMIN_EMAIL, and ADMIN_PASSWORD (minimum 8 characters) in the local environment.');
            return EXIT_ERROR;
        }

        $db = db_connect();
        $emailUser = $db->table('portal_users')->where('email', $email)->get()->getRowArray();
        $nikUser = $db->table('portal_users')->where('nik', $nik)->get()->getRowArray();
        if ($emailUser && $nikUser && $emailUser['id'] !== $nikUser['id']) {
            CLI::error('The configured admin email and NIK belong to different accounts.');
            return EXIT_ERROR;
        }

        $existing = $emailUser ?? $nikUser;
        if ($existing && $existing['role'] !== 'admin') {
            CLI::error('The configured email or NIK is already assigned to a candidate account.');
            return EXIT_ERROR;
        }

        $userData = [
            'nik' => $nik,
            'fullname' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'admin',
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $saved = $db->table('portal_users')->where('id', $existing['id'])->update($userData);
        } else {
            $userData['created_at'] = date('Y-m-d H:i:s');
            $saved = $db->table('portal_users')->insert($userData);
        }
        if (! $saved) {
            CLI::error('Unable to persist the admin account: ' . json_encode($db->error()));
            return EXIT_ERROR;
        }

        CLI::write('Administrator account is ready for ' . $email, 'green');
        return EXIT_SUCCESS;
    }
}
