<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$selectedReviewCounts = ['pending' => 0, 'revision' => 0, 'approved' => 0];
foreach ($selectedDocuments as $selectedDocument) {
    if (isset($selectedReviewCounts[$selectedDocument['review_status']])) {
        $selectedReviewCounts[$selectedDocument['review_status']]++;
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
        <article class="summary-card summary-card-pending admin-stat-card">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div class="summary-card-body">
                <span class="label">Menunggu Review</span>
                <span class="value"><?= (int) $totals['pending'] ?></span>
                <div class="meta">Dokumen baru diunggah</div>
            </div>
        </article>
        <article class="summary-card <?= (int) $totals['revision'] > 0 ? 'summary-revision-warning' : 'summary-revision-neutral' ?> admin-stat-card">
            <div class="summary-card-icon" aria-hidden="true">
                <?php if ((int) $totals['revision'] > 0): ?>
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <?php else: ?>
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <?php endif; ?>
            </div>
            <div class="summary-card-body">
                <span class="label">Tidak lengkap</span>
                <span class="value"><?= (int) $totals['revision'] ?></span>
                <div class="meta">Berkas perlu dilengkapi kandidat</div>
            </div>
        </article>
        <article class="summary-card summary-card-approved admin-stat-card">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="9 11 12 14 22 4"/>
                </svg>
            </div>
            <div class="summary-card-body">
                <span class="label">Disetujui</span>
                <span class="value"><?= (int) $totals['uploaded'] ?></span>
                <div class="meta">Berkas telah dilengkapi</div>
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
                        <input id="candidate-search" class="form-control search-input" type="search" placeholder="Cari nama, email, atau NIK..." autocomplete="off" data-candidate-search>
                    </div>
                    <div class="admin-queue-filters">
                        <div class="filter-group">
                            <label for="candidate-status-filter">Status</label>
                            <select id="candidate-status-filter" class="form-control filter-select" data-candidate-status-filter>
                                <option value="all">Semua status</option>
                                <option value="pending">Menunggu review</option>
                                <option value="revision">Tidak lengkap</option>
                                <option value="incomplete">Belum lengkap</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="candidate-position-filter">Jabatan</label>
                            <select id="candidate-position-filter" class="form-control filter-select" data-candidate-position-filter>
                                <option value="all">Semua jabatan</option>
                                <?php foreach ($candidatePositions as $position): ?>
                                    <option value="<?= esc($position) ?>"><?= esc($position) ?></option>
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
                           href="<?= base_url('admin?candidate=' . $candidate['id']) ?>"
                           data-candidate-search-item="<?= esc($candidate['fullname'] . ' ' . $candidate['email'] . ' ' . $candidate['nik']) ?>"
                           data-candidate-status="<?= esc(implode(' ', array_filter([
                               $candidate['pending_count'] > 0 ? 'pending' : '',
                               $candidate['revision_count'] > 0 ? 'revision' : '',
                               $candidate['uploaded_count'] < $candidate['document_total'] ? 'incomplete' : '',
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
                                <span class="status-pill <?= $candidate['revision_count'] > 0 ? 'warning' : ($candidate['progress'] === 100 ? 'success' : 'info') ?>">
                                    <?= $candidate['revision_count'] > 0 ? '⚠ Perlu Revisi' : ($candidate['progress'] === 100 ? '✓ Lengkap' : '◷ Belum Lengkap') ?>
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
                        <h3>
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 6px;">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                            </svg>
                            Detail Review
                        </h3>
                        <div class="selected-candidate-meta">
                            <strong><?= esc($selected['fullname']) ?></strong>
                            <?php if (! empty($selected['position'])): ?>
                                <span class="meta-badge"><?= esc($selected['position']) ?></span>
                            <?php endif; ?>
                            <span><?= esc($selected['email']) ?></span>
                            <span class="meta-divider">·</span>
                            <small>NIK <?= esc($selected['nik']) ?></small>
                        </div>
                    </div>
                    <span class="status-pill info"><?= $selected['uploaded_count'] ?>/<?= (int) $documentTotal ?> dokumen</span>
                </div>

                <!-- Review Summary -->
                <div class="admin-review-summary" aria-label="Ringkasan status dokumen kandidat">
                    <div class="review-stat is-pending">
                        <strong><?= $selectedReviewCounts['pending'] ?></strong>
                        <span>Menunggu</span>
                    </div>
                    <div class="review-stat is-revision">
                        <strong><?= $selectedReviewCounts['revision'] ?></strong>
                        <span>Revisi</span>
                    </div>
                    <div class="review-stat is-approved">
                        <strong><?= $selectedReviewCounts['approved'] ?></strong>
                        <span>Disetujui</span>
                    </div>
                </div>

                <!-- Tabs -->
                <nav class="candidate-tabs" role="tablist" aria-label="Data kandidat" data-admin-tabs>
                    <button type="button" class="candidate-tab" id="admin-tab-drh" role="tab" aria-selected="false" aria-controls="admin-panel-drh" tabindex="-1" data-admin-tab="drh">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                        Data Pribadi & DRH
                    </button>
                    <button type="button" class="candidate-tab active" id="admin-tab-documents" role="tab" aria-selected="true" aria-controls="admin-panel-personal admin-panel-required" tabindex="0" data-admin-tab="documents">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 4px;">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                        Dokumen & Review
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
                                                'approved' => 'Berkas telah dilengkapi',
                                                'revision' => 'Tidak lengkap',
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
                                                'approved' => '✓',
                                                'revision' => '⚠',
                                                'pending' => '◷',
                                                default => '—',
                                            };
                                        ?>
                                        <article class="admin-document-card" data-review="<?= esc($document['review_status']) ?>">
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
                                                <span class="status-pill <?= $statusClass ?>"><?= $statusIcon ?> <?= $statusLabel ?></span>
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
                                                    <form action="<?= base_url('admin/review') ?>" method="post" class="admin-review-form">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="candidate_id" value="<?= (int) $selected['id'] ?>">
                                                        <input type="hidden" name="document_key" value="<?= (int) $document['id'] ?>">
                                                        <input type="hidden" name="return_tab" value="<?= esc($panelKey) ?>">
                                                        <div class="review-form-fields">
                                                            <select id="review-action-<?= (int) $document['id'] ?>" name="action" class="form-control review-action" aria-controls="review-note-field-<?= (int) $document['id'] ?>" required>
                                                                <option value="" <?= in_array($document['review_status'], ['pending', 'not_uploaded'], true) ? 'selected' : '' ?> disabled>Pilih hasil review</option>
                                                                <option value="approved" <?= $document['review_status'] === 'approved' ? 'selected' : '' ?>>✓ Berkas telah dilengkapi</option>
                                                                <option value="revision" <?= $document['review_status'] === 'revision' ? 'selected' : '' ?>>⚠ Tidak lengkap</option>
                                                            </select>
                                                            <div id="review-note-field-<?= (int) $document['id'] ?>" class="review-note-field" <?= $document['review_status'] === 'revision' ? '' : 'hidden' ?>>
                                                                <label for="review-note-<?= (int) $document['id'] ?>">Catatan untuk kandidat <span>(wajib jika berkas tidak lengkap)</span></label>
                                                                <textarea id="review-note-<?= (int) $document['id'] ?>" name="review_note" class="form-control review-note" rows="8" placeholder="Jelaskan dokumen atau bagian yang perlu dilengkapi..." aria-describedby="review-note-help-<?= (int) $document['id'] ?>" <?= $document['review_status'] === 'revision' ? 'required' : '' ?>><?= esc($document['review_status'] === 'revision' ? $document['review_note'] : '') ?></textarea>
                                                                <small id="review-note-help-<?= (int) $document['id'] ?>" class="review-note-help">Catatan ini akan dikirim kepada kandidat agar perbaikan dapat dilakukan dengan jelas.</small>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary btn-small">
                                                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                                                Simpan
                                                            </button>
                                                        </div>
                                                    </form>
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
    const adminTabs = document.querySelectorAll('[data-admin-tab]');
    const adminPanels = document.querySelectorAll('[data-admin-panel]');
    const activateAdminTab = (tabKey, updateHash = true) => {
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
            history.replaceState(null, '', '#admin-' + tabKey);
        }
    };
    adminTabs.forEach((tab) => {
        tab.addEventListener('click', () => activateAdminTab(tab.dataset.adminTab));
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
    const adminTabExists = Array.from(adminPanels).some((panel) => panel.dataset.adminPanel === requestedAdminTab);
    activateAdminTab(adminTabExists ? requestedAdminTab : 'documents', false);

    const candidateSearch = document.querySelector('[data-candidate-search]');
    const candidateStatusFilter = document.querySelector('[data-candidate-status-filter]');
    const candidatePositionFilter = document.querySelector('[data-candidate-position-filter]');
    if (candidateSearch && candidateStatusFilter && candidatePositionFilter) {
        const queueItems = Array.from(document.querySelectorAll('[data-candidate-search-item]'));
        const visibleCount = document.querySelector('[data-candidate-search-count]');
        const noMatches = document.querySelector('[data-candidate-search-empty]');
        const filterCandidates = () => {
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
        };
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
    }

    document.querySelectorAll('.admin-review-form').forEach((form) => {
        const action = form.querySelector('.review-action');
        const note = form.querySelector('.review-note');
        const noteField = form.querySelector('.review-note-field');
        const updateRequirement = () => {
            const needsNote = action.value === 'revision';
            noteField.hidden = !needsNote;
            note.required = needsNote;
            if (!needsNote) {
                note.value = '';
            }
        };
        action.addEventListener('change', updateRequirement);
        updateRequirement();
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
        const triggers = Array.from(document.querySelectorAll('[data-preview-trigger]'));
        let activePreviewIndex = -1;

        const renderPreviewAt = (index) => {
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
        triggers.forEach((trigger, index) => {
            trigger.addEventListener('click', (event) => {
                if (event.metaKey || event.ctrlKey || event.shiftKey) { return; }
                event.preventDefault();
                renderPreviewAt(index);
                previewModal.showModal();
            });
        });
        prevBtn?.addEventListener('click', () => renderPreviewAt(activePreviewIndex - 1));
        nextBtn?.addEventListener('click', () => renderPreviewAt(activePreviewIndex + 1));
        document.addEventListener('keydown', (event) => {
            if (!previewModal.open) { return; }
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
