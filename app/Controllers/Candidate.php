<?php

namespace App\Controllers;

use App\Libraries\CandidateDocumentCatalog;
use CodeIgniter\Config\Services;

class Candidate extends BaseController
{
    public function index()
    {
        if (! $this->requireCandidate()) {
            return redirect()->to('/login');
        }

        $documents = $this->buildDocumentList();
        $uploadedCount = count(array_filter($documents, static fn ($document) => $document['uploaded']));
        $revisionCount = count(array_filter($documents, static fn ($document) => $document['review_status'] === 'revision'));

        return view('candidate/dashboard', [
            'documents' => $documents,
            'candidate' => [
                'name' => session()->get('fullname'),
                'email' => session()->get('email'),
            ],
            'uploadedCount' => $uploadedCount,
            'revisionCount' => $revisionCount,
            'progressPercent' => count($documents) ? (int) round(($uploadedCount / count($documents)) * 100) : 0,
        ]);
    }

    public function documents()
    {
        if (! $this->requireCandidate()) {
            return redirect()->to('/login');
        }

        $documents = $this->buildDocumentList();
        $completedCount = count(array_filter($documents, static fn ($document) => $document['uploaded']));

        return view('candidate/upload_documents', [
            'documents' => $documents,
            'completedCount' => $completedCount,
            'progressPercent' => count($documents) ? (int) round(($completedCount / count($documents)) * 100) : 0,
        ]);
    }

    public function processDocuments()
    {
        if (! $this->requireCandidate()) {
            return redirect()->to('/login');
        }

        $candidateId = (int) session()->get('user_id');
        $files = $this->request->getFiles()['documents'] ?? [];
        $uploadedFiles = [];
        $errors = [];
        $targetDir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate' . DIRECTORY_SEPARATOR . $candidateId;

        if (! is_dir($targetDir) && ! mkdir($targetDir, 0775, true) && ! is_dir($targetDir)) {
            log_message('error', 'Unable to create candidate upload directory for candidate {candidateId}.', ['candidateId' => $candidateId]);
            session()->setFlashdata('error', 'Penyimpanan dokumen sedang bermasalah. Silakan coba lagi nanti.');
            return redirect()->to('/candidate');
        }

        foreach (CandidateDocumentCatalog::all() as $documentKey => $definition) {
            $file = $files[$documentKey] ?? null;
            if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $extension = strtolower($file->getClientExtension());
            if (! $file->isValid() || $file->hasMoved() || $file->getSize() > 10 * 1024 * 1024
                || ! in_array($extension, ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'], true)) {
                $errors[] = $definition['name'] . ': file tidak valid (format yang diizinkan PDF, DOC, DOCX, JPG, atau PNG; maksimum 10 MB).';
                continue;
            }

            $storedFilename = bin2hex(random_bytes(16)) . '.' . $extension;
            if (! $file->move($targetDir, $storedFilename)) {
                $errors[] = $definition['name'] . ': file gagal disimpan.';
                continue;
            }

            $db = db_connect();
            $existing = $db->table('candidate_documents')
                ->where('candidate_id', $candidateId)
                ->where('document_key', $documentKey)
                ->get()->getRowArray();
            $record = [
                'candidate_id' => $candidateId,
                'document_key' => $documentKey,
                'original_name' => $file->getClientName(),
                'stored_filename' => $storedFilename,
                'review_status' => 'pending',
                'review_note' => null,
                'uploaded_at' => date('Y-m-d H:i:s'),
                'reviewed_at' => null,
            ];

            try {
                if ($existing) {
                    $saved = $db->table('candidate_documents')->where('id', $existing['id'])->update($record);
                } else {
                    $saved = $db->table('candidate_documents')->insert($record);
                }
                if (! $saved) {
                    throw new \RuntimeException('Database rejected document metadata.');
                }
            } catch (\Throwable $e) {
                $newPath = $targetDir . DIRECTORY_SEPARATOR . $storedFilename;
                if (is_file($newPath) && ! unlink($newPath)) {
                    log_message('error', 'Unable to clean up a failed candidate upload: {path}', ['path' => $newPath]);
                }
                log_message('error', 'Unable to save uploaded document metadata: {exception}', ['exception' => $e->getMessage()]);
                $errors[] = $definition['name'] . ': metadata gagal disimpan.';
                continue;
            }

            if ($existing && ! empty($existing['stored_filename'])) {
                $oldPath = $targetDir . DIRECTORY_SEPARATOR . basename($existing['stored_filename']);
                if (is_file($oldPath) && ! unlink($oldPath)) {
                    log_message('error', 'Unable to remove replaced candidate upload: {path}', ['path' => $oldPath]);
                }
            }

            $uploadedFiles[] = [
                'name' => $definition['name'],
                'original_name' => $file->getClientName(),
            ];
        }

        if ($uploadedFiles !== []) {
            $this->sendUploadThankYouEmail($uploadedFiles);
            session()->setFlashdata('success', count($uploadedFiles) . ' dokumen berhasil diunggah dan menunggu verifikasi admin.');
        }

        if ($errors !== []) {
            session()->setFlashdata('error', implode(' ', $errors));
        } elseif ($uploadedFiles === []) {
            session()->setFlashdata('error', 'Pilih setidaknya satu dokumen untuk diunggah.');
        }

        return redirect()->to('/candidate');
    }

    public function viewUploadedDocument(int $documentKey)
    {
        if (! $this->requireCandidate()) {
            return redirect()->to('/login');
        }

        $candidateId = (int) session()->get('user_id');
        $document = db_connect()->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->where('document_key', $documentKey)
            ->get()->getRowArray();

        if (! $document) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->streamDocument($candidateId, $document['stored_filename']);
    }

    protected function buildDocumentList(): array
    {
        $candidateId = (int) session()->get('user_id');
        $storedRows = db_connect()->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->get()->getResultArray();
        $stored = [];
        foreach ($storedRows as $row) {
            $stored[(int) $row['document_key']] = $row;
        }

        $documents = [];
        foreach (CandidateDocumentCatalog::all() as $documentKey => $definition) {
            $upload = $stored[$documentKey] ?? null;
            $documents[] = [
                'id' => $documentKey,
                'name' => $definition['name'],
                'file' => $definition['file'],
                'download_url' => base_url(rawurlencode($definition['file'])),
                'preview_url' => $upload ? base_url('candidate/view-upload/' . $documentKey) : null,
                'status' => $upload ? 'Selesai' : 'Belum',
                'uploaded' => $upload !== null,
                'filename' => $upload['stored_filename'] ?? null,
                'original_name' => $upload['original_name'] ?? null,
                'uploaded_at' => $upload['uploaded_at'] ?? null,
                'review_status' => $upload['review_status'] ?? 'not_uploaded',
                'review_note' => $upload['review_note'] ?? null,
            ];
        }

        return $documents;
    }

    protected function requireCandidate(): bool
    {
        if (session()->get('role') !== 'candidate' || ! session()->get('user_id')) {
            session()->setFlashdata('error', 'Silakan masuk dengan akun kandidat untuk melanjutkan.');
            return false;
        }

        return true;
    }

    protected function streamDocument(int $candidateId, string $filename)
    {
        $safeName = basename($filename);
        $filePath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate'
            . DIRECTORY_SEPARATOR . $candidateId . DIRECTORY_SEPARATOR . $safeName;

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

    protected function sendUploadThankYouEmail(array $uploadedFiles): void
    {
        try {
            $email = Services::email();
            $emailConfig = config('Email');
            $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
            $email->setTo((string) session()->get('email'));
            $email->setSubject('Terima kasih, dokumen seleksi Anda telah berhasil diunggah');
            $email->setMessage(
                "Yth. " . session()->get('fullname') . ",\n\n"
                . "Dokumen berikut telah berhasil diterima dan menunggu verifikasi:\n\n"
                . implode("\n", array_map(
                    static fn ($document) => '- ' . $document['name'] . ' (' . $document['original_name'] . ')',
                    $uploadedFiles
                ))
                . "\n\nSalam hangat,\nPanitia Seleksi LPP RRI"
            );

            if (! $email->send()) {
                log_message('warning', 'Failed to send candidate upload confirmation email: {debug}', [
                    'debug' => $email->printDebugger(['headers']),
                ]);
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Exception while sending upload confirmation email: {exception}', [
                'exception' => $e->getMessage(),
            ]);
        }
    }
}
