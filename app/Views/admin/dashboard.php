<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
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
            <span class="label">Perlu Revisi</span>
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
                <div class="admin-candidate-list">
                    <?php foreach ($candidates as $candidate): ?>
                        <a class="admin-candidate-card <?= $selected && $selected['id'] === $candidate['id'] ? 'selected' : '' ?>"
                           href="<?= base_url('admin?candidate=' . $candidate['id']) ?>">
                            <div class="admin-candidate-heading">
                                <strong><?= esc($candidate['fullname']) ?></strong>
                                <span class="status-pill <?= $candidate['revision_count'] > 0 ? 'warning' : ($candidate['progress'] === 100 ? 'success' : 'info') ?>">
                                    <?= $candidate['revision_count'] > 0 ? 'Perlu Revisi' : ($candidate['progress'] === 100 ? 'Lengkap' : 'Belum Lengkap') ?>
                                </span>
                            </div>
                            <span><?= esc($candidate['email']) ?></span>
                            <small>NIK <?= esc($candidate['nik']) ?> · <?= $candidate['uploaded_count'] ?>/6 dokumen</small>
                            <div class="progress-track"><span class="progress-fill" style="width: <?= $candidate['progress'] ?>%"></span></div>
                        </a>
                    <?php endforeach; ?>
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
                    <span class="status-pill info"><?= $selected['uploaded_count'] ?>/6 dokumen</span>
                </div>

                <div class="admin-document-list">
                    <?php foreach ($selectedDocuments as $document): ?>
                        <?php
                            $statusLabel = match ($document['review_status']) {
                                'approved' => 'Valid',
                                'revision' => 'Perlu Revisi',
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
                                    <strong><?= esc($document['name']) ?></strong>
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
                                        <label class="sr-only" for="review-action-<?= (int) $document['id'] ?>">Keputusan review</label>
                                        <select id="review-action-<?= (int) $document['id'] ?>" name="action" class="form-control review-action" required>
                                            <option value="" <?= in_array($document['review_status'], ['pending', 'not_uploaded'], true) ? 'selected' : '' ?> disabled>Pilih hasil review</option>
                                            <option value="approved" <?= $document['review_status'] === 'approved' ? 'selected' : '' ?>>Tandai valid</option>
                                            <option value="revision" <?= $document['review_status'] === 'revision' ? 'selected' : '' ?>>Minta revisi</option>
                                        </select>
                                        <label class="sr-only" for="review-note-<?= (int) $document['id'] ?>">Catatan untuk kandidat</label>
                                        <textarea id="review-note-<?= (int) $document['id'] ?>" name="review_note" class="form-control review-note" rows="2" placeholder="Alasan revisi wajib diisi"><?= esc($document['review_status'] === 'revision' ? $document['review_note'] : '') ?></textarea>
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
            <?php endif; ?>
        </section>
    </div>
</div>

<script>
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
