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
        $occupations = $this->candidateOccupations(array_map(
            static fn (array $user): int => (int) $user['id'],
            $users
        ));
        $allDocuments = $db->table('candidate_documents')->get()->getResultArray();
        $documentsByCandidate = [];
        foreach ($allDocuments as $document) {
            $documentsByCandidate[(int) $document['candidate_id']][(int) $document['document_key']] = $document;
        }

        $candidates = [];
        $totalCompleteCandidates = 0;
        $totalCompleteUnverifiedCandidates = 0;
        foreach ($users as $user) {
            $occupation = $occupations[(int) $user['id']] ?? '';
            $catalog = CandidateDocumentCatalog::forPosition((string) ($user['applied_position'] ?? ''), $occupation);
            $applicableKeys = array_fill_keys(array_keys($catalog), true);
            $docs = array_intersect_key($documentsByCandidate[(int) $user['id']] ?? [], $applicableKeys);
            $uploaded = count($docs);
            $revisions = count(array_filter($docs, static fn ($doc) => $doc['review_status'] === 'revision'));
            $approved = count(array_filter($docs, static fn ($doc) => $doc['review_status'] === 'approved'));
            $pending = count(array_filter($docs, static fn ($doc) => $doc['review_status'] === 'pending'));
            $isComplete = $uploaded === count($catalog);
            $isCompleteSuitable = $isComplete && $approved === count($catalog);
            $isCompleteUnsuitable = $isComplete && $revisions > 0;
            $isCompleteUnverified = $isComplete && $pending > 0;
            $totalCompleteCandidates += $isComplete ? 1 : 0;
            $totalCompleteUnverifiedCandidates += $isCompleteUnverified ? 1 : 0;
            $candidates[] = [
                'id' => (int) $user['id'],
                'nik' => $user['nik'],
                'fullname' => $user['fullname'],
                'email' => $user['email'],
                'position' => (string) ($user['applied_position'] ?? ''),
                'occupation' => $occupation,
                'created_at' => $user['created_at'],
                'uploaded_count' => $uploaded,
                'document_total' => count($catalog),
                'progress' => count($catalog) ? (int) round(($uploaded / count($catalog)) * 100) : 0,
                'revision_count' => $revisions,
                'is_complete_suitable' => $isCompleteSuitable,
                'is_complete_unsuitable' => $isCompleteUnsuitable,
                'is_complete_unverified' => $isCompleteUnverified,
                'is_complete' => $isComplete,
            ];
        }

        $filterStatuses = ['all', 'complete', 'incomplete', 'complete_revision', 'complete_approved'];
        $filterStatus = (string) $this->request->getGet('filter_status');
        if (! in_array($filterStatus, $filterStatuses, true)) {
            $filterStatus = 'all';
        }
        $filterSearch = trim((string) $this->request->getGet('filter_search'));
        $filterPosition = (string) $this->request->getGet('filter_position');
        $candidatePositions = array_values(array_unique(array_filter(array_column($candidates, 'position'))));
        if ($filterPosition !== 'all' && ! in_array($filterPosition, $candidatePositions, true)) {
            $filterPosition = 'all';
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
        $documentTotal = $selected
            ? count(CandidateDocumentCatalog::forPosition($selected['position'], $selected['occupation']))
            : count(CandidateDocumentCatalog::all());
        if ($selected) {
            $displayNumber = 0;
            foreach (CandidateDocumentCatalog::forPosition($selected['position'], $selected['occupation']) as $key => $definition) {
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
            'filters' => [
                'status' => $filterStatus,
                'search' => $filterSearch,
                'position' => $filterPosition ?: 'all',
            ],
            'totals' => [
                'candidates' => count($candidates),
                'complete_candidates' => $totalCompleteCandidates,
                'complete_unverified_candidates' => $totalCompleteUnverifiedCandidates,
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
        $filterStatuses = ['all', 'complete', 'incomplete', 'complete_revision', 'complete_approved'];
        $filterStatus = (string) $this->request->getPost('filter_status');
        if (! in_array($filterStatus, $filterStatuses, true)) {
            $filterStatus = 'all';
        }
        $filterSearch = trim((string) $this->request->getPost('filter_search'));
        $filterPosition = trim((string) $this->request->getPost('filter_position'));
        $returnQuery = http_build_query([
            'candidate' => $candidateId,
            'filter_status' => $filterStatus,
            'filter_search' => $filterSearch,
            'filter_position' => $filterPosition ?: 'all',
        ]);
        $returnUrl = '/admin?' . $returnQuery . '#review-document-' . $documentKey;
        $db = db_connect();
        $candidate = $db->table('portal_users')
            ->where('id', $candidateId)
            ->where('role', 'candidate')
            ->get()->getRowArray();
        $occupation = $candidate
            ? ($this->candidateOccupations([$candidateId])[$candidateId] ?? '')
            : '';
        $catalog = $candidate
            ? CandidateDocumentCatalog::forPosition((string) ($candidate['applied_position'] ?? ''), $occupation)
            : [];

        if (! isset($catalog[$documentKey]) || ! in_array($action, ['approved', 'revision'], true)
            || ($action === 'revision' && $note === '')) {
            session()->setFlashdata('error', 'Keputusan review tidak valid. Dokumen berstatus Tidak sesuai wajib disertai catatan.');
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

        if ($candidate && $action === 'approved') {
            $this->sendReviewStatusEmail($candidate, $catalog[$documentKey]['name'], $action);
        }

        session()->setFlashdata('success', 'Hasil review dokumen berhasil disimpan.');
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

    public function downloadCandidateDocuments(int $candidateId)
    {
        if (! $this->requireAdmin()) {
            return redirect()->to('/login');
        }

        $db = db_connect();
        $candidate = $db->table('portal_users')
            ->where('id', $candidateId)
            ->where('role', 'candidate')
            ->get()->getRowArray();
        if (! $candidate) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $occupation = $this->candidateOccupations([$candidateId])[$candidateId] ?? '';
        $definitions = CandidateDocumentCatalog::forPosition((string) ($candidate['applied_position'] ?? ''), $occupation);
        $records = $db->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->get()->getResultArray();
        $recordsByKey = [];
        foreach ($records as $record) {
            $recordsByKey[(int) $record['document_key']] = $record;
        }

        $temporaryPath = tempnam(sys_get_temp_dir(), 'rri-documents-');
        if ($temporaryPath === false) {
            throw new \RuntimeException('Unable to create a temporary document archive.');
        }
        $archivePath = $temporaryPath . '.zip';

        try {
            if (! unlink($temporaryPath)) {
                throw new \RuntimeException('Unable to prepare a temporary document archive.');
            }

            $archive = new \PharData($archivePath, 0, null, \Phar::ZIP);
            $displayNumber = 0;
            $addedFiles = 0;
            foreach ($definitions as $documentKey => $definition) {
                $displayNumber++;
                $record = $recordsByKey[$documentKey] ?? null;
                if ($record === null) {
                    continue;
                }

                $storedFilename = basename((string) $record['stored_filename']);
                $filePath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate' . DIRECTORY_SEPARATOR
                    . $candidateId . DIRECTORY_SEPARATOR . $storedFilename;
                if (! is_file($filePath)) {
                    log_message('error', 'Unable to find candidate document for bulk download: {path}', ['path' => $filePath]);
                    throw new \RuntimeException('A stored candidate document is missing.');
                }

                $extension = strtolower(pathinfo($storedFilename, PATHINFO_EXTENSION));
                $allowedExtensions = $definition['extensions'] ?? ['pdf'];
                if (! in_array($extension, $allowedExtensions, true)) {
                    log_message('error', 'Invalid candidate document extension in bulk download: {path}', ['path' => $filePath]);
                    throw new \RuntimeException('A stored candidate document has an invalid file extension.');
                }

                $safeDocumentName = str_replace(['/', '\\', ':', '*', '?', '"', '<', '>', '|'], '-', $definition['name']);
                $archive->addFile($filePath, $displayNumber . '. ' . $safeDocumentName . '.' . $extension);
                $addedFiles++;
            }
            unset($archive);

            if ($addedFiles === 0) {
                session()->setFlashdata('error', 'Kandidat ini belum mengunggah dokumen.');
                return redirect()->to('/admin?candidate=' . $candidateId);
            }

            $archiveContents = file_get_contents($archivePath);
            if ($archiveContents === false) {
                log_message('error', 'Unable to read candidate document archive: {path}', ['path' => $archivePath]);
                throw new \RuntimeException('Unable to read the candidate document archive.');
            }

            return $this->response->download('dokumen-kandidat-' . $candidateId . '.zip', $archiveContents, true);
        } finally {
            unset($archive);
            foreach ([$temporaryPath, $archivePath] as $path) {
                if (is_file($path) && ! unlink($path)) {
                    log_message('error', 'Unable to remove temporary candidate document archive: {path}', ['path' => $path]);
                }
            }
        }
    }

    protected function requireAdmin(): bool
    {
        if (session()->get('role') !== 'admin' || ! session()->get('user_id')) {
            session()->setFlashdata('error', 'Silakan masuk menggunakan akun admin.');
            return false;
        }

        return true;
    }

    protected function sendReviewStatusEmail(array $candidate, string $documentName, string $action): bool
    {
        if ($action !== 'approved') {
            return false;
        }

        try {
            $recipientEmail = trim((string) ($candidate['email'] ?? ''));
            if ($recipientEmail === '') {
                return false;
            }

            $email = Services::email();
            $emailConfig = config('Email');
            $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
            $email->setTo($recipientEmail);

            $email->setSubject('Konfirmasi dokumen seleksi LPP RRI');
            $message = "Yth. " . $candidate['fullname'] . ",\n\n"
                . "Dokumen \"" . $documentName . "\" telah tercatat dalam berkas pendaftaran Anda.\n\n"
                . "Salam hangat,\nPanitia Seleksi LPP RRI";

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

}
