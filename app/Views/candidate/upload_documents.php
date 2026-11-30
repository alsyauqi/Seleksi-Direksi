<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Unggah Dokumen - Dashboard Kandidat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="formal-upload-shell">
    <header class="formal-page-header">
        <div>
            <span class="eyebrow eyebrow-dark">Dokumen Persyaratan</span>
            <h1>Unggah Dokumen Wajib</h1>
        </div>
        <a href="<?= base_url('candidate') ?>" class="btn btn-outline">Kembali ke Dashboard</a>
    </header>

    <section class="formal-upload-panel">
        <div class="formal-top-summary">
            <div>
                <p class="summary-label">Status kelengkapan</p>
                <h2><?= $documents ? 'Lanjutkan pengisian dokumen' : 'Dokumen belum diunggah' ?></h2>
            </div>
            <span class="status-pill <?= $completedCount === count($documents) ? 'success' : 'status-muted' ?>"><?= $completedCount === count($documents) ? 'Selesai' : 'Belum' ?></span>
        </div>

        <div class="formal-progress-wrap">
            <div class="formal-progress-meta">
                <span>Progress upload</span>
                <strong><?= $progressPercent ?>%</strong>
            </div>
            <div class="progress-track"><span class="progress-fill" style="width: <?= $progressPercent ?>%"></span></div>
        </div>

        <div class="status-tabs" role="group" aria-label="Filter dokumen">
            <button type="button" class="status-tab active" data-filter="all" aria-pressed="true">Semua</button>
            <button type="button" class="status-tab" data-filter="pending" aria-pressed="false">Belum Upload</button>
            <button type="button" class="status-tab" data-filter="uploaded" aria-pressed="false">Sudah Upload</button>
        </div>

        <form action="<?= base_url('candidate/documents') ?>" method="POST" enctype="multipart/form-data" class="formal-doc-form">
            <?= csrf_field() ?>
            <?php foreach ($documents as $document): ?>
                <div class="formal-doc-row" data-status="<?= $document['uploaded'] ? 'uploaded' : 'pending' ?>" data-uploaded="<?= $document['uploaded'] ? '1' : '0' ?>" data-review="<?= $document['uploaded'] ? esc($document['review_status']) : 'none' ?>">
                    <div class="formal-doc-left">
                        <div class="formal-doc-label-wrap">
                            <span class="formal-doc-label"><?= (int) $document['display_number'] ?>. <?= esc($document['name']) ?></span>
                            <small class="formal-doc-note">Dokumen wajib · Maks. <?= (int) $document['max_size_mb'] ?> MB</small>
                        </div>
                        <div class="formal-doc-meta">
                            <span class="upload-status <?= ! $document['uploaded'] ? 'status-pending' : ($document['review_status'] === 'revision' ? 'status-warning' : ($document['review_status'] === 'approved' ? 'status-success' : 'status-review')) ?>" data-saved-status="<?= esc($document['review_status']) ?>" data-saved-state="<?= $document['uploaded'] ? esc($document['review_status']) : 'not_uploaded' ?>" aria-live="polite">
                                        <?= $document['uploaded'] ? esc($document['review_status'] === 'pending' ? 'Sudah Upload' : ($document['review_status'] === 'approved' ? 'Memenuhi Syarat' : ($document['review_status'] === 'revision' ? 'Tidak Memenuhi Syarat' : 'Selesai'))) : 'Belum' ?>
                            </span>
                            <span class="selected-file-name" data-saved-name="<?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?>"><?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?></span>
                        </div>
                    </div>

                    <div class="formal-doc-actions">
                        <?php if ($document['generated']): ?>
                            <a href="<?= base_url('candidate/download-drh') ?>" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">
                                Unduh PDF Terisi Otomatis
                            </a>
                            <a href="<?= base_url(rawurlencode($document['file'])) ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer" download>
                                Unduh Form Kosong
                            </a>
                        <?php elseif ($document['file']): ?>
                            <a href="<?= base_url(rawurlencode($document['file'])) ?>" class="btn btn-secondary" target="_blank" rel="noopener noreferrer" download>
                                Unduh Form
                            </a>
                        <?php endif; ?>
                        <?php if ($document['uploaded'] && ! empty($document['preview_url'])): ?>
                            <a href="<?= $document['preview_url'] ?>" class="btn btn-outline" target="_blank" rel="noopener noreferrer">
                                Lihat file
                            </a>
                        <?php endif; ?>
                        <div class="file-preview-box">
                            <span>Pratinjau</span>
                            <strong><?= esc($document['original_name'] ?? 'Belum pilih file') ?></strong>
                        </div>
                        <label class="file-picker">
                            <input type="file" class="file-input" name="documents[<?= (int) $document['id'] ?>]" accept="<?= esc($document['accept']) ?>" data-max-size="<?= (int) $document['max_size_mb'] ?>">
                            <span>Pilih file</span>
                        </label>
                    </div>
                    <?php if (! empty($document['review_note'])): ?>
                        <p class="doc-review-note"><strong>Catatan admin:</strong> <?= esc($document['review_note']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <p class="empty-state" data-filter-empty hidden>Tidak ada dokumen pada kategori filter ini.</p>

            <div class="formal-submit-row">
                <button type="submit" class="btn btn-primary">Upload semua dokumen</button>
            </div>
        </form>
    </section>
</div>

<script>
    const statusTabs = document.querySelectorAll('.status-tab');
    const docRows = document.querySelectorAll('.formal-doc-row');

    statusTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const filter = tab.dataset.filter;
            statusTabs.forEach((item) => {
                item.classList.toggle('active', item === tab);
                item.setAttribute('aria-pressed', item === tab ? 'true' : 'false');
            });

            let visibleCount = 0;
            docRows.forEach((row) => {
                const status = row.dataset.status;
                const visible = filter === 'all' || status === filter;
                row.style.display = visible ? 'flex' : 'none';
                if (visible) {
                    visibleCount++;
                }
            });
            const emptyState = document.querySelector('[data-filter-empty]');
            if (emptyState) {
                emptyState.hidden = visibleCount > 0;
            }
        });
    });

    document.querySelectorAll('.file-input').forEach((input) => {
        input.addEventListener('change', function () {
            const row = this.closest('.formal-doc-row');
            const previewText = row.querySelector('.file-preview-box strong');
            const fileName = this.files && this.files.length ? this.files[0].name : 'Belum pilih file';
            previewText.textContent = fileName;

            const status = row.querySelector('.upload-status');
            const selectedName = row.querySelector('.selected-file-name');
            if (this.files && this.files.length) {
                const maxSizeMb = Number(this.dataset.maxSize);
                if (this.files[0].size > maxSizeMb * 1024 * 1024) {
                    this.setCustomValidity('Ukuran file melewati batas ' + maxSizeMb + ' MB.');
                    status.textContent = 'File terlalu besar';
                    status.classList.remove('status-success', 'status-warning', 'status-review');
                    status.classList.add('status-pending');
                    this.reportValidity();
                    return;
                }
                this.setCustomValidity('');
                status.textContent = 'Siap diunggah';
                status.classList.add('status-success');
                status.classList.remove('status-pending', 'status-warning', 'status-review');
                selectedName.textContent = fileName;
            } else {
                this.setCustomValidity('');
                const isUploaded = row.dataset.uploaded === '1';
                const savedStatus = status.dataset.savedStatus;
                status.textContent = isUploaded
                    ? (savedStatus === 'approved' ? 'Memenuhi Syarat' : (savedStatus === 'revision' ? 'Tidak Memenuhi Syarat' : 'Sudah Upload'))
                    : 'Belum';
                status.classList.toggle('status-success', status.dataset.savedState === 'approved');
                status.classList.toggle('status-warning', status.dataset.savedState === 'revision');
                status.classList.toggle('status-review', isUploaded && status.dataset.savedState === 'pending');
                status.classList.toggle('status-pending', status.dataset.savedState === 'not_uploaded');
                selectedName.textContent = selectedName.dataset.savedName;
            }
        });
    });
</script>
<?= $this->endSection() ?>
