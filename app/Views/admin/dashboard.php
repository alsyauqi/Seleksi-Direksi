<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Admin<?= $this->endSection() ?>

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
<div class="dashboard-shell">
    <header class="page-header">
        <span class="eyebrow eyebrow-dark">Panel Panitia</span>
        <h1>Verifikasi Kandidat</h1>
        <p>Periksa dokumen persyaratan yang dikirim kandidat dan berikan hasil review per dokumen.</p>
    </header>

    <section class="summary-grid modern-grid">
        <article class="summary-card summary-highlight">
            <span class="label">Jumlah Kandidat</span>
            <span class="value"><?= (int) $totals['candidates'] ?></span>
            <div class="meta">Akun kandidat terdaftar</div>
        </article>
        <article class="summary-card">
            <span class="label">Menunggu Review</span>
            <span class="value"><?= (int) $totals['pending'] ?></span>
            <div class="meta">Dokumen baru diunggah</div>
        </article>
        <article class="summary-card">
            <span class="label">Tidak Memenuhi Syarat</span>
            <span class="value"><?= (int) $totals['revision'] ?></span>
            <div class="meta">Dokumen menunggu perbaikan kandidat</div>
        </article>
    </section>

    <div class="admin-review-layout">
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
                    <p class="empty-state" data-candidate-search-empty hidden>Tidak ada kandidat yang cocok dengan pencarian.</p>
                </div>
            <?php endif; ?>
        </section>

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
                        <p><?= esc($selected['email']) ?> · NIK <?= esc($selected['nik']) ?></p>
                    </div>
                    <span class="status-pill info"><?= $selected['uploaded_count'] ?>/<?= (int) $documentTotal ?> dokumen</span>
                </div>

                <div class="admin-review-summary" aria-label="Ringkasan status dokumen kandidat">
                    <div><strong><?= $selectedReviewCounts['pending'] ?></strong><span>Menunggu review</span></div>
                    <div><strong><?= $selectedReviewCounts['revision'] ?></strong><span>Perlu perbaikan</span></div>
                    <div><strong><?= $selectedReviewCounts['approved'] ?></strong><span>Memenuhi syarat</span></div>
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
                            <p>Informasi yang disimpan kandidat pada tab Daftar Riwayat Hidup.</p>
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
                        <article class="admin-document-card">
                            <div class="admin-document-heading">
                                <div>
                                    <strong><?= (int) $document['id'] + 1 ?>. <?= esc($document['name']) ?></strong>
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
                                    <a href="<?= esc($document['view_url']) ?>" class="btn btn-outline btn-small" target="_blank" rel="noopener noreferrer">Lihat file</a>
                                    <form action="<?= base_url('admin/review') ?>" method="post" class="admin-review-form">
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
</script>
<?= $this->endSection() ?>
