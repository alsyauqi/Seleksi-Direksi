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
        $totalPending = 0;
        $totalRevisions = 0;
        $totalUploaded = 0;
        foreach ($users as $user) {
            $catalog = CandidateDocumentCatalog::forPosition((string) ($user['applied_position'] ?? ''));
            $applicableKeys = array_fill_keys(array_keys($catalog), true);
            $docs = array_intersect_key($documentsByCandidate[(int) $user['id']] ?? [], $applicableKeys);
            $uploaded = count($docs);
            $revisions = count(array_filter($docs, static fn ($doc) => $doc['review_status'] === 'revision'));
            $pending = count(array_filter($docs, static fn ($doc) => $doc['review_status'] === 'pending'));
            $totalUploaded += count(array_filter($docs, static fn ($doc) => $doc['review_status'] !== 'revision'));
            $totalRevisions += $revisions;
            $totalPending += $pending;
            $candidates[] = [
                'id' => (int) $user['id'],
                'nik' => $user['nik'],
                'fullname' => $user['fullname'],
                'email' => $user['email'],
                'position' => (string) ($user['applied_position'] ?? ''),
                'created_at' => $user['created_at'],
                'uploaded_count' => $uploaded,
                'document_total' => count($catalog),
                'progress' => count($catalog) ? (int) round(($uploaded / count($catalog)) * 100) : 0,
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
        $drhData = [];
        $documentTotal = $selected ? count(CandidateDocumentCatalog::forPosition($selected['position'])) : count(CandidateDocumentCatalog::all());
        if ($selected) {
            $displayNumber = 0;
            foreach (CandidateDocumentCatalog::forPosition($selected['position']) as $key => $definition) {
                $displayNumber++;
                $record = $documentsByCandidate[$selectedId][$key] ?? null;
                $selectedDocuments[] = [
                    'id' => $key,
                    'display_number' => $displayNumber,
                    'name' => $definition['name'],
                    'group' => $definition['group'],
                    'uploaded' => $record !== null,
                    'filename' => $record['original_name'] ?? null,
                    'review_status' => $record['review_status'] ?? 'not_uploaded',
                    'review_note' => $record['review_note'] ?? null,
                    'uploaded_at' => $record['uploaded_at'] ?? null,
                    'view_url' => $record ? base_url('admin/view-upload/' . $selectedId . '/' . $key) : null,
                ];
            }

            $profile = $db->table('candidate_profile_data')
                ->where('candidate_id', $selectedId)
                ->get()->getRowArray();
            if ($profile) {
                $decodedProfile = json_decode($profile['drh_data'], true);
                $drhData = is_array($decodedProfile) ? $decodedProfile : [];
                $drhData = $this->formatDrhBirthCityCodes($drhData, $this->birthPlaceRegions());
            }
        }

        return view('admin/dashboard', [
            'candidates' => $candidates,
            'selected' => $selected,
            'selectedDocuments' => $selectedDocuments,
            'drhData' => $drhData,
            'documentTotal' => $documentTotal,
            'totals' => [
                'candidates' => count($candidates),
                'uploaded' => $totalUploaded,
                'revision' => $totalRevisions,
                'pending' => $totalPending,
            ],
        ]);
    }

    protected function formatDrhBirthCityCodes(array $drhData, array $regions): array
    {
        foreach (['personal', 'spouse'] as $sectionKey) {
            $section = $drhData[$sectionKey] ?? null;
            if (! is_array($section) || ! is_scalar($section['birth_city'] ?? null)) {
                continue;
            }

            $provinceName = (string) ($section['birth_province'] ?? '');
            $cityCode = (string) $section['birth_city'];
            foreach ($regions['provinces'] ?? [] as $province) {
                if (($province['name'] ?? null) !== $provinceName) {
                    continue;
                }

                foreach ($province['cities'] ?? [] as $city) {
                    if (($city['code'] ?? null) === $cityCode) {
                        $drhData[$sectionKey]['birth_city'] = $city['name'];
                        break 2;
                    }
                }
            }
        }

        return $drhData;
    }

    protected function birthPlaceRegions(): array
    {
        $path = FCPATH . 'data' . DIRECTORY_SEPARATOR . 'indonesia-regions.json';
        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new \RuntimeException('Unable to read Indonesian province and city data.');
        }

        $regions = json_decode($contents, true);
        if (! is_array($regions) || count($regions['provinces'] ?? []) !== 38) {
            throw new \RuntimeException('Indonesian province and city data is invalid.');
        }

        return $regions;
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
        $returnTab = (string) $this->request->getPost('return_tab');
        if (! in_array($returnTab, ['personal', 'drh', 'required'], true)) {
            $returnTab = 'personal';
        }
        $returnUrl = '/admin?candidate=' . $candidateId . '#admin-' . $returnTab;
        $db = db_connect();
        $candidate = $db->table('portal_users')
            ->where('id', $candidateId)
            ->where('role', 'candidate')
            ->get()->getRowArray();
        $catalog = $candidate
            ? CandidateDocumentCatalog::forPosition((string) ($candidate['applied_position'] ?? ''))
            : [];

        if (! isset($catalog[$documentKey]) || ! in_array($action, ['approved', 'revision'], true)
            || ($action === 'revision' && $note === '')) {
            session()->setFlashdata('error', 'Keputusan review tidak valid. Dokumen berstatus Tidak lengkap wajib disertai catatan.');
            return redirect()->to($returnUrl);
        }

        $document = $db->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->where('document_key', $documentKey)
            ->get()->getRowArray();
        if (! $document) {
            session()->setFlashdata('error', 'Dokumen tidak ditemukan atau belum diunggah.');
            return redirect()->to($returnUrl);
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
            return redirect()->to($returnUrl);
        }

        if ($candidate && in_array($action, ['approved', 'revision'], true)) {
            $this->sendReviewStatusEmail($candidate, $catalog[$documentKey]['name'], $action, $note);
        }

        session()->setFlashdata('success', $action === 'approved'
            ? 'Status dokumen diubah menjadi Berkas telah dilengkapi dan notifikasi telah dikirim kepada kandidat.'
            : 'Status dokumen diubah menjadi Tidak lengkap dan catatan telah dikirim kepada kandidat.');
        return redirect()->to($returnUrl);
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

    protected function sendReviewStatusEmail(array $candidate, string $documentName, string $action, string $note = ''): bool
    {
        try {
            $recipientEmail = trim((string) ($candidate['email'] ?? ''));
            if ($recipientEmail === '') {
                return false;
            }

            $email = Services::email();
            $emailConfig = config('Email');
            $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
            $email->setTo($recipientEmail);

            if ($action === 'approved') {
                $email->setSubject('Status dokumen seleksi: Berkas telah dilengkapi');
                $message = "Yth. " . $candidate['fullname'] . ",\n\n"
                    . "Dokumen \"" . $documentName . "\" telah diverifikasi admin dan berstatus Berkas telah dilengkapi.\n\n"
                    . "Silakan pantau status dokumen lainnya melalui dashboard kandidat.\n\n"
                    . "Salam hangat,\nPanitia Seleksi LPP RRI";
            } else {
                $email->setSubject('Status dokumen seleksi: Tidak lengkap');
                $message = "Yth. " . $candidate['fullname'] . ",\n\n"
                    . "Dokumen \"" . $documentName . "\" berstatus Tidak lengkap setelah diverifikasi admin dan perlu dilengkapi.\n\n"
                    . "Catatan admin: " . $note . "\n\n"
                    . "Silakan masuk ke dashboard kandidat dan unggah kembali dokumen tersebut.\n\n"
                    . "Salam hangat,\nPanitia Seleksi LPP RRI";
            }

            $email->setMessage($message);

            if (! $email->send()) {
                log_message('warning', 'Failed to send review status email: {debug}', [
                    'debug' => $email->printDebugger(['headers']),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            log_message('warning', 'Exception while sending review status email: {exception}', [
                'exception' => $e->getMessage(),
            ]);
            return false;
        }
    }

    protected function sendRevisionEmail(array $candidate, string $documentName, string $note): void
    {
        $this->sendReviewStatusEmail($candidate, $documentName, 'revision', $note);
    }
}
