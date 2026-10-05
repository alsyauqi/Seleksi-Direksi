<?php

namespace App\Controllers;

class Candidate extends BaseController
{
    public function index()
    {
        return view('candidate/dashboard');
    }
}
