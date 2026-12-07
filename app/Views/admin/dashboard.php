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

<style>
/* ==========================================================================
   ADMIN DASHBOARD — VISIBILITY FIXES
   Kembalikan ke struktur asli + perbaiki visibilitas
   ========================================================================== */

/* Base layout — restore original structure */
.admin-dashboard-shell {
    max-width: 1400px;
    margin: 0 auto;
    padding: var(--s6) var(--s5);
}

/* Header */
.admin-page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: var(--s6);
    padding-bottom: var(--s4);
    border-bottom: 2px solid var(--border-light);
}
.admin-header-content {
    flex: 1;
}
.admin-header-content .eyebrow {
    display: block;
    font-size: var(--text-xs);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--brand);
    margin-bottom: var(--s2);
}
.admin-header-content h1 {
    font-size: var(--text-2xl);
    font-weight: 700;
    color: var(--brand);
    margin-bottom: var(--s2);
}
.admin-header-content p {
    font-size: var(--text-sm);
    color: var(--text-muted);
    margin: 0;
}

/* Summary Cards */
.summary-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--s4);
    margin-bottom: var(--s6);
}
.summary-card {
    background: var(--bg-white);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    padding: var(--s4) var(--s5);
    display: flex;
    align-items: center;
    gap: var(--s3);
}
.summary-card-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.summary-card .label {
    display: block;
    font-size: var(--text-sm);
    font-weight: 500;
    color: var(--text-muted);
    margin-bottom: 2px;
}
.summary-card .value {
    display: block;
    font-size: var(--text-2xl);
    font-weight: 700;
    color: var(--text);
    line-height: 1;
}
.summary-card .meta {
    display: block;
    font-size: var(--text-xs);
    color: var(--text-light);
    margin-top: 4px;
}
.summary-highlight .summary-card-icon { background: var(--brand-soft); color: var(--brand); }
.summary-card-pending .summary-card-icon { background: var(--warning-soft); color: var(--warning); }
.summary-revision-warning .summary-card-icon { background: var(--danger-soft); color: var(--danger); }
.summary-revision-neutral .summary-card-icon { background: var(--success-soft); color: var(--success); }

/* Main Layout */
.admin-review-layout {
    display: grid;
    grid-template-columns: 340px 1fr;
    gap: var(--s5);
    align-items: start;
}

/* Candidate Panel */
.dashboard-panel {
    background: var(--bg-white);
    border: 1px solid var(--border);
    border-radius: var(--r-md);
    overflow: hidden;
}
.panel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: var(--s4) var(--s5);
    border-bottom: 1px solid var(--border-light);
    background: var(--bg-subtle);
}
.panel-header h3 {
    font-size: var(--text-base);
    font-weight: 600;
    color: var(--brand);
    margin: 0;
}
.status-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: var(--text-xs);
    font-weight: 600;
    white-space: nowrap;
}
.status-pill.info { background: var(--info-soft); color: var(--info); }
.status-pill.warning { background: var(--warning-soft); color: var(--warning); }
.status-pill.success { background: var(--success-soft); color: var(--success); }

/* Queue Tools */
.admin-queue-tools {
    padding: var(--s4);
    border-bottom: 1px solid var(--border-light);
}
.admin-queue-tools label {
    display: block;
    font-size: var(--text-xs);
    font-weight: 600;
    color: var(--text-muted);
    margin-bottom: var(--s1);
}
.admin-queue-tools .form-control {
    width: 100%;
    padding: 10px var(--s3);
    border: 1.5px solid var(--border);
    border-radius: var(--r-sm);
    font-size: var(--text-sm);
    font-family: var(--font);
    margin-bottom: var(--s3);
    box-sizing: border-box;
}
.admin-queue-tools .form-control:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(10, 61, 107, 0.1);
}
.admin-queue-filters {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: var(--s3);
    margin-bottom: var(--s3);
}
.admin-queue-filters label {
    font-size: var(--text-xs);
    font-weight: 600;
    color: var(--text-muted);
    margin-bottom: 4px;
    display: block;
}
.admin-queue-filters select {
    width: 100%;
    padding: 8px;
    border: 1.5px solid var(--border);
    border-radius: var(--r-sm);
    font-size: var(--text-xs);
    font-family: var(--font);
    background: var(--bg-white);
    cursor: pointer;
    box-sizing: border-box;
}
.admin-queue-count {
    font-size: var(--text-xs);
    color: var(--text-muted);
    margin: 0;
}

/* Candidate List */
.admin-candidate-list {
    max-height: 500px;
    overflow-y: auto;
}
.admin-candidate-card {
    display: block;
    padding: var(--s3) var(--s4);
    border-bottom: 1px solid var(--border-light);
    text-decoration: none;
    color: inherit;
    transition: background 0.15s ease;
}
.admin-candidate-card:hover {
    background: var(--brand-xsoft);
}
.admin-candidate-card.selected {
    background: var(--brand-soft);
    border-left: 3px solid var(--brand);
}
.admin-candidate-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: var(--s2);
    margin-bottom: 4px;
}
.admin-candidate-heading strong {
    font-size: var(--text-sm);
    font-weight: 600;
    color: var(--text);
}
.admin-candidate-card > span {
    font-size: var(--text-xs);
    color: var(--text-muted);
    display: block;
    margin-bottom: 2px;
}
.admin-candidate-card > small {
    font-size: var(--text-xs);
    color: var(--text-light);
    display: block;
    margin-bottom: 4px;
}
.progress-track {
    height: 6px;
    background: var(--border-light);
    border-radius: 999px;
    overflow: hidden;
}
.progress-fill {
    height: 100%;
    background: var(--brand);
    border-radius: 999px;
}

/* Document Panel */
.admin-document-panel {
    padding: var(--s5);
}
.admin-review-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: var(--s3);
    margin: var(--s4) 0;
    padding: var(--s4);
    background: var(--bg-subtle);
    border-radius: var(--r-md);
}
.review-stat {
    text-align: center;
    padding: var(--s3);
    background: var(--bg-white);
    border-radius: var(--r-sm);
    border: 1px solid var(--border-light);
}
.review-stat strong {
    display: block;
    font-size: var(--text-xl);
    font-weight: 700;
    color: var(--brand);
    line-height: 1;
    margin-bottom: 4px;
}
.review-stat span {
    font-size: var(--text-xs);
    color: var(--text-muted);
}
.review-stat.is-pending strong { color: var(--info); }
.review-stat.is-revision strong { color: var(--warning); }
.review-stat.is-approved strong { color: var(--success); }

/* Tabs */
.candidate-tabs {
    display: flex;
    gap: 0;
    border-bottom: 2px solid var(--border-light);
    margin-bottom: var(--s4);
}
.candidate-tab {
    padding: var(--s3) var(--s4);
    font-size: var(--text-sm);
    font-weight: 500;
    color: var(--text-muted);
    background: transparent;
    border: none;
    border-bottom: 2px solid transparent;
    cursor: pointer;
    transition: all 0.2s ease;
}
.candidate-tab:hover { color: var(--brand); }
.candidate-tab.active {
    color: var(--brand);
    border-bottom-color: var(--brand);
    font-weight: 600;
}

/* Document Group */
.admin-document-group {
    margin-bottom: var(--s5);
}
.admin-document-group .panel-header {
    padding: var(--s3) 0;
    border-bottom: none;
    background: transparent;
}
.admin-document-group .panel-header h3 {
    font-size: var(--text-base);
    font-weight: 600;
    color: var(--brand);
}

/* Document List */
.admin-document-list {
    display: grid;
    gap: var(--s4);
}

/* Document Card — VISIBILITY FIX */
.admin-document-card {
    border: 1.5px solid var(--border);
    border-radius: var(--r-md);
    padding: var(--s4) var(--s5);
    background: var(--bg-white);
    position: relative;
}
.admin-document-card[data-review="approved"] {
    border-left: 4px solid var(--success);
    background: #f0fdf4;
}
.admin-document-card[data-review="revision"] {
    border-left: 4px solid var(--warning);
    background: #fffbeb;
}
.admin-document-card[data-review="pending"] {
    border-left: 4px solid var(--info);
}

.admin-document-heading {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: var(--s3);
    margin-bottom: var(--s3);
}
.admin-document-heading strong {
    font-size: var(--text-sm);
    font-weight: 600;
    color: var(--text);
    line-height: 1.4;
    flex: 1;
}
.admin-document-heading small {
    font-size: var(--text-xs);
    color: var(--text-muted);
    display: block;
    margin-top: 4px;
    line-height: 1.4;
}

/* Document Controls — VISIBILITY FIX */
.admin-document-controls {
    display: grid;
    grid-template-columns: 1fr;
    gap: var(--s3);
    margin-top: var(--s3);
    padding-top: var(--s3);
    border-top: 1px solid var(--border-light);
}
.admin-review-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: var(--s3);
    align-items: start;
}
.admin-review-form .form-control {
    padding: 10px var(--s3);
    border: 1.5px solid var(--border);
    border-radius: var(--r-sm);
    font-size: var(--text-sm);
    font-family: var(--font);
    min-height: 42px;
    box-sizing: border-box;
}
.admin-review-form .form-control:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(10, 61, 107, 0.1);
}
.admin-review-form select {
    appearance: auto;
    -webkit-appearance: auto;
    background: var(--bg-white);
    cursor: pointer;
}
.admin-review-form textarea {
    grid-column: 1 / -1;
    padding: 10px var(--s3);
    border: 1.5px solid var(--border);
    border-radius: var(--r-sm);
    font-size: var(--text-sm);
    font-family: var(--font);
    resize: vertical;
    min-height: 70px;
    max-height: 120px;
    box-sizing: border-box;
}
.admin-review-form textarea:focus {
    outline: none;
    border-color: var(--brand);
    box-shadow: 0 0 0 3px rgba(10, 61, 107, 0.1);
}
.admin-review-form button[type="submit"] {
    padding: 10px var(--s4);
    background: var(--brand);
    color: white;
    border: none;
    border-radius: var(--r-sm);
    font-size: var(--text-sm);
    font-weight: 600;
    font-family: var(--font);
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
    min-height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.admin-review-form button[type="submit"]:hover {
    background: var(--brand-mid);
    transform: translateY(-1px);
    box-shadow: var(--shadow-sm);
}

.doc-review-note {
    margin-top: var(--s3);
    padding: var(--s3);
    background: var(--warning-soft);
    border-left: 3px solid var(--warning);
    border-radius: 0 var(--r-sm) var(--r-sm) 0;
    font-size: var(--text-xs);
    color: var(--text);
    line-height: 1.5;
}

/* DRH Section */
.admin-drh-summary {
    margin-top: var(--s6);
    padding-top: var(--s5);
    border-top: 1px solid var(--border-light);
}
.admin-drh-sections {
    display: grid;
    gap: var(--s4);
}
.admin-drh-section {
    padding: var(--s4);
    border: 1px solid var(--border-light);
    border-radius: var(--r-md);
    background: var(--bg-subtle);
}
.admin-drh-section h4 {
    font-size: var(--text-sm);
    font-weight: 600;
    color: var(--brand);
    margin-bottom: var(--s3);
}
.admin-drh-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: var(--s3) var(--s4);
    margin-bottom: var(--s3);
}
.admin-drh-row dt {
    font-size: var(--text-xs);
    font-weight: 600;
    color: var(--text-muted);
}
.admin-drh-row dd {
    font-size: var(--text-sm);
    color: var(--text);
    margin: 2px 0 0;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: var(--s10) var(--s5);
    color: var(--text-muted);
    background: var(--bg-subtle);
    border: 2px dashed var(--border);
    border-radius: var(--r-md);
}
.empty-state p {
    font-size: var(--text-sm);
    margin-bottom: var(--s4);
}

/* Preview Modal */
.doc-preview-modal {
    border: none;
    border-radius: var(--r-lg);
    max-width: 800px;
    width: 90%;
    max-height: 90vh;
    padding: 0;
    box-shadow: var(--shadow-lg);
}
.doc-preview-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: var(--s4);
    padding: var(--s4) var(--s5);
    border-bottom: 1px solid var(--border-light);
    background: var(--bg-subtle);
}
.doc-preview-title-row {
    display: flex;
    align-items: center;
    gap: var(--s3);
}
.doc-preview-title-row h3 {
    font-size: var(--text-base);
    font-weight: 600;
    color: var(--brand);
    margin: 0;
}
.doc-preview-header small {
    font-size: var(--text-xs);
    color: var(--text-muted);
    margin-left: var(--s4);
}
.doc-preview-actions {
    display: flex;
    gap: var(--s2);
    flex-shrink: 0;
}
.doc-preview-body {
    padding: var(--s5);
    max-height: 70vh;
    overflow: auto;
}
.doc-preview-image {
    max-width: 100%;
    border-radius: var(--r-sm);
}
.doc-preview-frame {
    width: 100%;
    height: 600px;
    border: 1px solid var(--border);
    border-radius: var(--r-sm);
}
.doc-preview-loading {
    text-align: center;
    padding: var(--s6);
    color: var(--text-muted);
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px var(--s4);
    border-radius: var(--r-sm);
    font-size: var(--text-sm);
    font-weight: 600;
    font-family: var(--font);
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    border: 2px solid transparent;
    min-height: 42px;
}
.btn-primary {
    background: var(--brand);
    color: white;
    border-color: var(--brand);
}
.btn-primary:hover {
    background: var(--brand-mid);
    border-color: var(--brand-mid);
}
.btn-outline {
    background: transparent;
    color: var(--brand);
    border-color: var(--brand);
}
.btn-outline:hover {
    background: var(--brand-soft);
}
.btn-small {
    padding: 8px var(--s3);
    min-height: 36px;
    font-size: var(--text-xs);
}

/* Responsive */
@media (max-width: 1024px) {
    .admin-review-layout {
        grid-template-columns: 1fr;
    }
    .summary-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .admin-review-form {
        grid-template-columns: 1fr;
    }
    .admin-drh-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .admin-dashboard-shell {
        padding: var(--s4) var(--s3);
    }
    .summary-grid {
        grid-template-columns: 1fr;
    }
    .admin-queue-filters {
        grid-template-columns: 1fr;
    }
    .admin-review-summary {
        grid-template-columns: 1fr;
    }
    .admin-document-panel {
        padding: var(--s4) var(--s3);
    }
    .admin-document-heading {
        flex-direction: column;
    }
    .doc-preview-header {
        flex-direction: column;
    }
    .doc-preview-actions {
        width: 100%;
    }
}
</style>

<div class="admin-dashboard-shell">
    <header class="admin-page-header">
        <div class="admin-header-content">
            <span class="eyebrow">Panel Panitia</span>
            <h1>Verifikasi Kandidat</h1>
            <p>Periksa dokumen persyaratan yang dikirim kandidat dan berikan hasil review per dokumen.</p>
        </div>
    </header>

    <section class="summary-grid">
        <article class="summary-card summary-highlight">
            <div class="summary-card-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div>
                <span class="label">Jumlah Kandidat</span>
                <span class="value"><?= (int) $totals['candidates'] ?></span>
                <span class="meta">Akun kandidat terdaftar</span>
            </div>
        </article>
        <article class="summary-card summary-card-pending">
            <div class="summary-card-icon">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                </svg>
            </div>
            <div>
                <span class="label">Menunggu Review</span>
                <span class="value"><?= (int) $totals['pending'] ?></span>
                <span class="meta">Dokumen baru diunggah</span>
            </div>
        </article>
        <article class="summary-card <?= (int) $totals['revision'] > 0 ? 'summary-revision-warning' : 'summary-revision-neutral' ?>">
            <div class="summary-card-icon">
                <?php if ((int) $totals['revision'] > 0): ?>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <?php else: ?>
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <?php endif; ?>
            </div>
            <div>
                <span class="label">Tidak Memenuhi Syarat</span>
                <span class="value"><?= (int) $totals['revision'] ?></span>
                <span class="meta">Dokumen menunggu perbaikan kandidat</span>
            </div>
        </article>
    </section>

    <div class="admin-review-layout">
        <!-- Left: Candidate List -->
        <section class="dashboard-panel">
            <div class="panel-header">
                <h3>Daftar Kandidat</h3>
                <span class="status-pill info"><?= count($candidates) ?> kandidat</span>
            </div>

            <?php if ($candidates === []): ?>
                <div class="empty-state">Belum ada kandidat yang mendaftar.</div>
            <?php else: ?>
                <div class="admin-queue-tools">
                    <label for="candidate-search">Cari kandidat</label>
                    <input id="candidate-search" class="form-control" type="search" placeholder="Nama, e-mail, atau NIK" autocomplete="off" data-candidate-search>
                    <div class="admin-queue-filters">
                        <div>
                            <label for="candidate-status-filter">Status dokumen</label>
                            <select id="candidate-status-filter" class="form-control" data-candidate-status-filter>
                                <option value="all">Semua status</option>
                                <option value="pending">Menunggu review</option>
                                <option value="revision">Perlu perbaikan</option>
                                <option value="incomplete">Belum lengkap</option>
                            </select>
                        </div>
                        <div>
                            <label for="candidate-position-filter">Jabatan</label>
                            <select id="candidate-position-filter" class="form-control" data-candidate-position-filter>
                                <option value="all">Semua jabatan</option>
                                <?php foreach ($candidatePositions as $position): ?>
                                    <option value="<?= esc($position) ?>"><?= esc($position) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <p class="admin-queue-count" data-candidate-search-count aria-live="polite"><?= count($candidates) ?> kandidat ditampilkan</p>
                </div>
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
                                <strong><?= esc($candidate['fullname']) ?></strong>
                                <span class="status-pill <?= $candidate['revision_count'] > 0 ? 'warning' : ($candidate['progress'] === 100 ? 'success' : 'info') ?>">
                                    <?= $candidate['revision_count'] > 0 ? 'Tidak Memenuhi Syarat' : ($candidate['progress'] === 100 ? 'Lengkap' : 'Belum Lengkap') ?>
                                </span>
                            </div>
                            <span><?= esc($candidate['email']) ?></span>
                            <small>NIK <?= esc($candidate['nik']) ?> · <?= $candidate['uploaded_count'] ?>/<?= (int) $candidate['document_total'] ?> dokumen</small>
                            <div class="progress-track" role="progressbar" aria-label="Kelengkapan dokumen <?= esc($candidate['fullname']) ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) $candidate['progress'] ?>"><span class="progress-fill" style="width: <?= $candidate['progress'] ?>%"></span></div>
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
                <div class="panel-header">
                    <h3>Detail Review</h3>
                </div>
                <div class="empty-state">Pilih kandidat untuk melihat dokumen dan memberikan hasil review.</div>
            <?php else: ?>
                <div class="panel-header">
                    <div>
                        <h3><?= esc($selected['fullname']) ?></h3>
                        <p style="font-size: var(--text-xs); color: var(--text-muted); margin: 4px 0 0;"><?= ! empty($selected['position']) ? esc($selected['position']) . ' · ' : '' ?><?= esc($selected['email']) ?> · NIK <?= esc($selected['nik']) ?></p>
                    </div>
                    <span class="status-pill info"><?= $selected['uploaded_count'] ?>/<?= (int) $documentTotal ?> dokumen</span>
                </div>

                <div class="admin-review-summary" aria-label="Ringkasan status dokumen kandidat">
                    <div class="review-stat is-pending"><strong><?= $selectedReviewCounts['pending'] ?></strong><span>Menunggu review</span></div>
                    <div class="review-stat is-revision"><strong><?= $selectedReviewCounts['revision'] ?></strong><span>Perlu perbaikan</span></div>
                    <div class="review-stat is-approved"><strong><?= $selectedReviewCounts['approved'] ?></strong><span>Memenuhi syarat</span></div>
                </div>

                <nav class="candidate-tabs" role="tablist" aria-label="Data kandidat" data-admin-tabs>
                    <button type="button" class="candidate-tab" id="admin-tab-drh" role="tab" aria-selected="false" aria-controls="admin-panel-drh" tabindex="-1" data-admin-tab="drh">Data Pribadi &amp; DRH</button>
                    <button type="button" class="candidate-tab active" id="admin-tab-documents" role="tab" aria-selected="true" aria-controls="admin-panel-personal admin-panel-required" tabindex="0" data-admin-tab="documents">Dokumen &amp; Review</button>
                </nav>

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
                            <p style="font-size: var(--text-xs); color: var(--text-muted); margin: 4px 0 0;">Informasi yang disimpan kandidat pada tab Daftar Riwayat Hidup.</p>
                        </div>
                    </div>
                    <?php if ($drhData === []): ?>
                        <div class="empty-state">Kandidat belum menyimpan data DRH.</div>
                    <?php else: ?>
                        <div class="admin-drh-sections">
                            <?php foreach ($drhData as $sectionKey => $sectionValues): ?>
                                <article class="admin-drh-section">
                                    <h4><?= esc($drhSectionTitles[$sectionKey] ?? ucwords(str_replace('_', ' ', $sectionKey))) ?></h4>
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
                                'approved' => 'Memenuhi Syarat',
                                'revision' => 'Tidak Memenuhi Syarat',
                                'pending' => 'Menunggu Review',
                                default => 'Belum Diunggah',
                            };
                            $statusClass = match ($document['review_status']) {
                                'approved' => 'success',
                                'revision' => 'warning',
                                'pending' => 'info',
                                default => 'status-muted',
                            };
                        ?>
                        <article class="admin-document-card" data-review="<?= esc($document['review_status']) ?>">
                            <div class="admin-document-heading">
                                <div>
                                    <strong><?= (int) $document['display_number'] ?>. <?= esc($document['name']) ?></strong>
                                    <?php if ($document['uploaded']): ?>
                                        <small><?= esc($document['filename']) ?> · <?= esc($document['uploaded_at']) ?></small>
                                    <?php else: ?>
                                        <small>Kandidat belum mengunggah dokumen ini.</small>
                                    <?php endif; ?>
                                </div>
                                <span class="status-pill <?= $statusClass ?>"><?= $statusLabel ?></span>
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
                                       data-preview-status-class="<?= esc($statusClass) ?>">Pratinjau</a>
                                    <form action="<?= base_url('admin/review') ?>" method="post" class="admin-review-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="candidate_id" value="<?= (int) $selected['id'] ?>">
                                        <input type="hidden" name="document_key" value="<?= (int) $document['id'] ?>">
                                        <input type="hidden" name="return_tab" value="<?= esc($panelKey) ?>">
                                        <label class="sr-only" for="review-action-<?= (int) $document['id'] ?>">Keputusan review</label>
                                        <select id="review-action-<?= (int) $document['id'] ?>" name="action" class="form-control review-action" required>
                                            <option value="" <?= in_array($document['review_status'], ['pending', 'not_uploaded'], true) ? 'selected' : '' ?> disabled>Pilih hasil review</option>
                                            <option value="approved" <?= $document['review_status'] === 'approved' ? 'selected' : '' ?>>Memenuhi Syarat</option>
                                            <option value="revision" <?= $document['review_status'] === 'revision' ? 'selected' : '' ?>>Tidak Memenuhi Syarat</option>
                                        </select>
                                        <label class="sr-only" for="review-note-<?= (int) $document['id'] ?>">Catatan untuk kandidat</label>
                                        <textarea id="review-note-<?= (int) $document['id'] ?>" name="review_note" class="form-control review-note" rows="2" placeholder="Alasan tidak memenuhi syarat wajib diisi"><?= esc($document['review_status'] === 'revision' ? $document['review_note'] : '') ?></textarea>
                                        <button type="submit" class="btn btn-primary btn-small">Simpan Review</button>
                                    </form>
                                </div>
                                <?php if ($document['review_status'] === 'revision' && $document['review_note']): ?>
                                    <p class="doc-review-note"><strong>Catatan tersimpan:</strong> <?= esc($document['review_note']) ?></p>
                                <?php endif; ?>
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
        const updateRequirement = () => {
            note.required = action.value === 'revision';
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
        previewModal.addEventListener('cancel', () => { modalBody.replaceChildren(); });
    }
</script>
<?= $this->endSection() ?>
