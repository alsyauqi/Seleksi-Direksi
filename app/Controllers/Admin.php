<?php

namespace App\Controllers;

use App\Libraries\CandidateDocumentCatalog;
use CodeIgniter\Config\Services;

class Admin extends BaseController
{
    public function index()
    {
        if (! $this->requireAdmin()) {
            return redirect()->to('/login');
        }

        $db = db_connect();
        $users = $db->table('portal_users')
            ->where('role', 'candidate')
            ->orderBy('created_at', 'DESC')
            ->get()->getResultArray();
        $allDocuments = $db->table('candidate_documents')->get()->getResultArray();
        $documentsByCandidate = [];
        foreach ($allDocuments as $document) {
            $documentsByCandidate[(int) $document['candidate_id']][(int) $document['document_key']] = $document;
        }

        $candidates = [];
        foreach ($users as $user) {
            $docs = $documentsByCandidate[(int) $user['id']] ?? [];
            $uploaded = count($docs);
            $revisions = count(array_filter($docs, static fn ($doc) => $doc['review_status'] === 'revision'));
            $pending = count(array_filter($docs, static fn ($doc) => $doc['review_status'] === 'pending'));
            $candidates[] = [
                'id' => (int) $user['id'],
                'nik' => $user['nik'],
                'fullname' => $user['fullname'],
                'email' => $user['email'],
                'created_at' => $user['created_at'],
                'uploaded_count' => $uploaded,
                'progress' => (int) round(($uploaded / count(CandidateDocumentCatalog::all())) * 100),
                'revision_count' => $revisions,
                'pending_count' => $pending,
            ];
        }

        $selectedId = (int) $this->request->getGet('candidate');
        $selected = null;
        foreach ($candidates as $candidate) {
            if ($candidate['id'] === $selectedId) {
                $selected = $candidate;
                break;
            }
        }

        $selectedDocuments = [];
        if ($selected) {
            foreach (CandidateDocumentCatalog::all() as $key => $definition) {
                $record = $documentsByCandidate[$selectedId][$key] ?? null;
                $selectedDocuments[] = [
                    'id' => $key,
                    'name' => $definition['name'],
                    'uploaded' => $record !== null,
                    'filename' => $record['original_name'] ?? null,
                    'review_status' => $record['review_status'] ?? 'not_uploaded',
                    'review_note' => $record['review_note'] ?? null,
                    'uploaded_at' => $record['uploaded_at'] ?? null,
                    'view_url' => $record ? base_url('admin/view-upload/' . $selectedId . '/' . $key) : null,
                ];
            }
        }

        return view('admin/dashboard', [
            'candidates' => $candidates,
            'selected' => $selected,
            'selectedDocuments' => $selectedDocuments,
            'totals' => [
                'candidates' => count($candidates),
                'uploaded' => count(array_filter($allDocuments, static fn ($doc) => $doc['review_status'] !== 'revision')),
                'revision' => count(array_filter($allDocuments, static fn ($doc) => $doc['review_status'] === 'revision')),
                'pending' => count(array_filter($allDocuments, static fn ($doc) => $doc['review_status'] === 'pending')),
            ],
        ]);
    }

    public function reviewDocument()
    {
        if (! $this->requireAdmin()) {
            return redirect()->to('/login');
        }

        $candidateId = (int) $this->request->getPost('candidate_id');
        $documentKey = (int) $this->request->getPost('document_key');
        $action = (string) $this->request->getPost('action');
        $note = trim((string) $this->request->getPost('review_note'));
        $catalog = CandidateDocumentCatalog::all();

        if (! isset($catalog[$documentKey]) || ! in_array($action, ['approved', 'revision'], true)
            || ($action === 'revision' && $note === '')) {
            session()->setFlashdata('error', 'Keputusan review tidak valid. Permintaan revisi wajib disertai alasan.');
            return redirect()->to('/admin?candidate=' . $candidateId);
        }

        $db = db_connect();
        $document = $db->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->where('document_key', $documentKey)
            ->get()->getRowArray();
        if (! $document) {
            session()->setFlashdata('error', 'Dokumen tidak ditemukan atau belum diunggah.');
            return redirect()->to('/admin?candidate=' . $candidateId);
        }

        $updated = $db->table('candidate_documents')->where('id', $document['id'])->update([
            'review_status' => $action,
            'review_note' => $action === 'revision' ? $note : null,
            'reviewed_at' => date('Y-m-d H:i:s'),
        ]);
        if (! $updated) {
            log_message('error', 'Unable to save review status for candidate {candidateId}, document {documentKey}.', [
                'candidateId' => $candidateId,
                'documentKey' => $documentKey,
            ]);
            session()->setFlashdata('error', 'Hasil review gagal disimpan. Silakan coba lagi.');
            return redirect()->to('/admin?candidate=' . $candidateId);
        }

        if ($action === 'revision') {
            $candidate = $db->table('portal_users')->where('id', $candidateId)->get()->getRowArray();
            if ($candidate) {
                $this->sendRevisionEmail($candidate, $catalog[$documentKey]['name'], $note);
            }
        }

        session()->setFlashdata('success', $action === 'approved' ? 'Dokumen ditandai valid.' : 'Permintaan revisi telah dikirim kepada kandidat.');
        return redirect()->to('/admin?candidate=' . $candidateId);
    }

    public function viewCandidateDocument(int $candidateId, int $documentKey)
    {
        if (! $this->requireAdmin()) {
            return redirect()->to('/login');
        }

        $document = db_connect()->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->where('document_key', $documentKey)
            ->get()->getRowArray();
        if (! $document) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $safeName = basename($document['stored_filename']);
        $filePath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate' . DIRECTORY_SEPARATOR
            . $candidateId . DIRECTORY_SEPARATOR . $safeName;
        if (! is_file($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($filePath) ?: 'application/octet-stream';
        $inlineTypes = ['application/pdf', 'image/jpeg', 'image/png'];
        $body = file_get_contents($filePath);
        if ($body === false) {
            log_message('error', 'Unable to read candidate document {path}.', ['path' => $filePath]);
            throw new \RuntimeException('Unable to read the uploaded document.');
        }

        return $this->response
            ->setHeader('Content-Disposition', (in_array($mime, $inlineTypes, true) ? 'inline' : 'attachment') . '; filename="' . $safeName . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setContentType(in_array($mime, $inlineTypes, true) ? $mime : 'application/octet-stream')
            ->setBody($body);
    }

    protected function requireAdmin(): bool
    {
        if (session()->get('role') !== 'admin' || ! session()->get('user_id')) {
            session()->setFlashdata('error', 'Silakan masuk menggunakan akun admin.');
            return false;
        }

        return true;
    }

    protected function sendRevisionEmail(array $candidate, string $documentName, string $note): void
    {
        try {
            $email = Services::email();
            $emailConfig = config('Email');
            $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
            $email->setTo($candidate['email']);
            $email->setSubject('Perlu perbaikan dokumen seleksi');
            $email->setMessage(
                "Yth. " . $candidate['fullname'] . ",\n\n"
                . "Dokumen \"" . $documentName . "\" perlu diperbaiki sebelum dapat dinyatakan valid.\n\n"
                . "Catatan admin: " . $note . "\n\n"
                . "Silakan masuk ke dashboard kandidat dan unggah kembali dokumen tersebut.\n\n"
                . "Salam hangat,\nPanitia Seleksi LPP RRI"
            );

            if (! $email->send()) {
                log_message('warning', 'Failed to send revision email: {debug}', [
                    'debug' => $email->printDebugger(['headers']),
                ]);
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Exception while sending revision email: {exception}', [
                'exception' => $e->getMessage(),
            ]);
        }
    }
}
