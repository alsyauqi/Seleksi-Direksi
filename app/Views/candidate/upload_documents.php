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

        <div class="status-tabs" aria-label="Filter dokumen">
            <button type="button" class="status-tab active" data-filter="all">Semua</button>
            <button type="button" class="status-tab" data-filter="pending">Belum Upload</button>
            <button type="button" class="status-tab" data-filter="uploaded">Sudah Upload</button>
        </div>

        <form action="<?= base_url('candidate/documents') ?>" method="POST" enctype="multipart/form-data" class="formal-doc-form">
            <?php foreach ($documents as $document): ?>
                <?php $docFile = rawurlencode($document['file']); ?>
                <div class="formal-doc-row" data-status="<?= $document['uploaded'] ? 'uploaded' : 'pending' ?>" data-uploaded="<?= $document['uploaded'] ? '1' : '0' ?>">
                    <div class="formal-doc-left">
                        <div class="formal-doc-label-wrap">
                            <span class="formal-doc-label"><?= esc($document['name']) ?></span>
                            <small class="formal-doc-note">Surat wajib yang harus diunggah</small>
                        </div>
                        <div class="formal-doc-meta">
                            <span class="upload-status <?= $document['uploaded'] ? 'status-success' : 'status-pending' ?>" data-saved-status="<?= esc($document['review_status']) ?>">
                                        <?= $document['uploaded'] ? esc(ucfirst($document['review_status'] === 'pending' ? 'menunggu review' : ($document['review_status'] === 'approved' ? 'valid' : ($document['review_status'] === 'revision' ? 'perlu revisi' : 'selesai')))) : 'Belum' ?>
                            </span>
                            <span class="selected-file-name" data-saved-name="<?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?>"><?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?></span>
                        </div>
                    </div>

                    <div class="formal-doc-actions">
                        <a href="<?= base_url($docFile) ?>" class="btn btn-secondary" target="_blank" rel="noopener noreferrer" download>
                            Unduh Form
                        </a>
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
                            <input type="file" class="file-input" name="documents[<?= (int) $document['id'] ?>]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <span>Pilih file</span>
                        </label>
                    </div>
                    <?php if (! empty($document['review_note'])): ?>
                        <p class="doc-review-note"><strong>Catatan admin:</strong> <?= esc($document['review_note']) ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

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
            statusTabs.forEach((item) => item.classList.toggle('active', item === tab));

            docRows.forEach((row) => {
                const status = row.dataset.status;
                const visible = filter === 'all' || status === filter;
                row.style.display = visible ? 'flex' : 'none';
            });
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
                status.textContent = 'Siap diunggah';
                status.classList.add('status-success');
                status.classList.remove('status-pending');
                selectedName.textContent = fileName;
            } else {
                const isUploaded = row.dataset.uploaded === '1';
                const savedStatus = status.dataset.savedStatus;
                status.textContent = isUploaded
                    ? (savedStatus === 'approved' ? 'Valid' : (savedStatus === 'revision' ? 'Perlu Revisi' : 'Menunggu Review'))
                    : 'Belum';
                status.classList.toggle('status-success', isUploaded);
                status.classList.toggle('status-pending', !isUploaded);
                selectedName.textContent = selectedName.dataset.savedName;
            }
        });
    });
</script>
<?= $this->endSection() ?>
