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
        // Placeholder for authentication logic
        return redirect()->to('/candidate');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        // Placeholder for registration logic
        return redirect()->to('/login');
    }

    public function logout()
    {
        return redirect()->to('/login');
    }
}
