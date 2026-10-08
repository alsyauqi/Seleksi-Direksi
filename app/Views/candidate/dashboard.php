<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Kandidat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$uploadedCount = 0;
foreach ($documents as $document) {
    if (! empty($document['filename'])) {
        $uploadedCount++;
    }
}
$progressPercent = count($documents) ? round(($uploadedCount / count($documents)) * 100) : 0;
?>
<div class="dashboard-shell">
    <header class="page-header">
        <span class="eyebrow eyebrow-dark">Portal Kandidat</span>
        <h1>Selamat Datang, <?= esc($candidate['name']) ?></h1>
        <p>Kelola dokumen persyaratan dan pantau hasil verifikasi admin pada halaman ini.</p>
    </header>

    <section class="summary-grid modern-grid">
        <article class="summary-card summary-highlight">
            <span class="label">Progress Upload</span>
            <span class="value" data-upload-progress><?= $progressPercent ?>%</span>
            <div class="meta"><?= $uploadedCount ?> dari <?= count($documents) ?> dokumen sudah tersimpan</div>
            <div class="progress-track"><span class="progress-fill" data-upload-fill style="width: <?= $progressPercent ?>%"></span></div>
        </article>

        <article class="summary-card">
            <span class="label">Dokumen Wajib</span>
            <span class="value"><?= count($documents) ?></span>
            <div class="meta">Total form yang harus dilengkapi</div>
        </article>

        <article class="summary-card">
            <span class="label">Tahap Seleksi</span>
            <span class="value"><?= $revisionCount > 0 ? $revisionCount . ' Revisi' : 'Admin' ?></span>
            <div class="meta"><?= $revisionCount > 0 ? 'Dokumen perlu diperbaiki' : 'Verifikasi administrasi' ?></div>
        </article>
    </section>

    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Dokumen Wajib</h3>
            <span class="status-pill <?= $progressPercent === 100 ? 'success' : 'status-muted' ?>"><?= $progressPercent === 100 ? 'Lengkap' : 'Belum Lengkap' ?></span>
        </div>

        <div class="status-tabs" aria-label="Filter dokumen">
            <button type="button" class="status-tab active" data-filter="all">Semua</button>
            <button type="button" class="status-tab" data-filter="pending">Belum Upload</button>
            <button type="button" class="status-tab" data-filter="uploaded">Sudah Upload</button>
        </div>

        <form action="<?= base_url('candidate/documents') ?>" method="post" enctype="multipart/form-data" class="doc-upload-form">
            <div class="doc-upload-grid">
                <?php foreach ($documents as $document): ?>
                    <?php $docFile = rawurlencode($document['file']); ?>
                    <div class="doc-upload-item" data-status="<?= $document['uploaded'] ? 'uploaded' : 'pending' ?>" data-uploaded="<?= $document['uploaded'] ? '1' : '0' ?>">
                        <div class="doc-header-row">
                            <div>
                                <span class="doc-label"><?= esc($document['name']) ?></span>
                                <small class="doc-meta">Dokumen persyaratan wajib</small>
                            </div>
                            <a href="<?= base_url($docFile) ?>" class="link-inline" target="_blank" rel="noopener noreferrer" download>
                                Download
                            </a>
                        </div>

                        <div class="doc-upload-status-row">
                            <span class="upload-status <?= $document['uploaded'] ? 'status-success' : 'status-pending' ?>" data-saved-label="<?= $document['uploaded'] ? esc($document['review_status'] === 'pending' ? 'Menunggu review' : ($document['review_status'] === 'approved' ? 'Valid' : 'Perlu revisi')) : 'Belum' ?>">
                                <?= $document['uploaded'] ? esc($document['review_status'] === 'pending' ? 'Menunggu review' : ($document['review_status'] === 'approved' ? 'Valid' : 'Perlu revisi')) : 'Belum' ?>
                            </span>
                            <span class="selected-file-name"><?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?></span>
                        </div>

                        <?php if (! empty($document['review_note'])): ?>
                            <p class="doc-review-note"><strong>Catatan admin:</strong> <?= esc($document['review_note']) ?></p>
                        <?php endif; ?>

                        <?php if (! empty($document['filename']) && ! empty($document['preview_url'])): ?>
                            <div class="doc-upload-actions">
                                <a href="<?= $document['preview_url'] ?>" class="btn btn-outline btn-small" target="_blank" rel="noopener noreferrer">Lihat file</a>
                            </div>
                        <?php endif; ?>

                        <div class="doc-upload-control">
                            <input type="file" name="documents[<?= (int) $document['id'] ?>]" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="action-row">
                <button type="submit" class="btn btn-primary">Unggah Dokumen</button>
                <a href="<?= base_url('candidate/documents') ?>" class="btn btn-secondary">Halaman Detail Upload</a>
                <a href="<?= base_url('/') ?>" class="btn btn-outline">Kembali ke Beranda</a>
            </div>
        </form>
    </section>

    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Status Seleksi</h3>
            <span class="status-pill <?= $revisionCount > 0 ? 'warning' : ($progressPercent === 100 ? 'success' : 'info') ?>">
                <?= $revisionCount > 0 ? 'Perlu Revisi' : ($progressPercent === 100 ? 'Menunggu Review Admin' : 'Lengkapi Dokumen') ?>
            </span>
        </div>

        <ul class="activity-list">
            <li>
                <span>Pendaftaran</span>
                <small>Akun aktif: <?= esc($candidate['email']) ?></small>
            </li>
            <li>
                <span>Verifikasi Administrasi</span>
                <small><?= $uploadedCount ?> dari <?= count($documents) ?> dokumen diterima</small>
            </li>
            <li>
                <span>Perbaikan Dokumen</span>
                <small><?= $revisionCount ?> dokumen perlu revisi</small>
            </li>
        </ul>
    </section>
</div>

<script>
    const fileInputs = document.querySelectorAll('input[type="file"][name^="documents["]');
    const totalDocs = fileInputs.length;

    function updateUploadSummary() {
        fileInputs.forEach((input) => {
            const item = input.closest('.doc-upload-item');
            const statusEl = item.querySelector('.upload-status');
            const fileNameEl = item.querySelector('.selected-file-name');

            if (input.files && input.files.length > 0) {
                statusEl.textContent = 'Siap diunggah';
                statusEl.classList.add('status-success');
                statusEl.classList.remove('status-pending');
                fileNameEl.textContent = input.files[0].name;
            } else {
                const isUploaded = item.dataset.uploaded === '1';
                statusEl.textContent = statusEl.dataset.savedLabel;
                statusEl.classList.toggle('status-success', isUploaded);
                statusEl.classList.toggle('status-pending', !isUploaded);
                if (!isUploaded) {
                    fileNameEl.textContent = 'Belum ada file dipilih';
                }
            }
        });

        const progressEl = document.querySelector('[data-upload-progress]');
        const fillEl = document.querySelector('[data-upload-fill]');
        const progressCount = [...document.querySelectorAll('.doc-upload-item')].filter((item) =>
            item.dataset.uploaded === '1' || item.querySelector('input[type="file"]').files.length > 0
        ).length;
        const percent = Math.round((progressCount / totalDocs) * 100);

        if (progressEl) progressEl.textContent = percent + '%';
        if (fillEl) fillEl.style.width = percent + '%';

        const tabs = document.querySelectorAll('.status-tab');
        const activeTab = document.querySelector('.status-tab.active') || tabs[0];
        const filter = activeTab ? activeTab.dataset.filter : 'all';

        document.querySelectorAll('.doc-upload-item').forEach((row) => {
            const visible = filter === 'all' || row.dataset.status === filter;
            row.style.display = visible ? 'block' : 'none';
        });
    }

    document.querySelectorAll('.status-tab').forEach((tab) => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.status-tab').forEach((item) => item.classList.toggle('active', item === tab));
            const filter = tab.dataset.filter;
            document.querySelectorAll('.doc-upload-item').forEach((row) => {
                const visible = filter === 'all' || row.dataset.status === filter;
                row.style.display = visible ? 'block' : 'none';
            });
        });
    });

    fileInputs.forEach((input) => {
        input.addEventListener('change', updateUploadSummary);
    });

    updateUploadSummary();
</script>
<?= $this->endSection() ?>
