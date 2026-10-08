<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $candidateCount = db_connect()
            ->table('portal_users')
            ->where('role', 'candidate')
            ->countAllResults();

        return view('landing', [
            'totals' => ['candidates' => $candidateCount],
        ]);
    }
}
