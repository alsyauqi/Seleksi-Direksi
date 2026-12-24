<?php

namespace App\Controllers;

use App\Libraries\CandidateDocumentCatalog;
use App\Libraries\CandidateDrhPdfGenerator;
use App\Libraries\CandidatePosition;
use App\Libraries\CandidateRegistrationPdfGenerator;
use CodeIgniter\Config\Services;

class Candidate extends BaseController
{
    public function index()
    {
        if (! $this->requireCandidate()) {
            return $this->redirectGuestToHome();
        }
        if (! $this->hasCandidatePosition()) {
            return redirect()->to('/candidate/position');
        }

        $applicationPosition = (string) session()->get('applied_position');
        $candidateId = (int) session()->get('user_id');
        $occupation = $this->candidateOccupations([$candidateId])[$candidateId] ?? '';
        $documents = $this->buildDocumentList($applicationPosition, $occupation);
        $birthPlaceRegions = $this->birthPlaceRegions();
        $profile = db_connect()->table('candidate_profile_data')
            ->where('candidate_id', (int) session()->get('user_id'))
            ->get()->getRowArray();
        $drhData = [];
        $drhSavedAt = null;
        if ($profile) {
            $decodedProfile = json_decode($profile['drh_data'], true);
            $drhData = is_array($decodedProfile) ? $decodedProfile : [];
            $drhSavedAt = $profile['updated_at'];
        }
        $drhData = $this->migrateBirthPlaceData($drhData, $birthPlaceRegions);
        $candidatePhoto = null;
        foreach ($documents as $doc) {
            if ((int) $doc['id'] === 3) {
                $candidatePhoto = $doc;
                break;
            }
        }
        return view('candidate/dashboard', [
            'documents' => $documents,
            'candidatePhoto' => $candidatePhoto,
            'drhData' => $drhData,
            'drhSavedAt' => $drhSavedAt,
            'drhSchema' => $this->drhSchema(
                CandidatePosition::requiresNip($applicationPosition),
                $this->isSpouseOptionalStatus((string) ($drhData['personal']['marital_status'] ?? ''))
            ),
            'nipRequired' => CandidatePosition::requiresNip($applicationPosition),
            'birthPlaceRegions' => $birthPlaceRegions,
            'candidate' => [
                'name' => session()->get('fullname'),
                'email' => session()->get('email'),
                'position' => $applicationPosition,
            ],
        ]);
    }

    public function selectPosition()
    {
        if (! $this->requireCandidate()) {
            return $this->redirectGuestToHome();
        }

        $candidateId = (int) session()->get('user_id');
        $hasPosition = $this->hasCandidatePosition();
        $registrationRecord = db_connect()->table('candidate_registration_forms')
            ->where('candidate_id', $candidateId)
            ->get()->getRowArray();
        $registrationData = $registrationRecord ? json_decode($registrationRecord['form_data'], true) : null;
        if (! is_array($registrationData)) {
            $profile = db_connect()->table('candidate_profile_data')
                ->where('candidate_id', $candidateId)
                ->get()->getRowArray();
            $drhData = $profile ? json_decode($profile['drh_data'], true) : [];
            $registrationData = $this->registrationFormDefaults(is_array($drhData) ? $drhData : []);
        }

        return view('candidate/select_position', [
            'positions' => CandidatePosition::all(),
            'appliedPosition' => $hasPosition ? (string) session()->get('applied_position') : '',
            'isEdit' => $hasPosition,
            'registrationData' => $registrationData,
            'registrationSavedAt' => $registrationRecord['updated_at'] ?? null,
            'registrationSchema' => $this->registrationFormSchema(),
        ]);
    }

    public function savePosition()
    {
        if (! $this->requireCandidate()) {
            return $this->redirectGuestToHome();
        }

        $candidateId = (int) session()->get('user_id');
        $hadPosition = $this->hasCandidatePosition();
        $position = $hadPosition
            ? (string) session()->get('applied_position')
            : trim((string) $this->request->getPost('applied_position'));
        if (! CandidatePosition::isValid($position)) {
            session()->setFlashdata('error', 'Pilih jabatan yang tersedia untuk melanjutkan.');
            return redirect()->to('/candidate/position')->withInput();
        }

        $submitted = $this->request->getPost('registration');
        [$clean, $error] = $this->validateRegistrationForm(is_array($submitted) ? $submitted : []);
        if ($error !== null) {
            session()->setFlashdata('error', $error);
            return redirect()->to('/candidate/position')->withInput();
        }

        $now = date('Y-m-d H:i:s');
        $clean['position'] = $position;
        $clean['signed_at'] = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
        $record = [
            'candidate_id' => $candidateId,
            'form_data' => json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => $now,
        ];

        $db = db_connect();
        try {
            $db->transException(true)->transStart();
            if (! $hadPosition) {
                $db->table('portal_users')
                    ->where('id', $candidateId)
                    ->where('role', 'candidate')
                    ->update(['applied_position' => $position, 'updated_at' => $now]);
            }
            $existing = $db->table('candidate_registration_forms')
                ->where('candidate_id', $candidateId)
                ->countAllResults();
            if ($existing) {
                $db->table('candidate_registration_forms')->where('candidate_id', $candidateId)->update($record);
            } else {
                $db->table('candidate_registration_forms')->insert($record);
            }
            $db->transComplete();
        } catch (\Throwable $e) {
            log_message('error', 'Unable to save candidate registration: {exception}', ['exception' => $e->getMessage()]);
            session()->setFlashdata('error', 'Data pendaftaran gagal disimpan. Silakan coba kembali.');
            return redirect()->to('/candidate/position')->withInput();
        }

        session()->set('applied_position', $position);

        try {
            $this->saveGeneratedDocument(
                $candidateId,
                CandidateDocumentCatalog::REGISTRATION_FORM_DOCUMENT_KEY,
                'Form Pendaftaran Terisi Otomatis.pdf',
                static fn (string $path) => (new CandidateRegistrationPdfGenerator())->generate($clean, $path)
            );
        } catch (\Throwable $e) {
            log_message('error', 'Unable to generate candidate registration form PDF: {exception}', ['exception' => $e->getMessage()]);
            session()->setFlashdata('error', 'Data pendaftaran tersimpan, tetapi PDF Form Pendaftaran gagal dibuat. Buka kembali Form Pendaftaran lalu simpan ulang.');
            return redirect()->to('/candidate#required');
        }

        session()->setFlashdata('success', $hadPosition
            ? 'Form Pendaftaran berhasil diperbarui. PDF Form Pendaftaran terbaru telah dibuat.'
            : 'Pendaftaran berhasil disimpan. PDF Form Pendaftaran terisi otomatis telah dibuat.');

        return redirect()->to($hadPosition ? '/candidate#required' : '/candidate');
    }

    public function documents()
    {
        if (! $this->requireCandidate()) {
            return $this->redirectGuestToHome();
        }
        if (! $this->hasCandidatePosition()) {
            return redirect()->to('/candidate/position');
        }

        $candidateId = (int) session()->get('user_id');
        $occupation = $this->candidateOccupations([$candidateId])[$candidateId] ?? '';
        $documents = $this->buildDocumentList((string) session()->get('applied_position'), $occupation);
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
            return $this->redirectGuestToHome();
        }
        if (! $this->hasCandidatePosition()) {
            return redirect()->to('/candidate/position');
        }

        $candidateId = (int) session()->get('user_id');
        $returnTab = $this->request->getPost('return_tab') === 'required' ? 'required' : 'personal';
        $files = $this->request->getFiles()['documents'] ?? [];
        $uploadedFiles = [];
        $errors = [];
        $targetDir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate' . DIRECTORY_SEPARATOR . $candidateId;
        $db = db_connect();
        $storedDocumentKeys = $db->table('candidate_documents')
            ->select('document_key')
            ->where('candidate_id', $candidateId)
            ->get()->getResultArray();
        $storedDocumentKeys = array_fill_keys(
            array_map(static fn (array $row): int => (int) $row['document_key'], $storedDocumentKeys),
            true
        );
        $missingDocuments = [];
        $occupation = $this->candidateOccupations([$candidateId])[$candidateId] ?? '';
        $documentDefinitions = CandidateDocumentCatalog::forPosition(
            (string) session()->get('applied_position'),
            $occupation
        );
        foreach ($documentDefinitions as $documentKey => $definition) {
            $file = $files[$documentKey] ?? null;
            if (! isset($storedDocumentKeys[$documentKey])
                && ($file === null || $file->getError() !== UPLOAD_ERR_OK)) {
                $missingDocuments[] = $definition['name'];
            }
        }
        if ($missingDocuments !== []) {
            session()->setFlashdata(
                'error',
                'Lengkapi semua dokumen sebelum menyimpan. Berkas yang belum diunggah: ' . implode(', ', $missingDocuments) . '.'
            );
            return redirect()->to('/candidate#required');
        }

        if (! is_dir($targetDir) && ! mkdir($targetDir, 0750, true) && ! is_dir($targetDir)) {
            log_message('error', 'Unable to create candidate upload directory for candidate {candidateId}.', ['candidateId' => $candidateId]);
            session()->setFlashdata('error', 'Penyimpanan dokumen sedang bermasalah. Silakan coba lagi nanti.');
            return redirect()->to('/candidate#' . $returnTab);
        }

        foreach ($documentDefinitions as $documentKey => $definition) {
            $file = $files[$documentKey] ?? null;
            if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $extension = strtolower($file->getClientExtension());
            $allowedExtensions = $definition['extensions'] ?? ['pdf'];
            $maximumBytes = $definition['max_size_mb'] * 1024 * 1024;
            if (! $file->isValid() || $file->hasMoved() || $file->getSize() > $maximumBytes
                || ! in_array($extension, $allowedExtensions, true)) {
                $allowedText = implode(', ', array_map('strtoupper', $allowedExtensions));
                $errors[] = $definition['name'] . ': file tidak valid (format yang diizinkan ' . $allowedText
                    . '; maksimum ' . $definition['max_size_mb'] . ' MB).';
                continue;
            }

            // Validate MIME type against allowed extensions to prevent file injection
            $mimeToExtMap = [
                'application/pdf' => ['pdf'],
                'image/jpeg' => ['jpg', 'jpeg'],
                'image/png' => ['png'],
            ];
            $clientMime = strtolower($file->getMimeType());
            $expectedExts = $mimeToExtMap[$clientMime] ?? [];
            if ($expectedExts === [] || ! array_intersect($expectedExts, $allowedExtensions)) {
                $errors[] = $definition['name'] . ': tipe file tidak sesuai dengan ekstensi. File berbahaya ditolak.';
                continue;
            }

            // Generate unique filename with collision resistance
            $storedFilename = bin2hex(random_bytes(16)) . '_' . time() . '.' . $extension;
            if (! $file->move($targetDir, $storedFilename)) {
                $errors[] = $definition['name'] . ': file gagal disimpan.';
                continue;
            }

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

            // Clean up old file only after new file is successfully saved to DB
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
            $allDocuments = $this->buildDocumentList((string) session()->get('applied_position'), $occupation);
            $emailSent = $this->sendUploadThankYouEmail($uploadedFiles, $allDocuments);
            $successMessage = count($uploadedFiles) . ' dokumen berhasil diunggah.';
            if ($emailSent) {
                $successMessage .= ' Ringkasan dokumen yang telah disubmit telah dikirim ke email Anda.';
            }
            session()->setFlashdata('success', $successMessage);
        }

        if ($errors !== []) {
            session()->setFlashdata('error', implode(' ', $errors));
        } elseif ($uploadedFiles === []) {
            session()->setFlashdata('error', 'Pilih setidaknya satu dokumen untuk diunggah.');
        }

        return redirect()->to('/candidate#' . $returnTab);
    }

    public function saveDrh()
    {
        if (! $this->requireCandidate()) {
            return $this->redirectGuestToHome();
        }
        if (! $this->hasCandidatePosition()) {
            return redirect()->to('/candidate/position');
        }

        $candidateId = (int) session()->get('user_id');
        $applicationPosition = (string) session()->get('applied_position');
        $submitted = $this->request->getPost('drh');
        if (! is_array($submitted)) {
            session()->setFlashdata('error', 'Data DRH tidak valid.');
            return redirect()->to('/candidate#drh');
        }

        if (! isset($submitted['personal']) || ! is_array($submitted['personal'])) {
            $submitted['personal'] = [];
        }
        $submitted['personal']['position'] = $applicationPosition;

        $schema = $this->drhSchema(
            CandidatePosition::requiresNip($applicationPosition),
            $this->isSpouseOptionalStatus((string) ($submitted['personal']['marital_status'] ?? ''))
        );
        $birthPlaceRegions = $this->birthPlaceRegions();
        $provincesByName = [];
        foreach ($birthPlaceRegions['provinces'] as $province) {
            $provincesByName[$province['name']] = $province;
        }
        $clean = [];
        $firstMissing = null;
        foreach ($schema as $sectionKey => $section) {
            $input = $submitted[$sectionKey] ?? [];
            if (! is_array($input)) {
                $input = [];
            }

            if (! empty($section['repeater'])) {
                $clean[$sectionKey] = [];
                $hasData = false;
                foreach (array_slice($input, 0, 40, true) as $row) {
                    if (! is_array($row)) {
                        continue;
                    }
                    $cleanRow = [];
                    foreach ($section['fields'] as $field) {
                        $value = $row[$field['key']] ?? '';
                        $cleanRow[$field['key']] = is_scalar($value)
                            ? mb_substr(trim((string) $value), 0, 2000)
                            : '';
                    }

                    if (implode('', $cleanRow) === '') {
                        continue;
                    }

                    $hasData = true;
                    foreach ($section['fields'] as $field) {
                        $fieldRequired = empty($section['optional']) && ($field['required'] ?? true);
                        if ($fieldRequired && $cleanRow[$field['key']] === '' && $firstMissing === null) {
                            $tabKey = in_array($sectionKey, ['spouse', 'children'], true) ? 'family' : $sectionKey;
                            $firstMissing = [
                                'tab' => $tabKey,
                                'message' => $field['label'] . ' pada ' . $section['title'] . ' wajib diisi.',
                            ];
                        }
                    }
                    $clean[$sectionKey][] = $cleanRow;
                }
                if (empty($section['optional']) && ! $hasData && $firstMissing === null) {
                    $tabKey = in_array($sectionKey, ['spouse', 'children'], true) ? 'family' : $sectionKey;
                    $firstMissing = [
                        'tab' => $tabKey,
                        'message' => $section['title'] . ' wajib diisi. Tambahkan minimal satu baris data.',
                    ];
                }
            } else {
                $clean[$sectionKey] = [];
                foreach ($section['fields'] as $field) {
                    $value = $input[$field['key']] ?? '';
                    $clean[$sectionKey][$field['key']] = $sectionKey === 'personal' && $field['key'] === 'age'
                        ? $this->ageFromBirthDate((string) ($clean[$sectionKey]['birth_date'] ?? ''))
                        : (is_scalar($value) ? mb_substr(trim((string) $value), 0, 2000) : '');
                    $fieldRequired = empty($section['optional']) && ($field['required'] ?? true);
                    if ($fieldRequired && $clean[$sectionKey][$field['key']] === '' && $firstMissing === null) {
                        $tabKey = in_array($sectionKey, ['spouse', 'children'], true) ? 'family' : $sectionKey;
                        $firstMissing = [
                            'tab' => $tabKey,
                            'message' => $field['label'] . ' pada ' . $section['title'] . ' wajib diisi.',
                        ];
                    }
                }
            }
        }

        foreach (['personal', 'spouse'] as $sectionKey) {
            $locationError = null;
            $provinceValue = $clean[$sectionKey]['birth_province'] ?? '';
            $cityValue = $clean[$sectionKey]['birth_city'] ?? '';
            $submittedSection = $submitted[$sectionKey] ?? [];
            $submittedSection = is_array($submittedSection) ? $submittedSection : [];
            if ($provinceValue === 'other') {
                $otherProvince = $submittedSection['birth_province_other'] ?? '';
                $otherProvince = is_scalar($otherProvince) ? mb_substr(trim((string) $otherProvince), 0, 2000) : '';
                if ($otherProvince === '') {
                    $locationError = 'Nama provinsi lainnya wajib diisi.';
                } elseif ($cityValue === 'other') {
                    $otherCity = $submittedSection['birth_city_other'] ?? '';
                    $otherCity = is_scalar($otherCity) ? mb_substr(trim((string) $otherCity), 0, 2000) : '';
                    if ($otherCity === '') {
                        $locationError = 'Nama kota/tempat lahir lainnya wajib diisi.';
                    } else {
                        $clean[$sectionKey]['birth_province'] = $otherProvince;
                        $clean[$sectionKey]['birth_city'] = $otherCity;
                    }
                } elseif ($cityValue !== '') {
                    $locationError = 'Kota/kabupaten tidak sesuai dengan provinsi yang dipilih.';
                }
            } elseif ($provinceValue !== '' && $cityValue !== '') {
                $province = $provincesByName[$provinceValue] ?? null;
                if ($province === null) {
                    $locationError = 'Provinsi tempat lahir tidak valid.';
                } elseif ($cityValue === 'other') {
                    $otherCity = $submittedSection['birth_city_other'] ?? '';
                    $otherCity = is_scalar($otherCity) ? mb_substr(trim((string) $otherCity), 0, 2000) : '';
                    if ($otherCity === '') {
                        $locationError = 'Nama kota/tempat lahir lainnya wajib diisi.';
                    } else {
                        $clean[$sectionKey]['birth_city'] = $otherCity;
                    }
                } else {
                    $selectedCity = null;
                    foreach ($province['cities'] as $city) {
                        if ($city['code'] === $cityValue || $city['name'] === $cityValue) {
                            $selectedCity = $city;
                            break;
                        }
                    }
                    if ($selectedCity === null) {
                        $locationError = 'Kota/kabupaten tidak sesuai dengan provinsi yang dipilih.';
                    } else {
                        $clean[$sectionKey]['birth_city'] = $selectedCity['name'];
                    }
                }
            }

            if ($locationError !== null && $firstMissing === null) {
                $firstMissing = [
                    'tab' => $sectionKey === 'spouse' ? 'family' : 'personal',
                    'message' => $locationError,
                ];
            }
        }

        if ($firstMissing !== null) {
            session()->setFlashdata('error', $firstMissing['message']);
            return redirect()->to('/candidate#drh-' . $firstMissing['tab'])->withInput();
        }

        $db = db_connect();
        $record = [
            'candidate_id' => $candidateId,
            'drh_data' => json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $existing = $db->table('candidate_profile_data')
            ->where('candidate_id', $candidateId)
            ->get()->getRowArray();

        try {
            $saved = $existing
                ? $db->table('candidate_profile_data')->where('candidate_id', $candidateId)->update($record)
                : $db->table('candidate_profile_data')->insert($record);
            if (! $saved) {
                throw new \RuntimeException('Database rejected DRH data.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Unable to save candidate DRH data: {exception}', ['exception' => $e->getMessage()]);
            session()->setFlashdata('error', 'Data DRH gagal disimpan. Silakan coba kembali.');
            return redirect()->to('/candidate#drh');
        }

        $photoFile = $this->request->getFile('pas_foto')
            ?? $this->request->getFile('photo');
        if ($photoFile !== null && $photoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            $this->storeCandidatePhoto($candidateId, $photoFile);
        }

        $photoPath = $this->getCandidatePhotoPath($candidateId);

        try {
            $this->saveGeneratedDocument(
                $candidateId,
                CandidateDocumentCatalog::DRH_DOCUMENT_KEY,
                'Daftar Riwayat Hidup Terisi Otomatis.pdf',
                static fn (string $path) => (new CandidateDrhPdfGenerator())->generate($clean, $path, $photoPath)
            );
        } catch (\Throwable $e) {
            log_message('error', 'Unable to generate candidate DRH PDF: {exception}', ['exception' => $e->getMessage()]);
            session()->setFlashdata('error', 'Data DRH tersimpan, tetapi PDF Daftar Riwayat Hidup gagal dibuat. Silakan simpan kembali atau hubungi admin.');
            return redirect()->to('/candidate#drh-personal');
        }

        session()->setFlashdata('success', 'Data DRH berhasil disimpan dan Dokumen Daftar Riwayat Hidup terisi otomatis pada Dokumen Wajib.');
        return redirect()->to('/candidate#drh-personal');
    }

    public function saveDrhDraft()
    {
        if (! $this->requireCandidate()) {
            return $this->response->setStatusCode(401)->setJSON(['message' => 'Sesi berakhir. Silakan masuk kembali.']);
        }
        if (! $this->hasCandidatePosition()) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Pilih jabatan sebelum menyimpan draf.']);
        }

        $submitted = $this->request->getPost('drh');
        if (! is_array($submitted)) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Data draf tidak valid. Muat ulang halaman dan coba kembali.']);
        }

        $applicationPosition = (string) session()->get('applied_position');
        $schema = $this->drhSchema(CandidatePosition::requiresNip($applicationPosition));
        $clean = [];
        foreach ($schema as $sectionKey => $section) {
            $input = $submitted[$sectionKey] ?? [];
            if (! is_array($input)) {
                $input = [];
            }

            if (! empty($section['repeater'])) {
                $clean[$sectionKey] = [];
                foreach (array_slice($input, 0, 40, true) as $row) {
                    if (! is_array($row)) {
                        continue;
                    }

                    $cleanRow = [];
                    foreach ($section['fields'] as $field) {
                        $value = $row[$field['key']] ?? '';
                        $cleanRow[$field['key']] = is_scalar($value)
                            ? mb_substr(trim((string) $value), 0, 2000)
                            : '';
                    }
                    if (implode('', $cleanRow) !== '') {
                        $clean[$sectionKey][] = $cleanRow;
                    }
                }
                continue;
            }

            $clean[$sectionKey] = [];
            foreach ($section['fields'] as $field) {
                $value = $input[$field['key']] ?? '';
                $clean[$sectionKey][$field['key']] = $sectionKey === 'personal' && $field['key'] === 'age'
                    ? $this->ageFromBirthDate((string) ($clean[$sectionKey]['birth_date'] ?? ''))
                    : (is_scalar($value) ? mb_substr(trim((string) $value), 0, 2000) : '');
            }
            if (in_array($sectionKey, ['personal', 'spouse'], true)) {
                $otherProvince = $input['birth_province_other'] ?? '';
                $clean[$sectionKey]['birth_province_other'] = is_scalar($otherProvince)
                    ? mb_substr(trim((string) $otherProvince), 0, 2000)
                    : '';
                $otherCity = $input['birth_city_other'] ?? '';
                $clean[$sectionKey]['birth_city_other'] = is_scalar($otherCity)
                    ? mb_substr(trim((string) $otherCity), 0, 2000)
                    : '';
            }
        }
        $clean['personal']['position'] = $applicationPosition;

        $candidateId = (int) session()->get('user_id');
        $db = db_connect();
        try {
            $record = [
                'candidate_id' => $candidateId,
                'drh_data' => json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
            $existing = $db->table('candidate_profile_data')
                ->where('candidate_id', $candidateId)
                ->get()->getRowArray();
            $saved = $existing
                ? $db->table('candidate_profile_data')->where('candidate_id', $candidateId)->update($record)
                : $db->table('candidate_profile_data')->insert($record);
            if (! $saved) {
                throw new \RuntimeException('Database rejected candidate DRH draft.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Unable to save candidate DRH draft: {exception}', ['exception' => $e->getMessage()]);
            return $this->response->setStatusCode(500)->setJSON(['message' => 'Draf gagal disimpan. Periksa koneksi, lalu coba kembali.']);
        }

        return $this->response->setJSON([
            'message' => 'Draf tersimpan.',
            'saved_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function viewUploadedDocument(int $documentKey)
    {
        if (! $this->requireCandidate()) {
            return $this->redirectGuestToHome();
        }
        if (! $this->hasCandidatePosition()) {
            return redirect()->to('/candidate/position');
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

    public function downloadDrhPdf()
    {
        return $this->downloadGeneratedDocument(CandidateDocumentCatalog::DRH_DOCUMENT_KEY);
    }

    public function downloadRegistrationFormPdf()
    {
        return $this->downloadGeneratedDocument(CandidateDocumentCatalog::REGISTRATION_FORM_DOCUMENT_KEY);
    }

    protected function downloadGeneratedDocument(int $documentKey)
    {
        if (! $this->requireCandidate()) {
            return $this->redirectGuestToHome();
        }
        if (! $this->hasCandidatePosition()) {
            return redirect()->to('/candidate/position');
        }

        $candidateId = (int) session()->get('user_id');
        $document = db_connect()->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->where('document_key', $documentKey)
            ->get()->getRowArray();
        if (! $document) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->streamDocument($candidateId, $document['stored_filename'], true);
    }

    protected function buildDocumentList(string $position, string $occupation): array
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
        $displayNumber = 0;
        foreach (CandidateDocumentCatalog::forPosition($position, $occupation) as $documentKey => $definition) {
            $displayNumber++;
            $upload = $stored[$documentKey] ?? null;
            $generatedDownloads = [
                CandidateDocumentCatalog::DRH_DOCUMENT_KEY => ['Daftar Riwayat Hidup Terisi', 'candidate/download-drh'],
            ];
            $generatedDownload = $generatedDownloads[$documentKey] ?? null;
            $isGenerated = $generatedDownload !== null
                && str_starts_with((string) ($upload['original_name'] ?? ''), $generatedDownload[0]);
            $documents[] = [
                'id' => $documentKey,
                'display_number' => $displayNumber,
                'name' => $definition['name'],
                'display_name' => $definition['display_name'] ?? $definition['name'],
                'sub_items' => $definition['sub_items'] ?? [],
                'file' => $definition['file'],
                'download_url' => $isGenerated
                    ? base_url($generatedDownload[1])
                    : ($definition['file'] ? base_url(rawurlencode($definition['file'])) : null),
                'generated' => $isGenerated,
                'group' => $definition['group'],
                'max_size_mb' => $definition['max_size_mb'],
                'accept' => implode(',', array_map(
                    static fn (string $extension): string => '.' . $extension,
                    $definition['extensions'] ?? ['pdf']
                )),
                'extensions' => $definition['extensions'] ?? ['pdf'],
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

    protected function loadDrhData(int $candidateId): array
    {
        $record = db_connect()->table('candidate_profile_data')
            ->where('candidate_id', $candidateId)
            ->get()->getRowArray();
        if (! $record) {
            return [];
        }

        $decoded = json_decode($record['drh_data'], true);
        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param callable(string): void $generate Writes the PDF to the given path.
     */
    protected function saveGeneratedDocument(int $candidateId, int $documentKey, string $originalName, callable $generate): void
    {
        $targetDir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate' . DIRECTORY_SEPARATOR . $candidateId;
        if (! is_dir($targetDir) && ! mkdir($targetDir, 0750, true) && ! is_dir($targetDir)) {
            throw new \RuntimeException('Unable to create candidate PDF directory.');
        }

        $storedFilename = bin2hex(random_bytes(16)) . '.pdf';
        $newPath = $targetDir . DIRECTORY_SEPARATOR . $storedFilename;
        $temporaryPath = $targetDir . DIRECTORY_SEPARATOR . '.' . bin2hex(random_bytes(16)) . '.tmp.pdf';

        try {
            $generate($temporaryPath);
            if (! is_file($temporaryPath) || filesize($temporaryPath) === 0) {
                throw new \RuntimeException('Generated candidate PDF could not be stored.');
            }
            if (filesize($temporaryPath) > 2 * 1024 * 1024) {
                throw new \RuntimeException('Generated candidate PDF exceeds the 2 MB document limit.');
            }
            if (! rename($temporaryPath, $newPath)) {
                throw new \RuntimeException('Generated candidate PDF could not be stored.');
            }

            $db = db_connect();
            $existing = $db->table('candidate_documents')
                ->where('candidate_id', $candidateId)
                ->where('document_key', $documentKey)
                ->get()->getRowArray();
            $record = [
                'candidate_id' => $candidateId,
                'document_key' => $documentKey,
                'original_name' => $originalName,
                'stored_filename' => $storedFilename,
                'review_status' => 'pending',
                'review_note' => null,
                'uploaded_at' => date('Y-m-d H:i:s'),
                'reviewed_at' => null,
            ];

            try {
                $saved = $existing
                    ? $db->table('candidate_documents')->where('id', $existing['id'])->update($record)
                    : $db->table('candidate_documents')->insert($record);
                if (! $saved) {
                    throw new \RuntimeException('Database rejected generated PDF metadata.');
                }
            } catch (\Throwable $e) {
                if (is_file($newPath) && ! unlink($newPath)) {
                    log_message('error', 'Unable to clean up a failed generated PDF: {path}', ['path' => $newPath]);
                }
                throw $e;
            }

            if ($existing && ! empty($existing['stored_filename'])) {
                $oldPath = $targetDir . DIRECTORY_SEPARATOR . basename($existing['stored_filename']);
                if ($oldPath !== $newPath && is_file($oldPath) && ! unlink($oldPath)) {
                    log_message('error', 'Unable to remove replaced generated PDF: {path}', ['path' => $oldPath]);
                }
            }
        } finally {
            if (is_file($temporaryPath) && ! unlink($temporaryPath)) {
                log_message('error', 'Unable to clean up temporary generated PDF: {path}', ['path' => $temporaryPath]);
            }
        }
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

    protected function migrateBirthPlaceData(array $drhData, array $regions): array
    {
        foreach (['personal', 'spouse'] as $sectionKey) {
            $section = $drhData[$sectionKey] ?? null;
            if (! is_array($section) || ! empty($section['birth_city'])) {
                continue;
            }

            $legacyPlace = trim((string) ($section['birth_place'] ?? ''));
            if ($legacyPlace === '') {
                continue;
            }

            foreach ($regions['provinces'] as $province) {
                foreach ($province['cities'] as $city) {
                    $cityName = preg_replace('/^(Kabupaten|Kota)\\s+/u', '', $city['name']);
                    if (strcasecmp($cityName, $legacyPlace) === 0) {
                        $drhData[$sectionKey]['birth_province'] = $province['name'];
                        $drhData[$sectionKey]['birth_city'] = $city['name'];
                        continue 3;
                    }
                }
            }

            $drhData[$sectionKey]['birth_city'] = 'other';
            $drhData[$sectionKey]['birth_city_other'] = $legacyPlace;
        }

        return $drhData;
    }

    private function ageFromBirthDate(string $birthDate): string
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
        $errors = \DateTimeImmutable::getLastErrors();
        if ($date === false
            || $date->format('Y-m-d') !== $birthDate
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date > new \DateTimeImmutable('today')) {
            return '';
        }

        $age = $date->diff(new \DateTimeImmutable('today'));

        return sprintf('%d tahun %d bulan', $age->y, $age->m);
    }

    protected function isSpouseOptionalStatus(string $status): bool
    {
        return in_array(mb_strtolower(trim($status)), ['belum kawin', 'janda', 'duda'], true);
    }

    protected function drhSchema(bool $nipRequired = false, bool $spouseOptional = false): array
    {
        return [
            'personal' => [
                'title' => 'A. Data Pribadi Pelamar',
                'fields' => [
                    ['key' => 'full_name', 'label' => 'Nama Lengkap', 'type' => 'text'],
                    ['key' => 'nip', 'label' => 'NIP', 'type' => 'text', 'required' => $nipRequired],
                    ['key' => 'birth_province', 'label' => 'Provinsi Tempat Lahir', 'type' => 'province'],
                    ['key' => 'birth_city', 'label' => 'Kabupaten/Kota Tempat Lahir', 'type' => 'city'],
                    ['key' => 'birth_date', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['key' => 'age', 'label' => 'Umur', 'type' => 'text'],
                    ['key' => 'gender', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['laki-laki', 'perempuan']],
                    ['key' => 'religion', 'label' => 'Agama', 'type' => 'text'],
                    ['key' => 'marital_status', 'label' => 'Status Perkawinan', 'type' => 'select', 'options' => ['Belum kawin', 'Kawin', 'Janda', 'Duda']],
                    ['key' => 'position', 'label' => 'Jabatan', 'type' => 'text'],
                    ['key' => 'organization', 'label' => 'Organisasi', 'type' => 'text'],
                    ['key' => 'home_address', 'label' => 'Alamat Rumah', 'type' => 'textarea'],
                    ['key' => 'home_phone', 'label' => 'Nomor Telepon Rumah', 'type' => 'tel'],
                    ['key' => 'mobile_phone', 'label' => 'Nomor HP yang terhubung dengan WhatsApp', 'type' => 'tel'],
                    ['key' => 'home_fax', 'label' => 'Nomor Fax Rumah', 'type' => 'tel', 'required' => false],
                    ['key' => 'personal_email', 'label' => 'E-mail Pribadi', 'type' => 'email'],
                    ['key' => 'office_address', 'label' => 'Alamat Kantor', 'type' => 'textarea'],
                    ['key' => 'office_phone', 'label' => 'Nomor Telepon Kantor', 'type' => 'tel'],
                    ['key' => 'office_fax', 'label' => 'Nomor Fax Kantor', 'type' => 'tel', 'required' => false],
                    ['key' => 'office_email', 'label' => 'E-mail Kantor', 'type' => 'email'],
                ],
            ],
            'spouse' => [
                'title' => 'B. Keterangan Keluarga - Istri/Suami',
                'optional' => $spouseOptional,
                'fields' => [
                    ['key' => 'name', 'label' => 'Nama Lengkap', 'type' => 'text'],
                    ['key' => 'birth_province', 'label' => 'Provinsi Tempat Lahir', 'type' => 'province'],
                    ['key' => 'birth_city', 'label' => 'Kabupaten/Kota Tempat Lahir', 'type' => 'city'],
                    ['key' => 'birth_date', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['key' => 'occupation', 'label' => 'Pekerjaan', 'type' => 'text'],
                ],
            ],
            'children' => [
                'title' => 'B. Daftar Anak',
                'optional' => true,
                'repeater' => true,
                'fields' => [
                    ['key' => 'name', 'label' => 'Nama', 'type' => 'text'],
                    ['key' => 'birth_date', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['key' => 'gender', 'label' => 'L/P', 'type' => 'text'],
                    ['key' => 'status', 'label' => 'Status Anak', 'type' => 'text'],
                ],
            ],
            'education' => [
                'title' => 'C. Riwayat Pendidikan Formal',
                'repeater' => true,
                'fields' => [
                    ['key' => 'level', 'label' => 'Jenjang Pendidikan', 'type' => 'text'],
                    ['key' => 'major', 'label' => 'Jurusan', 'type' => 'text'],
                    ['key' => 'institution', 'label' => 'Nama Sekolah/Perguruan Tinggi', 'type' => 'text'],
                    ['key' => 'entry_year', 'label' => 'Tahun Masuk', 'type' => 'number'],
                    ['key' => 'graduation_year', 'label' => 'Tahun Lulus', 'type' => 'number'],
                ],
            ],
            'training' => [
                'title' => 'D. Pendidikan dan Pelatihan',
                'repeater' => true,
                'fields' => [
                    ['key' => 'name', 'label' => 'Pendidikan dan Pelatihan', 'type' => 'text'],
                    ['key' => 'year', 'label' => 'Tahun', 'type' => 'number'],
                    ['key' => 'organizer', 'label' => 'Penyelenggara', 'type' => 'text'],
                ],
            ],
            'work' => [
                'title' => 'E. Pengalaman Kerja',
                'repeater' => true,
                'fields' => [
                    ['key' => 'institution', 'label' => 'Instansi', 'type' => 'text'],
                    ['key' => 'position', 'label' => 'Jabatan', 'type' => 'text'],
                    ['key' => 'year', 'label' => 'Tahun', 'type' => 'number'],
                ],
            ],
            'public_activity' => [
                'title' => 'F. Pengalaman Aktivitas Badan Publik',
                'repeater' => true,
                'fields' => [
                    ['key' => 'activity', 'label' => 'Aktivitas Badan Publik', 'type' => 'text'],
                    ['key' => 'year', 'label' => 'Tahun', 'type' => 'number'],
                ],
            ],
            'awards' => [
                'title' => 'G. Penghargaan/Prestasi yang Dicapai',
                'repeater' => true,
                'fields' => [
                    ['key' => 'award', 'label' => 'Penghargaan/Prestasi', 'type' => 'text'],
                    ['key' => 'year', 'label' => 'Tahun', 'type' => 'number'],
                ],
            ],
            'organizations' => [
                'title' => 'H. Pengalaman Organisasi Kemasyarakatan',
                'repeater' => true,
                'fields' => [
                    ['key' => 'name', 'label' => 'Nama Organisasi Kemasyarakatan', 'type' => 'text'],
                    ['key' => 'year', 'label' => 'Tahun', 'type' => 'number'],
                ],
            ],
        ];
    }

    protected function registrationFormSchema(): array
    {
        return [
            ['key' => 'full_name', 'label' => 'Nama lengkap sesuai KTP', 'type' => 'text'],
            ['key' => 'birth_place', 'label' => 'Tempat lahir', 'type' => 'text'],
            ['key' => 'birth_date', 'label' => 'Tanggal lahir', 'type' => 'date'],
            ['key' => 'gender', 'label' => 'Jenis kelamin', 'type' => 'select', 'options' => ['laki-laki', 'perempuan']],
            ['key' => 'occupation', 'label' => 'Pekerjaan', 'type' => 'text'],
            ['key' => 'job_title', 'label' => 'Jabatan', 'type' => 'text'],
            ['key' => 'education', 'label' => 'Pendidikan terakhir', 'type' => 'text'],
            ['key' => 'major', 'label' => 'Jurusan', 'type' => 'text'],
            ['key' => 'npwp', 'label' => 'NPWP', 'type' => 'text'],
            ['key' => 'address', 'label' => 'Alamat lengkap', 'type' => 'textarea'],
            ['key' => 'phone', 'label' => 'No. Telepon', 'type' => 'tel', 'required' => false],
            ['key' => 'mobile_phone', 'label' => 'Nomor HP yang terhubung dengan WhatsApp', 'type' => 'tel'],
            ['key' => 'email', 'label' => 'Email', 'type' => 'email'],
            ['key' => 'sign_city', 'label' => 'Kota tempat penandatanganan', 'type' => 'text'],
        ];
    }

    /**
     * @return array{0: array<string, string>, 1: string|null}
     */
    protected function validateRegistrationForm(array $submitted): array
    {
        $clean = [];
        $error = null;
        foreach ($this->registrationFormSchema() as $field) {
            $value = $submitted[$field['key']] ?? '';
            $value = is_scalar($value) ? trim((string) $value) : '';
            $value = mb_substr($value, 0, $field['type'] === 'textarea' ? 2000 : 255);
            $clean[$field['key']] = $value;
            if ($error !== null) {
                continue;
            }

            if ($value === '') {
                if ($field['required'] ?? true) {
                    $error = $field['label'] . ' wajib diisi.';
                }
                continue;
            }
            if ($field['type'] === 'select' && ! in_array($value, $field['options'], true)) {
                $error = $field['label'] . ' tidak valid.';
            } elseif ($field['type'] === 'email' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
                $error = 'Format ' . $field['label'] . ' tidak valid.';
            } elseif ($field['type'] === 'date' && $this->ageFromBirthDate($value) === '') {
                $error = $field['label'] . ' tidak valid.';
            } elseif ($field['key'] === 'npwp' && ! preg_match('/^(\d{15}|\d{16})$/', preg_replace('/[\s.\-]/', '', $value))) {
                $error = 'NPWP harus terdiri dari 15 atau 16 digit angka.';
            }
        }

        return [$clean, $error];
    }

    protected function registrationFormDefaults(array $drhData): array
    {
        $personal = is_array($drhData['personal'] ?? null) ? $drhData['personal'] : [];
        $birthPlace = (string) ($personal['birth_city'] ?? '');
        if ($birthPlace === 'other') {
            $birthPlace = (string) ($personal['birth_city_other'] ?? '');
        }

        $latestEducation = [];
        foreach (is_array($drhData['education'] ?? null) ? $drhData['education'] : [] as $row) {
            if (is_array($row) && (int) ($row['graduation_year'] ?? 0) >= (int) ($latestEducation['graduation_year'] ?? 0)) {
                $latestEducation = $row;
            }
        }

        return [
            'full_name' => (string) ($personal['full_name'] ?? session()->get('fullname')),
            'birth_place' => $birthPlace,
            'birth_date' => (string) ($personal['birth_date'] ?? ''),
            'gender' => (string) ($personal['gender'] ?? ''),
            'education' => (string) ($latestEducation['level'] ?? ''),
            'major' => (string) ($latestEducation['major'] ?? ''),
            'address' => (string) ($personal['home_address'] ?? ''),
            'phone' => (string) ($personal['home_phone'] ?? ''),
            'mobile_phone' => (string) ($personal['mobile_phone'] ?? ''),
            'email' => (string) (($personal['personal_email'] ?? '') ?: session()->get('email')),
        ];
    }

    protected function requireCandidate(): bool
    {
        if (session()->get('role') !== 'candidate' || ! session()->get('user_id')) {
            session()->setFlashdata('error', 'Silakan masuk dengan akun kandidat untuk melanjutkan.');
            return false;
        }

        return true;
    }

    protected function hasCandidatePosition(): bool
    {
        $position = (string) session()->get('applied_position');
        if (CandidatePosition::isValid($position)) {
            return true;
        }

        $user = db_connect()->table('portal_users')
            ->select('applied_position')
            ->where('id', (int) session()->get('user_id'))
            ->where('role', 'candidate')
            ->get()
            ->getRowArray();
        $position = (string) ($user['applied_position'] ?? '');
        if (! CandidatePosition::isValid($position)) {
            session()->remove('applied_position');
            return false;
        }

        session()->set('applied_position', $position);
        return true;
    }

    protected function streamDocument(int $candidateId, string $filename, bool $asAttachment = false)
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
            ->setHeader('Content-Disposition', (in_array($mime, $inlineTypes, true) && ! $asAttachment ? 'inline' : 'attachment') . '; filename="' . $safeName . '"')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', '0')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setContentType(in_array($mime, $inlineTypes, true) ? $mime : 'application/octet-stream')
            ->setBody($body);
    }

    protected function sendUploadThankYouEmail(array $uploadedFiles, array $allDocuments = []): bool
    {
        try {
            $recipientEmail = trim((string) session()->get('email'));
            if ($recipientEmail === '') {
                return false;
            }

            $email = Services::email();
            $emailConfig = config('Email');
            $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName);
            $email->setTo($recipientEmail);
            $email->setSubject('Konfirmasi Dokumen Seleksi LPP RRI yang Telah Disubmit');

            $submittedDocs = array_values(array_filter(
                $allDocuments,
                static fn (array $doc): bool => ! empty($doc['uploaded'])
            ));
            $pendingDocs = array_values(array_filter(
                $allDocuments,
                static fn (array $doc): bool => empty($doc['uploaded'])
            ));

            $lines = [
                'Yth. ' . session()->get('fullname') . ',',
                '',
                'Terima kasih. Berikut ringkasan dokumen yang baru Anda unggah:',
                '',
            ];
            foreach ($uploadedFiles as $document) {
                $lines[] = '- ' . $document['name'] . ' (' . $document['original_name'] . ')';
            }

            if ($submittedDocs !== []) {
                $lines[] = '';
                $lines[] = 'Daftar seluruh dokumen yang telah Anda submit (' . count($submittedDocs) . ' dari ' . count($allDocuments) . ' dokumen):';
                foreach ($submittedDocs as $doc) {
                    $lines[] = $doc['display_number'] . '. ' . $doc['name']
                        . ' (' . ($doc['original_name'] ?? '-') . ') [Berkas telah diunggah]';
                }
            }

            if ($pendingDocs !== []) {
                $lines[] = '';
                $lines[] = 'Dokumen yang belum diunggah (' . count($pendingDocs) . '):';
                foreach ($pendingDocs as $doc) {
                    $lines[] = $doc['display_number'] . '. ' . $doc['name'];
                }
            }

            $lines[] = '';
            $lines[] = 'Salam hangat,';
            $lines[] = 'Panitia Seleksi LPP RRI';

            $email->setMessage(implode("\n", $lines));

            if (! $email->send()) {
                log_message('warning', 'Failed to send candidate upload confirmation email: {debug}', [
                    'debug' => $email->printDebugger(['headers']),
                ]);
                return false;
            }

            return true;
        } catch (\Throwable $e) {
            log_message('warning', 'Exception while sending upload confirmation email: {exception}', [
                'exception' => $e->getMessage(),
            ]);
            return false;
        }
    }

    public function uploadDrhPhoto()
    {
        if (! $this->requireCandidate()) {
            return $this->response->setStatusCode(401)->setJSON(['message' => 'Sesi berakhir. Silakan masuk kembali.']);
        }
        if (! $this->hasCandidatePosition()) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Pilih jabatan terlebih dahulu.']);
        }

        $candidateId = (int) session()->get('user_id');
        $file = $this->request->getFile('pas_foto')
            ?? $this->request->getFile('photo')
            ?? ($this->request->getFiles()['documents'][3] ?? null);

        if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Pilih berkas foto terlebih dahulu.']);
        }

        $catalog = CandidateDocumentCatalog::all();
        $def = $catalog[3] ?? ['max_size_mb' => 2, 'extensions' => ['jpg', 'jpeg', 'png']];
        $maxBytes = ($def['max_size_mb'] ?? 2) * 1024 * 1024;
        $allowedExtensions = $def['extensions'] ?? ['jpg', 'jpeg', 'png'];
        $ext = strtolower($file->getClientExtension());

        if (! $file->isValid() || $file->hasMoved() || $file->getSize() > $maxBytes || ! in_array($ext, $allowedExtensions, true)) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Format foto tidak valid. Gunakan file JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.',
            ]);
        }

        // Validate MIME type against allowed extensions
        $mimeToExtMap = [
            'application/pdf' => ['pdf'],
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
        ];
        $clientMime = strtolower($file->getMimeType());
        $expectedExts = $mimeToExtMap[$clientMime] ?? [];
        if ($expectedExts === [] || ! array_intersect($expectedExts, $allowedExtensions)) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Tipe file foto tidak valid. Gunakan file JPG, JPEG, atau PNG.',
            ]);
        }

        $savedPath = $this->storeCandidatePhoto($candidateId, $file);
        if ($savedPath === null) {
            return $this->response->setStatusCode(500)->setJSON(['message' => 'Gagal menyimpan berkas foto. Silakan coba kembali.']);
        }

        // Auto regenerate DRH PDF with this newly uploaded photo
        $db = db_connect();
        $profile = $db->table('candidate_profile_data')
            ->where('candidate_id', $candidateId)
            ->get()->getRowArray();
        if ($profile && ! empty($profile['drh_data'])) {
            $cleanDrh = json_decode($profile['drh_data'], true);
            if (is_array($cleanDrh)) {
                try {
                    $this->saveGeneratedDocument(
                        $candidateId,
                        CandidateDocumentCatalog::DRH_DOCUMENT_KEY,
                        'Daftar Riwayat Hidup Terisi Otomatis.pdf',
                        static fn (string $path) => (new CandidateDrhPdfGenerator())->generate($cleanDrh, $path, $savedPath)
                    );
                } catch (\Throwable $e) {
                    log_message('warning', 'DRH auto-generation after photo upload had an issue: {exception}', ['exception' => $e->getMessage()]);
                }
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Pas foto berhasil disimpan dan otomatis disematkan pada PDF DRH.',
            'photo_url' => base_url('candidate/view-upload/3') . '?v=' . time(),
            'original_name' => $file->getClientName(),
        ]);
    }

    protected function storeCandidatePhoto(int $candidateId, \CodeIgniter\HTTP\Files\UploadedFile $file): ?string
    {
        $catalog = CandidateDocumentCatalog::all();
        $def = $catalog[3] ?? ['max_size_mb' => 2, 'extensions' => ['jpg', 'jpeg', 'png']];
        $maxBytes = ($def['max_size_mb'] ?? 2) * 1024 * 1024;
        $allowedExtensions = $def['extensions'] ?? ['jpg', 'jpeg', 'png'];
        $ext = strtolower($file->getClientExtension());

        if (! $file->isValid() || $file->hasMoved() || $file->getSize() > $maxBytes || ! in_array($ext, $allowedExtensions, true)) {
            return null;
        }

        // Validate MIME type against allowed extensions
        $mimeToExtMap = [
            'application/pdf' => ['pdf'],
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
        ];
        $clientMime = strtolower($file->getMimeType());
        $expectedExts = $mimeToExtMap[$clientMime] ?? [];
        if ($expectedExts === [] || ! array_intersect($expectedExts, $allowedExtensions)) {
            return null;
        }

        $targetDir = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate' . DIRECTORY_SEPARATOR . $candidateId;
        if (! is_dir($targetDir) && ! mkdir($targetDir, 0750, true) && ! is_dir($targetDir)) {
            return null;
        }

        $storedFilename = bin2hex(random_bytes(16)) . '_' . time() . '.' . $ext;
        if (! $file->move($targetDir, $storedFilename)) {
            return null;
        }

        $db = db_connect();
        $existing = $db->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->where('document_key', 3)
            ->get()->getRowArray();

        $record = [
            'candidate_id' => $candidateId,
            'document_key' => 3,
            'original_name' => $file->getClientName(),
            'stored_filename' => $storedFilename,
            'review_status' => 'pending',
            'review_note' => null,
            'uploaded_at' => date('Y-m-d H:i:s'),
            'reviewed_at' => null,
        ];

        try {
            if ($existing) {
                $db->table('candidate_documents')->where('id', $existing['id'])->update($record);
            } else {
                $db->table('candidate_documents')->insert($record);
            }
        } catch (\Throwable $e) {
            log_message('error', 'Unable to record candidate photo: {exception}', ['exception' => $e->getMessage()]);
            return null;
        }

        return $targetDir . DIRECTORY_SEPARATOR . $storedFilename;
    }

    protected function getCandidatePhotoPath(int $candidateId): ?string
    {
        $photoDoc = db_connect()->table('candidate_documents')
            ->where('candidate_id', $candidateId)
            ->where('document_key', 3)
            ->get()->getRowArray();

        if ($photoDoc && ! empty($photoDoc['stored_filename'])) {
            $file = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'candidate' . DIRECTORY_SEPARATOR . $candidateId . DIRECTORY_SEPARATOR . $photoDoc['stored_filename'];
            if (is_file($file)) {
                return $file;
            }
        }
        return null;
    }
}
