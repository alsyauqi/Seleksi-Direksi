<?php

namespace App\Controllers;

class Candidate extends BaseController
{
    public function index()
    {
        return view('candidate/dashboard');
    }

    public function documents()
    {
        return view('candidate/upload_documents');
    }

    public function processDocuments()
    {
        // Placeholder for document upload logic
        return redirect()->to('/candidate');
    }
}
