<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$selectedReviewCounts = ['pending' => 0, 'verified' => 0];
foreach ($selectedDocuments as $selectedDocument) {
    if ($selectedDocument['review_status'] === 'pending') {
        $selectedReviewCounts['pending']++;
    } elseif (in_array($selectedDocument['review_status'], ['approved', 'revision'], true)) {
        $selectedReviewCounts['verified']++;
    }
}
$drhSectionTitles = [
    'personal' => 'A. Data Pribadi Pelamar',
    'spouse' => 'B. Keterangan Pasangan',
    'children' => 'Daftar Anak',
    'education' => 'Riwayat Pendidikan',
    'training' => 'Pendidikan dan Pelatihan',
    'work' => 'Riwayat Pekerjaan',
    'public_activity' => 'Aktivitas Badan Publik',
    'awards' => 'Penghargaan dan Prestasi',
    'organizations' => 'Organisasi Kemasyarakatan',
];
$drhFieldLabels = [
    'full_name' => 'Nama Lengkap',
    'nip' => 'NIP',
    'birth_province' => 'Provinsi Tempat Lahir',
    'birth_city' => 'Kabupaten/Kota Tempat Lahir',
    'birth_date' => 'Tanggal Lahir',
    'age' => 'Umur',
    'gender' => 'Jenis Kelamin',
    'religion' => 'Agama',
    'marital_status' => 'Status Perkawinan',
    'position' => 'Jabatan',
    'organization' => 'Organisasi',
    'home_address' => 'Alamat Rumah',
    'home_phone' => 'Nomor Telepon Rumah',
    'mobile_phone' => 'Nomor HP yang terhubung dengan WhatsApp',
    'home_fax' => 'Nomor Fax Rumah',
    'personal_email' => 'E-mail Pribadi',
    'office_address' => 'Alamat Kantor',
    'office_phone' => 'Nomor Telepon Kantor',
    'office_fax' => 'Nomor Fax Kantor',
    'office_email' => 'E-mail Kantor',
    'name' => 'Nama',
    'occupation' => 'Pekerjaan',
    'status' => 'Status Anak',
    'level' => 'Jenjang Pendidikan',
    'major' => 'Jurusan',
    'institution' => 'Institusi',
    'entry_year' => 'Tahun Masuk',
    'graduation_year' => 'Tahun Lulus',
    'year' => 'Tahun',
    'organizer' => 'Penyelenggara',
    'activity' => 'Aktivitas',
    'award' => 'Penghargaan/Prestasi',
];
$candidatePositions = array_values(array_unique(array_filter(array_column($candidates, 'position'))));
sort($candidatePositions, SORT_NATURAL | SORT_FLAG_CASE);
$filters = $filters ?? ['status' => 'all', 'search' => '', 'position' => 'all'];
$candidateFilterQuery = http_build_query([
    'filter_status' => $filters['status'],
    'filter_search' => $filters['search'],
    'filter_position' => $filters['position'],
]);
?>
<div class="dashboard-shell admin-dashboard-shell">
    <!-- Header -->
    <header class="page-header admin-page-header">
        <div class="admin-header-content">
            <div class="admin-header-icon">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <line x1="19" y1="8" x2="19" y2="14"/>
                    <line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
            </div>
            <div>
                <span class="eyebrow eyebrow-dark">Panel Panitia</span>
                <h1>Verifikasi Kandidat</h1>
                <p>Periksa dokumen persyaratan yang dikirim kandidat dan berikan hasil review per dokumen.</p>
            </div>
        </div>
    </header>

    <!-- Summary Cards -->
    <section class="summary-grid modern-grid admin-summary-grid">
        <article class="summary-card summary-highlight admin-stat-card">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div class="summary-card-body">
                <span class="label">Total Kandidat</span>
                <span class="value"><?= (int) $totals['candidates'] ?></span>
                <div class="meta">Akun kandidat terdaftar</div>
            </div>
        </article>
        <article class="summary-card summary-card-approved admin-stat-card">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <div class="summary-card-body">
                <span class="label">Kandidat dengan Berkas Lengkap</span>
                <span class="value"><?= (int) $totals['complete_candidates'] ?></span>
                <div class="meta">Menunggu verifikasi, tidak sesuai, atau sesuai</div>
            </div>
        </article>
        <article class="summary-card admin-stat-card">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
            </div>
            <div class="summary-card-body">
                <span class="label">Kandidat Lengkap Belum Diverifikasi</span>
                <span class="value"><?= (int) $totals['complete_unverified_candidates'] ?></span>
                <div class="meta">Seluruh berkas sudah diunggah dan masih menunggu review</div>
            </div>
        </article>
    </section>

    <!-- Main Layout -->
    <div class="admin-review-layout">
        <!-- Left: Candidate List -->
        <section class="dashboard-panel admin-candidate-panel">
            <div class="panel-header">
                <h3>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    Daftar Kandidat
                </h3>
                <span class="status-pill info"><?= count($candidates) ?> kandidat</span>
            </div>

            <?php if ($candidates === []): ?>
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 12px; opacity: 0.4;">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                    <p>Belum ada kandidat yang mendaftar.</p>
                </div>
            <?php else: ?>
                <!-- Search & Filters -->
                <div class="admin-queue-tools">
                    <div class="search-wrapper">
                        <svg class="search-icon" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input id="candidate-search" class="form-control search-input" type="search" value="<?= esc($filters['search']) ?>" placeholder="Cari nama, email, atau NIK..." autocomplete="off" data-candidate-search>
                    </div>
                    <div class="admin-queue-filters">
                        <div class="filter-group">
                            <label for="candidate-status-filter">Status</label>
                            <select id="candidate-status-filter" class="form-control filter-select" data-candidate-status-filter>
                                <option value="all" <?= $filters['status'] === 'all' ? 'selected' : '' ?>>Semua status</option>
                                <option value="complete" <?= $filters['status'] === 'complete' ? 'selected' : '' ?>>Sudah lengkap</option>
                                <option value="incomplete" <?= $filters['status'] === 'incomplete' ? 'selected' : '' ?>>Belum lengkap</option>
                                <option value="complete_unverified" <?= $filters['status'] === 'complete_unverified' ? 'selected' : '' ?>>Lengkap belum diverifikasi</option>
                                <option value="complete_revision" <?= $filters['status'] === 'complete_revision' ? 'selected' : '' ?>>Lengkap tidak sesuai</option>
                                <option value="complete_approved" <?= $filters['status'] === 'complete_approved' ? 'selected' : '' ?>>Lengkap sesuai</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="candidate-position-filter">Jabatan</label>
                            <select id="candidate-position-filter" class="form-control filter-select" data-candidate-position-filter>
                                <option value="all" <?= $filters['position'] === 'all' ? 'selected' : '' ?>>Semua jabatan</option>
                                <?php foreach ($candidatePositions as $position): ?>
                                    <option value="<?= esc($position) ?>" <?= $filters['position'] === $position ? 'selected' : '' ?>><?= esc($position) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <p class="admin-queue-count" data-candidate-search-count aria-live="polite"><?= count($candidates) ?> kandidat ditampilkan</p>
                </div>

                <!-- Candidate Cards -->
                <div class="admin-candidate-list" data-candidate-list>
                    <?php foreach ($candidates as $candidate): ?>
                        <a class="admin-candidate-card <?= $selected && $selected['id'] === $candidate['id'] ? 'selected' : '' ?>"
                           href="<?= esc(base_url('admin?candidate=' . $candidate['id'] . '&' . $candidateFilterQuery)) ?>"
                           data-candidate-id="<?= (int) $candidate['id'] ?>"
                           data-candidate-search-item="<?= esc($candidate['fullname'] . ' ' . $candidate['email'] . ' ' . $candidate['nik']) ?>"
                           data-candidate-status="<?= esc(implode(' ', array_filter([
                               $candidate['is_complete'] ? 'complete' : 'incomplete',
                               $candidate['is_complete_unverified'] ? 'complete_unverified' : '',
                               $candidate['is_complete_unsuitable'] ? 'complete_revision' : '',
                               $candidate['is_complete_suitable'] ? 'complete_approved' : '',
                           ]))) ?>"
                           data-candidate-position="<?= esc($candidate['position']) ?>"
                           <?= $selected && $selected['id'] === $candidate['id'] ? 'aria-current="page"' : '' ?>>
                            <div class="admin-candidate-heading">
                                <div class="candidate-info">
                                    <strong><?= esc($candidate['fullname']) ?></strong>
                                    <?php if ($candidate['position']): ?>
                                        <span class="candidate-position"><?= esc($candidate['position']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="status-pill <?= $candidate['is_complete_unsuitable'] ? 'warning' : ($candidate['is_complete_suitable'] ? 'success' : ($candidate['is_complete'] ? 'info' : 'neutral')) ?>">
                                    <?= $candidate['is_complete_unsuitable'] ? 'Lengkap tidak sesuai' : ($candidate['is_complete_suitable'] ? 'Lengkap sesuai' : ($candidate['is_complete'] ? 'Belum diverifikasi' : 'Belum lengkap')) ?>
                                </span>
                            </div>
                            <div class="candidate-meta">
                                <span><?= esc($candidate['email']) ?></span>
                                <small>NIK <?= esc($candidate['nik']) ?></small>
                            </div>
                            <div class="candidate-progress">
                                <div class="progress-track" role="progressbar" aria-label="Kelengkapan dokumen <?= esc($candidate['fullname']) ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) $candidate['progress'] ?>">
                                    <span class="progress-fill" style="width: <?= $candidate['progress'] ?>%"></span>
                                </div>
                                <small><?= $candidate['uploaded_count'] ?>/<?= (int) $candidate['document_total'] ?> dokumen</small>
                            </div>
                            <?php if (! empty($candidate['created_at'])): ?>
                                <small class="candidate-created-at">Terdaftar <?= esc(date('d/m/Y H:i', strtotime($candidate['created_at']))) ?></small>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                    <div class="empty-state admin-empty-actions" data-candidate-search-empty hidden>
                        <p>Tidak ada kandidat yang cocok dengan pencarian atau filter.</p>
                        <button type="button" class="btn btn-outline btn-small" data-reset-candidate-filters>Reset filter</button>
                    </div>
                </div>
            <?php endif; ?>
        </section>

        <!-- Right: Document Review -->
        <section class="dashboard-panel admin-document-panel">
            <?php if (! $selected): ?>
                <div class="empty-state empty-state-large">
                    <svg viewBox="0 0 24 24" width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" style="margin-bottom: 16px; opacity: 0.3;">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <h4>Pilih Kandidat</h4>
                    <p>Klik salah satu kandidat di sebelah kiri untuk melihat dokumen dan memberikan hasil review.</p>
                </div>
            <?php else: ?>
                <div class="panel-header admin-selected-header">
                    <div>
                
                        <div class="selected-candidate-meta">
                            <div class="selected-candidate-identity">
                                <strong><?= esc($selected['fullname']) ?></strong>
                                <?php if (! empty($selected['position'])): ?>
                                    <span class="meta-badge">Kandidat <?= esc($selected['position']) ?></span>
                                <?php endif; ?>
                            </div>
                            <span><?= esc($selected['email']) ?></span>
                        </div>
                    </div>
                    <div class="panel-header-actions">
                        <?php if ($selected['uploaded_count'] > 0): ?>
                            <a class="btn btn-outline btn-small admin-download-button" href="<?= base_url('admin/download-documents/' . (int) $selected['id']) ?>">Unduh Semua Berkas (.zip)</a>
                        <?php endif; ?>
                        <span class="status-pill info"><?= $selected['uploaded_count'] ?>/<?= (int) $documentTotal ?> dokumen</span>
                    </div>
                </div>

                <!-- Review Summary -->
                <div class="admin-review-summary" aria-label="Ringkasan status dokumen kandidat">
                    <div class="review-stat is-pending">
                        <strong><?= $selectedReviewCounts['pending'] ?></strong>
                        <span>Menunggu</span>
                    </div>
                    <div class="review-stat is-approved">
                        <strong><?= $selectedReviewCounts['verified'] ?></strong>
                        <span>Terverifikasi</span>
                    </div>
                </div>

                <!-- Tabs -->
                <nav class="candidate-tabs" role="tablist" aria-label="Data kandidat" data-admin-tabs>
                    <button type="button" class="candidate-tab" id="admin-tab-drh" role="tab" aria-selected="false" aria-controls="admin-panel-drh" tabindex="-1" data-admin-tab="drh">
                        <span>1. Data Pribadi &amp; DRH</span>
                        <span class="tab-badge <?= $drhData !== [] ? 'is-done' : '' ?>"><?= $drhData !== [] ? 'Tersedia' : 'Belum diisi' ?></span>
                    </button>
                    <button type="button" class="candidate-tab active" id="admin-tab-documents" role="tab" aria-selected="true" aria-controls="admin-panel-personal admin-panel-required" tabindex="0" data-admin-tab="documents">
                        <span>2. Dokumen &amp; Review</span>
                        <span class="tab-badge <?= $selected['uploaded_count'] === $documentTotal ? 'is-done' : '' ?>"><?= $selected['uploaded_count'] ?>/<?= (int) $documentTotal ?></span>
                    </button>
                </nav>

                <!-- DRH Panel -->
                <?php foreach ([
                    'drh' => 'Data Daftar Riwayat Hidup',
                    'personal' => 'Dokumen Data Pribadi',
                    'required' => 'Dokumen Wajib Seleksi',
                ] as $panelKey => $groupTitle): ?>
                    <section class="candidate-tab-panel admin-candidate-panel"
                        id="admin-panel-<?= esc($panelKey) ?>" role="tabpanel"
                        aria-labelledby="<?= $panelKey === 'drh' ? 'admin-tab-drh' : 'admin-tab-documents' ?>"
                        data-admin-panel="<?= $panelKey === 'drh' ? 'drh' : 'documents' ?>"
                        <?= $panelKey === 'drh' ? 'hidden' : '' ?>>
                        <?php if ($panelKey === 'drh'): ?>
                            <section class="admin-drh-summary">
                                <div class="panel-header">
                                    <div>
                                        <h3><?= esc($groupTitle) ?></h3>
                                        <p>Informasi yang disimpan kandidat pada tab Daftar Riwayat Hidup.</p>
                                    </div>
                                </div>
                                <?php if ($drhData === []): ?>
                                    <div class="empty-state">Kandidat belum menyimpan data DRH.</div>
                                <?php else: ?>
                                    <div class="admin-drh-sections">
                                        <?php foreach ($drhData as $sectionKey => $sectionValues): ?>
                                            <article class="admin-drh-section">
                                                <h4>
                                                    <span class="drh-section-icon"><?= esc(substr($drhSectionTitles[$sectionKey] ?? $sectionKey, 0, 2)) ?></span>
                                                    <?= esc($drhSectionTitles[$sectionKey] ?? ucwords(str_replace('_', ' ', $sectionKey))) ?>
                                                </h4>
                                                <?php
                                                    $rows = is_array($sectionValues) && array_is_list($sectionValues)
                                                        ? $sectionValues
                                                        : [$sectionValues];
                                                ?>
                                                <?php foreach ($rows as $row): ?>
                                                    <?php if (! is_array($row)) { continue; } ?>
                                                    <dl class="admin-drh-row">
                                                        <?php foreach ($row as $fieldKey => $value): ?>
                                                            <?php if (is_scalar($value) && trim((string) $value) !== ''): ?>
                                                                <div>
                                                                    <dt><?= esc($drhFieldLabels[$fieldKey] ?? ucfirst(str_replace('_', ' ', (string) $fieldKey))) ?></dt>
                                                                    <dd><?= nl2br(esc((string) $value)) ?></dd>
                                                                </div>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </dl>
                                                <?php endforeach; ?>
                                            </article>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </section>
                        <?php else: ?>
                            <section class="admin-document-group">
                                <div class="panel-header">
                                    <h3><?= esc($groupTitle) ?></h3>
                                </div>
                                <div class="admin-document-list">
                                    <?php foreach ($selectedDocuments as $document): ?>
                                        <?php if ($document['group'] !== $panelKey) { continue; } ?>
                                        <?php
                                            $statusLabel = match ($document['review_status']) {
                                                'approved' => 'Sesuai',
                                                'revision' => 'Tidak sesuai',
                                                'pending' => 'Menunggu Review',
                                                default => 'Belum Diunggah',
                                            };
                                            $statusClass = match ($document['review_status']) {
                                                'approved' => 'success',
                                                'revision' => 'warning',
                                                'pending' => 'info',
                                                default => 'status-muted',
                                            };
                                            $statusIcon = match ($document['review_status']) {
                                                'approved', 'revision' => '',
                                                'pending' => '◷',
                                                default => '—',
                                            };
                                        ?>
                                        <?php $reviewNoteSaved = $document['review_status'] === 'revision' && trim((string) $document['review_note']) !== ''; ?>
                                        <article id="review-document-<?= (int) $document['id'] ?>" class="admin-document-card" data-review="<?= esc($document['review_status']) ?>">
                                            <div class="admin-document-heading">
                                                <div>
                                                    <strong><?= (int) $document['display_number'] ?>. <?= esc($document['name']) ?></strong>
                                                    <?php if ($document['uploaded']): ?>
                                                        <small>
                                                            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                                            <?= esc($document['filename']) ?> · <?= esc($document['uploaded_at']) ?>
                                                        </small>
                                                    <?php else: ?>
                                                        <small class="not-uploaded">Kandidat belum mengunggah dokumen ini.</small>
                                                    <?php endif; ?>
                                                </div>
                                                <span class="status-pill <?= $statusClass ?>"><?= $statusIcon !== '' ? $statusIcon . ' ' : '' ?><?= $statusLabel ?></span>
                                            </div>

                                            <?php if ($document['uploaded']): ?>
                                                <div class="admin-document-controls">
                                                    <a href="<?= esc($document['view_url']) ?>"
                                                       class="btn btn-outline btn-small"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       data-preview-trigger
                                                       data-preview-url="<?= esc($document['view_url']) ?>"
                                                       data-preview-title="<?= (int) $document['display_number'] ?>. <?= esc($document['name']) ?>"
                                                       data-preview-filename="<?= esc($document['filename']) ?>"
                                                       data-preview-status="<?= esc($statusLabel) ?>"
                                                       data-preview-status-class="<?= esc($statusClass) ?>">
                                                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                                        Pratinjau
                                                    </a>
                                                    <form action="<?= base_url('admin/review') ?>" method="post" class="admin-review-form" <?= $reviewNoteSaved ? 'hidden' : '' ?>>
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="candidate_id" value="<?= (int) $selected['id'] ?>">
                                                        <input type="hidden" name="document_key" value="<?= (int) $document['id'] ?>">
                                                        <input type="hidden" name="filter_status" value="<?= esc($filters['status']) ?>" data-review-filter-status>
                                                        <input type="hidden" name="filter_search" value="<?= esc($filters['search']) ?>" data-review-filter-search>
                                                        <input type="hidden" name="filter_position" value="<?= esc($filters['position']) ?>" data-review-filter-position>
                                                        <div class="review-form-fields">
                                                            <select id="review-action-<?= (int) $document['id'] ?>" name="action" class="form-control review-action" aria-controls="review-note-field-<?= (int) $document['id'] ?>" required>
                                                                <option value="" <?= in_array($document['review_status'], ['pending', 'not_uploaded'], true) ? 'selected' : '' ?> disabled>Pilih hasil review</option>
                                                                <option value="approved" <?= $document['review_status'] === 'approved' ? 'selected' : '' ?>>Sesuai</option>
                                                                <option value="revision" <?= $document['review_status'] === 'revision' ? 'selected' : '' ?>>Tidak Sesuai</option>
                                                            </select>
                                                            <div id="review-note-field-<?= (int) $document['id'] ?>" class="review-note-field" <?= $document['review_status'] === 'revision' ? '' : 'hidden' ?>>
                                                                <label for="review-note-<?= (int) $document['id'] ?>">Catatan panitia <span>(wajib jika tidak sesuai)</span></label>
                                                                <textarea id="review-note-<?= (int) $document['id'] ?>" name="review_note" class="form-control review-note" rows="8" placeholder="Jelaskan dokumen atau bagian yang perlu dilengkapi..." aria-describedby="review-note-help-<?= (int) $document['id'] ?>" <?= $document['review_status'] === 'revision' ? 'required' : '' ?>><?= esc($document['review_status'] === 'revision' ? $document['review_note'] : '') ?></textarea>
                                                                <small id="review-note-help-<?= (int) $document['id'] ?>" class="review-note-help">Catatan ini hanya terlihat oleh panitia dan tidak ditampilkan kepada kandidat.</small>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary btn-small">
                                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                                                Simpan
                                                            </button>
                                                        </div>
                                                    </form>
                                                    <?php if ($reviewNoteSaved): ?>
                                                        <button type="button" class="btn btn-outline btn-small" data-review-edit-trigger aria-controls="review-action-<?= (int) $document['id'] ?>">
                                                            Ubah hasil review
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($document['review_status'] === 'revision' && $document['review_note']): ?>
                                                    <div class="doc-review-note">
                                                        <strong>💬 Catatan:</strong> <?= esc($document['review_note']) ?>
                                                    </div>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <div class="not-uploaded-action">
                                                    <span class="status-pill status-muted">Belum ada dokumen</span>
                                                </div>
                                            <?php endif; ?>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            </section>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </div>
</div>

<!-- Document Preview Modal -->
<dialog class="doc-preview-modal" data-preview-modal aria-labelledby="preview-modal-title">
    <div class="doc-preview-header">
        <div>
            <div class="doc-preview-title-row">
                <h3 id="preview-modal-title" data-preview-modal-title>Pratinjau Dokumen</h3>
                <span class="status-pill" data-preview-modal-status hidden></span>
            </div>
            <small data-preview-modal-filename></small>
        </div>
        <div class="doc-preview-actions">
            <button type="button" class="btn btn-outline btn-small" data-preview-modal-prev>Sebelumnya</button>
            <button type="button" class="btn btn-outline btn-small" data-preview-modal-next>Berikutnya</button>
            <a href="#" class="btn btn-outline btn-small" target="_blank" rel="noopener noreferrer" data-preview-modal-external>Buka di tab baru</a>
            <button type="button" class="btn btn-primary btn-small" data-preview-modal-close>Tutup</button>
        </div>
    </div>
    <div class="doc-preview-body" data-preview-modal-body></div>
</dialog>

<script>
    const getAdminDocumentPanel = () => document.querySelector('.admin-document-panel');
    const activateAdminTab = (panel, tabKey, updateHash = true) => {
        const adminTabs = Array.from(panel.querySelectorAll('[data-admin-tab]'));
        const adminPanels = Array.from(panel.querySelectorAll('[data-admin-panel]'));
        adminTabs.forEach((tab) => {
            const active = tab.dataset.adminTab === tabKey;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.tabIndex = active ? 0 : -1;
        });
        adminPanels.forEach((panel) => {
            panel.hidden = panel.dataset.adminPanel !== tabKey;
        });
        if (updateHash) {
            const url = new URL(window.location.href);
            url.hash = 'admin-' + tabKey;
            history.replaceState(history.state, '', url);
        }
    };

    const initializeAdminTabs = (panel) => {
        if (!panel) {
            return;
        }
        const adminTabs = Array.from(panel.querySelectorAll('[data-admin-tab]'));
        const adminPanels = Array.from(panel.querySelectorAll('[data-admin-panel]'));
        adminTabs.forEach((tab) => {
            tab.addEventListener('click', () => activateAdminTab(panel, tab.dataset.adminTab));
            tab.addEventListener('keydown', (event) => {
                const tabs = Array.from(adminTabs);
                const currentIndex = tabs.indexOf(tab);
                const nextIndex = event.key === 'ArrowRight'
                    ? (currentIndex + 1) % tabs.length
                    : (event.key === 'ArrowLeft' ? (currentIndex - 1 + tabs.length) % tabs.length : -1);
                if (event.key === 'Home' || event.key === 'End') {
                    event.preventDefault();
                    tabs[event.key === 'Home' ? 0 : tabs.length - 1].click();
                    tabs[event.key === 'Home' ? 0 : tabs.length - 1].focus();
                } else if (nextIndex >= 0) {
                    event.preventDefault();
                    tabs[nextIndex].click();
                    tabs[nextIndex].focus();
                }
            });
        });
        const requestedAdminTabFromHash = location.hash.startsWith('#admin-') ? location.hash.slice(7) : 'documents';
        const requestedAdminTab = ['personal', 'required'].includes(requestedAdminTabFromHash)
            ? 'documents'
            : requestedAdminTabFromHash;
        const adminTabExists = adminPanels.some((adminPanel) => adminPanel.dataset.adminPanel === requestedAdminTab);
        activateAdminTab(panel, adminTabExists ? requestedAdminTab : 'documents', false);
    };
    initializeAdminTabs(getAdminDocumentPanel());

    const candidateSearch = document.querySelector('[data-candidate-search]');
    const candidateStatusFilter = document.querySelector('[data-candidate-status-filter]');
    const candidatePositionFilter = document.querySelector('[data-candidate-position-filter]');
    const queueItems = Array.from(document.querySelectorAll('[data-candidate-search-item]'));
    const visibleCount = document.querySelector('[data-candidate-search-count]');
    const noMatches = document.querySelector('[data-candidate-search-empty]');
    const syncCandidateFilterState = () => {
        if (!candidateSearch || !candidateStatusFilter || !candidatePositionFilter) {
            return;
        }
        queueItems.forEach((item) => {
            const url = new URL(item.href, window.location.href);
            url.searchParams.set('filter_status', candidateStatusFilter.value);
            url.searchParams.set('filter_search', candidateSearch.value.trim());
            url.searchParams.set('filter_position', candidatePositionFilter.value);
            item.href = url.toString();
        });
        document.querySelectorAll('.admin-review-form').forEach((form) => {
            form.querySelector('[data-review-filter-status]').value = candidateStatusFilter.value;
            form.querySelector('[data-review-filter-search]').value = candidateSearch.value.trim();
            form.querySelector('[data-review-filter-position]').value = candidatePositionFilter.value;
        });
    };
    const filterCandidates = () => {
        if (!candidateSearch || !candidateStatusFilter || !candidatePositionFilter || !visibleCount || !noMatches) {
            return;
        }
        const query = candidateSearch.value.trim().toLocaleLowerCase('id');
        const status = candidateStatusFilter.value;
        const position = candidatePositionFilter.value;
        let visible = 0;
        queueItems.forEach((item) => {
            const matchesQuery = item.dataset.candidateSearchItem.toLocaleLowerCase('id').includes(query);
            const matchesStatus = status === 'all' || item.dataset.candidateStatus.split(' ').includes(status);
            const matchesPosition = position === 'all' || item.dataset.candidatePosition === position;
            const matches = matchesQuery && matchesStatus && matchesPosition;
            item.hidden = !matches;
            visible += matches ? 1 : 0;
        });
        visibleCount.textContent = visible + ' dari ' + queueItems.length + ' kandidat ditampilkan';
        noMatches.hidden = visible > 0;
        syncCandidateFilterState();
    };
    if (candidateSearch && candidateStatusFilter && candidatePositionFilter) {
        candidateSearch.addEventListener('input', filterCandidates);
        candidateStatusFilter.addEventListener('change', filterCandidates);
        candidatePositionFilter.addEventListener('change', filterCandidates);
        document.querySelector('[data-reset-candidate-filters]')?.addEventListener('click', () => {
            candidateSearch.value = '';
            candidateStatusFilter.value = 'all';
            candidatePositionFilter.value = 'all';
            filterCandidates();
            candidateSearch.focus();
        });
        filterCandidates();
    }

    const initializeReviewForms = (panel) => {
        panel.querySelectorAll('.admin-review-form').forEach((form) => {
            const action = form.querySelector('.review-action');
            const note = form.querySelector('.review-note');
            const noteField = form.querySelector('.review-note-field');
            const editButton = form.parentElement.querySelector('[data-review-edit-trigger]');
            const updateRequirement = () => {
                const needsNote = action.value === 'revision';
                noteField.hidden = !needsNote;
                note.required = needsNote;
                if (!needsNote) {
                    note.value = '';
                }
            };
            action.addEventListener('change', updateRequirement);
            editButton?.addEventListener('click', () => {
                form.hidden = false;
                editButton.hidden = true;
                action.focus({ preventScroll: true });
            });
            updateRequirement();
        });
    };
    initializeReviewForms(getAdminDocumentPanel());

    let candidateLoadSequence = 0;
    const updateSelectedCandidateCard = (candidateId) => {
        queueItems.forEach((item) => {
            const selected = candidateId !== null && item.dataset.candidateId === candidateId;
            item.classList.toggle('selected', selected);
            if (selected) {
                item.setAttribute('aria-current', 'page');
            } else {
                item.removeAttribute('aria-current');
            }
        });
    };
    const loadCandidateDetails = async (targetUrl, pushHistory) => {
        const sequence = ++candidateLoadSequence;
        const currentPanel = getAdminDocumentPanel();
        const activeTab = currentPanel?.querySelector('[data-admin-tab].active')?.dataset.adminTab || 'documents';
        currentPanel?.setAttribute('aria-busy', 'true');
        try {
            const response = await fetch(targetUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            });
            if (!response.ok) {
                throw new Error('Candidate detail request failed with status ' + response.status);
            }
            const html = await response.text();
            const parsedPage = new DOMParser().parseFromString(html, 'text/html');
            const nextPanel = parsedPage.querySelector('.admin-document-panel');
            if (!nextPanel || sequence !== candidateLoadSequence) {
                if (!nextPanel) {
                    throw new Error('Candidate detail panel was not found in the response.');
                }
                return;
            }

            const scrollPosition = window.scrollY;
            const replacement = document.importNode(nextPanel, true);
            currentPanel.replaceWith(replacement);
            if (pushHistory) {
                const url = new URL(targetUrl, window.location.href);
                url.hash = 'admin-' + (activeTab === 'drh' ? 'drh' : 'documents');
                window.history.pushState({ candidate: url.searchParams.get('candidate') }, '', url);
            }
            updateSelectedCandidateCard(new URL(targetUrl, window.location.href).searchParams.get('candidate'));
            initializeAdminTabs(replacement);
            initializeReviewForms(replacement);
            window.scrollTo(window.scrollX, scrollPosition);
        } catch (error) {
            if (sequence !== candidateLoadSequence) {
                return;
            }
            const panel = getAdminDocumentPanel();
            panel?.removeAttribute('aria-busy');
            if (panel) {
                let errorMessage = panel.querySelector('[data-candidate-load-error]');
                if (!errorMessage) {
                    errorMessage = document.createElement('p');
                    errorMessage.className = 'alert alert-error';
                    errorMessage.setAttribute('role', 'alert');
                    errorMessage.dataset.candidateLoadError = '';
                    panel.prepend(errorMessage);
                }
                errorMessage.textContent = 'Detail kandidat gagal dimuat. Silakan coba pilih kembali.';
            }
            console.error(error);
        }
    };

    document.addEventListener('click', (event) => {
        const candidateCard = event.target.closest('.admin-candidate-card');
        if (!candidateCard || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }
        event.preventDefault();
        loadCandidateDetails(candidateCard.href, true);
    });
    window.addEventListener('popstate', () => {
        loadCandidateDetails(window.location.href, false);
    });

    const previewModal = document.querySelector('[data-preview-modal]');
    if (previewModal && typeof previewModal.showModal === 'function') {
        const modalTitle = previewModal.querySelector('[data-preview-modal-title]');
        const modalFilename = previewModal.querySelector('[data-preview-modal-filename]');
        const modalStatus = previewModal.querySelector('[data-preview-modal-status]');
        const modalExternal = previewModal.querySelector('[data-preview-modal-external]');
        const modalBody = previewModal.querySelector('[data-preview-modal-body]');
        const prevBtn = previewModal.querySelector('[data-preview-modal-prev]');
        const nextBtn = previewModal.querySelector('[data-preview-modal-next]');
        let activePreviewIndex = -1;
        const getPreviewTriggers = () => Array.from(document.querySelectorAll('[data-preview-trigger]'));

        const renderPreviewAt = (index) => {
            const triggers = getPreviewTriggers();
            const trigger = triggers[index];
            if (!trigger) { return; }
            activePreviewIndex = index;
            const url = trigger.dataset.previewUrl;
            const filename = trigger.dataset.previewFilename || '';
            modalTitle.textContent = trigger.dataset.previewTitle || 'Pratinjau Dokumen';
            modalFilename.textContent = filename;
            if (modalStatus) {
                modalStatus.textContent = trigger.dataset.previewStatus || '';
                modalStatus.className = 'status-pill ' + (trigger.dataset.previewStatusClass || 'neutral');
                modalStatus.hidden = !trigger.dataset.previewStatus;
            }
            modalExternal.href = url;
            if (prevBtn) { prevBtn.disabled = index <= 0; }
            if (nextBtn) { nextBtn.disabled = index >= triggers.length - 1; }
            modalBody.replaceChildren();
            const loadingNote = document.createElement('p');
            loadingNote.className = 'doc-preview-loading';
            loadingNote.textContent = 'Memuat pratinjau dokumen…';
            modalBody.append(loadingNote);
            if (/\.(png|jpe?g|webp|gif)$/i.test(filename)) {
                const img = document.createElement('img');
                img.src = url;
                img.alt = modalTitle.textContent;
                img.className = 'doc-preview-image';
                img.addEventListener('load', () => loadingNote.remove(), { once: true });
                img.addEventListener('error', () => { loadingNote.textContent = 'Pratinjau tidak dapat dimuat. Gunakan tombol Buka di tab baru.'; }, { once: true });
                modalBody.append(img);
            } else {
                const frame = document.createElement('iframe');
                frame.src = url;
                frame.title = modalTitle.textContent;
                frame.className = 'doc-preview-frame';
                frame.addEventListener('load', () => loadingNote.remove(), { once: true });
                modalBody.append(frame);
            }
        };

        const closeModal = () => {
            previewModal.close();
            modalBody.replaceChildren();
        };
        document.addEventListener('click', (event) => {
            const trigger = event.target.closest('[data-preview-trigger]');
            if (!trigger || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }
            const index = getPreviewTriggers().indexOf(trigger);
            if (index < 0) {
                return;
            }
            event.preventDefault();
            renderPreviewAt(index);
            previewModal.showModal();
        });
        prevBtn?.addEventListener('click', () => renderPreviewAt(activePreviewIndex - 1));
        nextBtn?.addEventListener('click', () => renderPreviewAt(activePreviewIndex + 1));
        document.addEventListener('keydown', (event) => {
            if (!previewModal.open) { return; }
            const triggers = getPreviewTriggers();
            if (event.key === 'ArrowLeft' && activePreviewIndex > 0) {
                event.preventDefault();
                renderPreviewAt(activePreviewIndex - 1);
            } else if (event.key === 'ArrowRight' && activePreviewIndex < triggers.length - 1) {
                event.preventDefault();
                renderPreviewAt(activePreviewIndex + 1);
            }
        });
        previewModal.querySelector('[data-preview-modal-close]')?.addEventListener('click', closeModal);
        previewModal.addEventListener('click', (event) => {
            if (event.target === previewModal) { closeModal(); }
        });
        previewModal.addEventListener('cancel', () => {
            modalBody.replaceChildren();
        });
    }
</script>
<?= $this->endSection() ?>
