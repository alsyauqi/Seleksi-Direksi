<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Kandidat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$uploadedCount = count(array_filter($documents, static fn ($document) => $document['uploaded']));
$revisionCount = count(array_filter($documents, static fn ($document) => $document['review_status'] === 'revision'));
$progressPercent = count($documents) ? (int) round(($uploadedCount / count($documents)) * 100) : 0;
$submittedDrh = old('drh');
if (is_array($submittedDrh)) {
    $drhData = $submittedDrh;
}
$drhTabs = [];
foreach ($drhSchema as $sectionKey => $section) {
    $tabKey = in_array($sectionKey, ['spouse', 'children'], true) ? 'family' : $sectionKey;
    if (! isset($drhTabs[$tabKey])) {
        $drhTabs[$tabKey] = [
            'title' => $tabKey === 'family' ? 'B. Keterangan Keluarga' : $section['title'],
            'sections' => [],
        ];
    }
    $drhTabs[$tabKey]['sections'][] = $sectionKey;
}
$fieldValue = static function (array $data, string $section, string $field, string $default = ''): string {
    return (string) ($data[$section][$field] ?? $default);
};
$requiredDocuments = array_values(array_filter(
    $documents,
    static fn ($document) => empty($document['additional'])
));
$uploadedRequiredDocumentCount = count(array_filter(
    $requiredDocuments,
    static fn ($document) => $document['uploaded']
));
$approvedRequiredDocumentCount = count(array_filter(
    $requiredDocuments,
    static fn ($document) => $document['review_status'] === 'approved'
));
$pendingRequiredReviewCount = count(array_filter(
    $requiredDocuments,
    static fn ($document) => $document['uploaded'] && $document['review_status'] === 'pending'
));
$requiredProgressPercent = count($requiredDocuments)
    ? (int) round(($uploadedRequiredDocumentCount / count($requiredDocuments)) * 100)
    : 0;
$drhMissingByTab = [];
foreach ($drhTabs as $tabKey => $tab) {
    $missing = 0;
    foreach ($tab['sections'] as $sectionKey) {
        $section = $drhSchema[$sectionKey];
        if (! empty($section['repeater'])) {
            $rows = $drhData[$sectionKey] ?? [];
            if (! is_array($rows) || $rows === []) {
                $rows = [[]];
            }
            foreach ($rows as $row) {
                foreach ($section['fields'] as $field) {
                    if (empty($section['optional']) && ($field['required'] ?? true)
                        && trim((string) (is_array($row) ? ($row[$field['key']] ?? '') : '')) === '') {
                        $missing++;
                    }
                }
            }
            continue;
        }

        foreach ($section['fields'] as $field) {
            if (empty($section['optional']) && ($field['required'] ?? true)) {
                $default = $sectionKey === 'personal' && $field['key'] === 'full_name'
                    ? (string) $candidate['name']
                    : ($sectionKey === 'personal' && $field['key'] === 'position' ? (string) $candidate['position'] : '');
                $value = $fieldValue($drhData, $sectionKey, $field['key'], $default);
                if (trim($value) === ''
                    || ($field['key'] === 'birth_city' && $value === 'other'
                        && trim($fieldValue($drhData, $sectionKey, 'birth_city_other')) === '')) {
                    $missing++;
                }
            }
        }
    }
    $drhMissingByTab[$tabKey] = $missing;
}
$missingRequiredDocumentCount = count(array_filter(
    $requiredDocuments,
    static fn ($document) => ! $document['uploaded']
));
$nextMissingDocument = null;
foreach ($requiredDocuments as $requiredDocument) {
    if (! $requiredDocument['uploaded']) {
        $nextMissingDocument = $requiredDocument;
        break;
    }
}
$revisionDocuments = array_values(array_filter(
    $documents,
    static fn ($document) => $document['review_status'] === 'revision'
));
$nextIncompleteDrhTab = null;
foreach ($drhMissingByTab as $tabKey => $missing) {
    if ($missing > 0) {
        $nextIncompleteDrhTab = $tabKey;
        break;
    }
}
?>
<div class="dashboard-shell">
    <header class="page-header">
        <span class="eyebrow eyebrow-dark">Portal Kandidat</span>
        <h1>Selamat Datang, <?= esc($candidate['name']) ?></h1>
        <p>Lengkapi data pribadi dan Daftar Riwayat Hidup, lalu unggah dokumen persyaratan. Periksa catatan panitia untuk berkas yang perlu diperbaiki.</p>
        <p class="candidate-position">Jabatan yang dilamar: <strong><?= esc($candidate['position']) ?></strong></p>
    </header>

    <?php $nextStepState = $revisionCount > 0 ? 'state-warning' : ($approvedRequiredDocumentCount === count($requiredDocuments) ? 'state-success' : ''); ?>
    <section class="candidate-next-step <?= $nextStepState ?>" aria-labelledby="candidate-next-step-title">
        <div>
            <span class="eyebrow eyebrow-dark">Langkah berikutnya</span>
            <?php if ($revisionDocuments !== []): ?>
                <?php $nextRevision = $revisionDocuments[0]; ?>
                <h2 id="candidate-next-step-title">Perbaiki dokumen yang diberi catatan</h2>
                <p><?= esc($nextRevision['name']) ?> memerlukan perbaikan. Baca catatan panitia pada dokumen tersebut sebelum mengunggah ulang.</p>
            <?php elseif ($missingRequiredDocumentCount > 0): ?>
                <h2 id="candidate-next-step-title">Unggah dokumen persyaratan</h2>
                <p><?= $missingRequiredDocumentCount ?> dari <?= count($requiredDocuments) ?> dokumen wajib belum diunggah. Anda dapat menyimpan dokumen yang sudah siap terlebih dahulu.</p>
            <?php elseif ($nextIncompleteDrhTab !== null): ?>
                <h2 id="candidate-next-step-title">Lengkapi Daftar Riwayat Hidup</h2>
                <p>Masih ada kolom wajib yang belum lengkap. Draf tersimpan otomatis saat Anda mengisi.</p>
            <?php elseif ($revisionCount === 0 && $approvedRequiredDocumentCount === count($requiredDocuments)): ?>
                <h2 id="candidate-next-step-title">Dokumen wajib telah disetujui</h2>
                <p>Seluruh dokumen wajib memenuhi syarat administrasi.</p>
            <?php else: ?>
                <h2 id="candidate-next-step-title">Dokumen sedang diperiksa panitia</h2>
                <p>Dokumen wajib sudah diunggah. Pantau status dan catatan panitia di bagian status dokumen.</p>
            <?php endif; ?>
        </div>
        <?php if ($revisionDocuments !== []): ?>
            <button type="button" class="btn btn-primary" data-open-candidate-tab="upload" data-target-document="<?= (int) $nextRevision['id'] ?>">Lihat catatan &amp; unggah ulang</button>
        <?php elseif ($missingRequiredDocumentCount > 0): ?>
            <button type="button" class="btn btn-primary" data-open-candidate-tab="upload" data-target-document="<?= (int) $nextMissingDocument['id'] ?>">Unggah dokumen</button>
        <?php elseif ($nextIncompleteDrhTab !== null): ?>
            <button type="button" class="btn btn-primary" data-open-candidate-tab="drh" data-target-drh-tab="<?= esc($nextIncompleteDrhTab) ?>">Lengkapi DRH</button>
        <?php endif; ?>
    </section>

    <section class="summary-grid modern-grid">
        <article class="summary-card summary-highlight">
            <span class="label">Progress Dokumen Wajib</span>
            <span class="value" data-upload-progress><?= $requiredProgressPercent ?>%</span>
            <div class="meta"><?= $uploadedRequiredDocumentCount ?> dari <?= count($requiredDocuments) ?> dokumen wajib sudah tersimpan</div>
            <div class="progress-track" role="progressbar" aria-label="Kelengkapan unggah dokumen wajib" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $requiredProgressPercent ?>"><span class="progress-fill" data-upload-fill style="width: <?= $requiredProgressPercent ?>%"></span></div>
        </article>
        <article class="summary-card">
            <span class="label">Dokumen Wajib</span>
            <span class="value"><?= count($requiredDocuments) ?></span>
            <div class="meta">Dokumen identitas dan formulir seleksi yang harus diunggah</div>
        </article>
        <article class="summary-card">
            <span class="label">Perlu Diperbaiki</span>
            <span class="value"><?= $revisionCount ?></span>
            <div class="meta">Berkas yang memiliki catatan dari panitia</div>
        </article>
    </section>

    <nav class="candidate-tabs" role="tablist" aria-label="Data pendaftaran kandidat">
        <button type="button" class="candidate-tab active" id="tab-drh" role="tab" aria-selected="true" aria-controls="panel-drh" tabindex="0" data-candidate-tab="drh">Data Pribadi &amp; DRH</button>
        <button type="button" class="candidate-tab" id="tab-upload" role="tab" aria-selected="false" aria-controls="panel-personal panel-required" tabindex="-1" data-candidate-tab="upload">Unggah Dokumen</button>
    </nav>

    <section class="candidate-tab-panel dashboard-panel" id="panel-personal" role="tabpanel" aria-labelledby="tab-upload" data-candidate-panel="upload" hidden>
        <div class="panel-header">
            <div>
                <h3>Dokumen Identitas</h3>
                <p>Unggah KTP, KK, NPWP, foto, ijazah, surat kesehatan, dan SKCK Polres. Maksimum setiap berkas 2 MB.</p>
            </div>
            <?php
                $personalDocuments = array_filter($documents, static fn ($doc) => $doc['group'] === 'personal');
                $personalUploaded = count(array_filter($personalDocuments, static fn ($doc) => $doc['uploaded']));
            ?>
            <span class="status-pill <?= $personalUploaded === count($personalDocuments) ? 'success' : 'status-muted' ?>"><?= $personalUploaded ?>/<?= count($personalDocuments) ?> diunggah</span>
        </div>

        <form action="<?= base_url('candidate/documents') ?>" method="post" enctype="multipart/form-data" class="doc-upload-form">
            <input type="hidden" name="return_tab" value="personal">
            <div class="doc-upload-grid">
                <?php foreach ($documents as $document): ?>
                    <?php if ($document['group'] !== 'personal') { continue; } ?>
                    <?php
                        $savedDocumentLabel = ! $document['uploaded']
                            ? 'Belum diunggah'
                            : ($document['review_status'] === 'pending'
                                ? 'Menunggu review'
                                : ($document['review_status'] === 'approved' ? 'Memenuhi syarat' : 'Perlu perbaikan'));
                    ?>
                    <div class="doc-upload-item" id="candidate-document-<?= (int) $document['id'] ?>" data-status="<?= $document['uploaded'] ? 'uploaded' : 'pending' ?>" data-uploaded="<?= $document['uploaded'] ? '1' : '0' ?>" data-review="<?= $document['uploaded'] ? esc($document['review_status']) : 'none' ?>">
                        <div class="doc-header-row">
                            <span class="doc-label"><?= (int) $document['id'] + 1 ?>. <?= esc($document['name']) ?></span>
                        </div>
                        <div class="doc-upload-status-row">
                            <span class="upload-status <?= ! $document['uploaded'] ? 'status-pending' : ($document['review_status'] === 'revision' ? 'status-warning' : ($document['review_status'] === 'approved' ? 'status-success' : 'status-review')) ?>" data-saved-label="<?= esc($savedDocumentLabel) ?>" data-saved-state="<?= $document['uploaded'] ? esc($document['review_status']) : 'not_uploaded' ?>" aria-live="polite">
                                <?= esc($savedDocumentLabel) ?>
                            </span>
                            <span class="selected-file-name"><?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?></span>
                        </div>
                        <?php if ($document['review_note']): ?>
                            <p class="doc-review-note"><strong>Catatan panitia:</strong> <?= esc($document['review_note']) ?><?php if ($document['review_status'] === 'revision'): ?><br><span>Perbaiki berkas ini, lalu pilih file pengganti untuk mengirim ulang.</span><?php endif; ?></p>
                        <?php endif; ?>
                        <?php if ($document['preview_url']): ?>
                            <a href="<?= esc($document['preview_url']) ?>" class="btn btn-outline btn-small" target="_blank" rel="noopener noreferrer">Lihat file tersimpan</a>
                        <?php endif; ?>
                        <label class="document-file-picker">
                            <span><?= $document['uploaded'] ? 'Pilih file pengganti' : 'Pilih file' ?> (<?= implode('/', array_map('strtoupper', $document['extensions'])) ?>, maks. <?= (int) $document['max_size_mb'] ?> MB)</span>
                            <input type="file" name="documents[<?= (int) $document['id'] ?>]" accept="<?= esc($document['accept']) ?>" data-max-size="<?= (int) $document['max_size_mb'] ?>">
                        </label>
                        <p class="file-validation-message" data-file-validation-message role="alert" hidden></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="form-actions">
                <p>Hanya berkas yang Anda pilih yang akan diunggah. Berkas lama diganti bila Anda memilih file baru.</p>
                <div class="form-actions-buttons">
                    <button type="submit" class="btn btn-primary">Simpan Dokumen</button>
                </div>
            </div>
        </form>
    </section>

    <section class="candidate-tab-panel dashboard-panel" id="panel-drh" role="tabpanel" aria-labelledby="tab-drh" data-candidate-panel="drh">
        <div class="panel-header">
            <div>
                <!-- <span class="eyebrow eyebrow-dark">Lampiran 2</span> -->
                <h3>Daftar Riwayat Hidup</h3>
                <p>Lengkapi semua kolom bertanda *. Isi bagian A sebelum melanjutkan ke B. <?= $nipRequired ? 'NIP wajib diisi untuk jabatan pilihan Anda.' : 'NIP bersifat opsional.' ?> Nomor Fax Rumah, Nomor Fax Kantor, dan Daftar Anak bersifat opsional.</p>
            </div>
        </div>

        <form action="<?= base_url('candidate/drh') ?>" method="post" enctype="multipart/form-data" class="drh-form" data-drh-form data-draft-url="<?= base_url('candidate/drh/draft') ?>" novalidate>
            <p class="drh-draft-status" data-drh-draft-status data-save-state="<?= $drhSavedAt ? 'saved' : 'info' ?>" role="status" aria-live="polite">
                <?php if ($drhSavedAt): ?>
                    Draf terakhir tersimpan <?= esc(date('d/m/Y H:i', strtotime($drhSavedAt))) ?>. Perubahan berikutnya akan tersimpan otomatis.
                <?php else: ?>
                    Draf akan tersimpan otomatis saat Anda mengisi data. Simpan Daftar Riwayat Hidup untuk mengirim data dan membuat PDF.
                <?php endif; ?>
            </p>
            <button type="button" class="btn btn-outline btn-small drh-retry-save" data-retry-drh-save hidden>Coba simpan lagi</button>
            <div class="drh-progress" data-drh-progress role="progressbar" aria-label="Kelengkapan Daftar Riwayat Hidup" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                <div class="drh-progress-heading">
                    <strong>Progres pengisian DRH</strong>
                    <span data-drh-progress-label>Memeriksa kelengkapan…</span>
                </div>
                <div class="progress-track"><span class="progress-fill" data-drh-progress-fill></span></div>
            </div>
            <nav class="drh-tabs" role="tablist" aria-label="Bagian Daftar Riwayat Hidup">
                <?php foreach ($drhTabs as $tabKey => $tab): ?>
                    <button type="button" class="drh-tab<?= $tabKey === 'personal' ? ' active' : '' ?>"
                        id="drh-tab-<?= esc($tabKey) ?>" role="tab"
                        aria-selected="<?= $tabKey === 'personal' ? 'true' : 'false' ?>"
                        aria-controls="drh-panel-<?= esc($tabKey) ?>"
                        data-drh-tab="<?= esc($tabKey) ?>">
                        <?php $tabTitle = preg_match('/^([A-Z])\.\s*(.+)$/u', $tab['title'], $tabMatch) ? [$tabMatch[1], $tabMatch[2]] : [null, $tab['title']]; ?>
                        <?php if ($tabTitle[0]): ?><span class="drh-tab-step" aria-hidden="true"><?= esc($tabTitle[0]) ?></span><?php endif; ?>
                        <span class="drh-tab-text"><span class="drh-tab-title"><?= esc($tabTitle[1]) ?></span><span class="drh-tab-status" data-drh-tab-status="<?= esc($tabKey) ?>"></span></span>
                    </button>
                <?php endforeach; ?>
            </nav>

            <?php $drhTabIndex = 0; ?>
            <?php foreach ($drhTabs as $tabKey => $tab): ?>
                <div class="drh-tab-panel" id="drh-panel-<?= esc($tabKey) ?>" role="tabpanel"
                    aria-labelledby="drh-tab-<?= esc($tabKey) ?>" data-drh-panel="<?= esc($tabKey) ?>"
                    <?= $tabKey === 'personal' ? '' : 'hidden' ?>>
                    <?php foreach ($tab['sections'] as $sectionKey): ?>
                        <?php $section = $drhSchema[$sectionKey]; ?>
                        <fieldset class="drh-section">
                            <?php $sectionTitle = preg_match('/^([A-Z])\.\s*(.+)$/u', $section['title'], $sectionMatch) ? [$sectionMatch[1], $sectionMatch[2]] : [null, $section['title']]; ?>
                            <legend><?php if ($sectionTitle[0]): ?><span class="registration-step" aria-hidden="true"><?= esc($sectionTitle[0]) ?></span><span class="sr-only"><?= esc($sectionTitle[0]) ?>. </span><?php endif; ?><?= esc($sectionTitle[1]) ?></legend>
                            <?php if ($sectionKey === 'personal'): ?>
                                <div class="drh-photo-card" data-drh-photo-card data-upload-url="<?= base_url('candidate/drh/photo') ?>">
                                    <div class="drh-photo-frame-wrapper">
                                        <div class="drh-photo-frame" data-drh-photo-frame>
                                            <?php if (! empty($candidatePhoto['uploaded']) && ! empty($candidatePhoto['preview_url'])): ?>
                                                <img src="<?= esc($candidatePhoto['preview_url']) ?>" alt="Pas foto <?= esc($candidate['name']) ?>" class="drh-photo-img" data-drh-photo-preview>
                                                <div class="drh-photo-placeholder" data-drh-photo-placeholder hidden>
                                                    <svg class="drh-photo-placeholder-icon" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                                        <circle cx="12" cy="13" r="4"></circle>
                                                    </svg>
                                                    <span class="drh-photo-placeholder-size">4 × 6 cm</span>
                                                    <span class="drh-photo-placeholder-bg">Latar Merah</span>
                                                </div>
                                            <?php else: ?>
                                                <div class="drh-photo-placeholder" data-drh-photo-placeholder>
                                                    <svg class="drh-photo-placeholder-icon" viewBox="0 0 24 24" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                                                        <circle cx="12" cy="13" r="4"></circle>
                                                    </svg>
                                                    <span class="drh-photo-placeholder-size">4 × 6 cm</span>
                                                    <span class="drh-photo-placeholder-bg">Latar Merah</span>
                                                </div>
                                                <img src="" alt="Pratinjau pas foto" class="drh-photo-img" data-drh-photo-preview hidden>
                                            <?php endif; ?>
                                        </div>
                                        <span class="drh-photo-dimension-badge">Ukuran 4 × 6 cm</span>
                                    </div>
                                    <div class="drh-photo-content">
                                        <div class="drh-photo-header">
                                            <h4 class="drh-photo-title">Pas Foto Berwarna Terbaru (4 × 6 cm)</h4>
                                            <span class="drh-photo-status <?= ! empty($candidatePhoto['uploaded']) ? 'status-uploaded' : 'status-pending' ?>" data-drh-photo-status>
                                                <?= ! empty($candidatePhoto['uploaded']) ? 'Foto Tersimpan' : 'Wajib Diunggah' ?>
                                            </span>
                                        </div>
                                        <p class="drh-photo-desc">
                                            Wajib menggunakan pas foto formal terbaru ukuran <strong>4 × 6 cm</strong> berlatar belakang <strong>merah</strong>. Foto ini akan otomatis disematkan ke dalam <strong>PDF Daftar Riwayat Hidup (DRH)</strong> dan tersimpan pada Dokumen Wajib Anda.
                                        </p>
                                        <div class="drh-photo-actions">
                                            <label class="btn btn-outline btn-small drh-photo-upload-btn" tabindex="0">
                                                <span data-drh-photo-btn-text><?= ! empty($candidatePhoto['uploaded']) ? 'Ganti Pas Foto' : 'Pilih Pas Foto' ?></span>
                                                <input type="file" name="pas_foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png" data-drh-photo-input class="sr-only">
                                            </label>
                                            <span class="drh-photo-file-info" data-drh-photo-info>
                                                <?= ! empty($candidatePhoto['original_name']) ? esc($candidatePhoto['original_name']) : 'Format JPG, JPEG, PNG (Maks. 2 MB)' ?>
                                            </span>
                                        </div>
                                        <p class="drh-photo-upload-feedback" data-drh-photo-feedback role="status" aria-live="polite" hidden></p>
                                    </div>
                                </div>
                            <?php endif; ?>
                    <?php if (empty($section['repeater'])): ?>
                        <div class="drh-field-grid">
                            <?php foreach ($section['fields'] as $field): ?>
                                <?php
                                    $default = $sectionKey === 'personal' && $field['key'] === 'full_name'
                                        ? $candidate['name']
                                        : ($sectionKey === 'personal' && $field['key'] === 'position' ? $candidate['position'] : '');
                                    $value = $fieldValue($drhData, $sectionKey, $field['key'], $default);
                                    if ($sectionKey === 'personal' && $field['key'] === 'position') {
                                        $value = $candidate['position'];
                                    }
                                    $name = 'drh[' . $sectionKey . '][' . $field['key'] . ']';
                                    $id = 'drh-' . $sectionKey . '-' . $field['key'];
                                    $fieldRequired = empty($section['optional']) && ($field['required'] ?? true);
                                    $birthCityOther = (string) ($drhData[$sectionKey]['birth_city_other'] ?? '');
                                ?>
                                <div class="form-group <?= $field['type'] === 'textarea' ? 'drh-field-wide' : '' ?>">
                                    <label for="<?= esc($id) ?>"><?= esc($field['label']) ?><?= $fieldRequired ? ' <span class="required-mark" aria-hidden="true">*</span>' : '' ?></label>
                                    <?php if ($field['type'] === 'textarea'): ?>
                                        <textarea id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control" rows="3" <?= $fieldRequired ? 'required' : '' ?>><?= esc($value) ?></textarea>
                                    <?php elseif ($field['type'] === 'province'): ?>
                                        <select id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control" data-birth-province <?= $fieldRequired ? 'required' : '' ?>>
                                            <option value="">Pilih provinsi</option>
                                            <?php foreach ($birthPlaceRegions['provinces'] as $province): ?>
                                                <option value="<?= esc($province['name']) ?>" <?= $value === $province['name'] ? 'selected' : '' ?>><?= esc($province['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php elseif ($field['type'] === 'city'): ?>
                                        <div class="birth-place-group" data-birth-place-group>
                                            <select id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control"
                                                data-birth-city data-selected-city="<?= esc($value) ?>"
                                                <?= $fieldRequired ? 'required' : '' ?> disabled>
                                                <option value="">Pilih provinsi terlebih dahulu</option>
                                            </select>
                                            <div class="birth-city-other" data-birth-city-other-group hidden>
                                                <label for="<?= esc($id) ?>-other">Nama kota/tempat lahir</label>
                                                <input id="<?= esc($id) ?>-other" type="text"
                                                    name="drh[<?= esc($sectionKey) ?>][birth_city_other]"
                                                    class="form-control" value="<?= esc($birthCityOther) ?>"
                                                    data-birth-city-other maxlength="2000">
                                            </div>
                                        </div>
                                    <?php elseif ($field['type'] === 'select'): ?>
                                        <select id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control" <?= $fieldRequired ? 'required' : '' ?>>
                                            <option value="">Pilih</option>
                                            <?php foreach ($field['options'] as $optionValue => $optionLabel): ?>
                                                <?php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; ?>
                                                <option value="<?= esc($optionValue) ?>" <?= $value === $optionValue ? 'selected' : '' ?>><?= esc($optionLabel) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php else: ?>
                                        <input id="<?= esc($id) ?>" type="<?= esc($field['type']) ?>" name="<?= esc($name) ?>" class="form-control" value="<?= esc($value) ?>" <?= $field['type'] === 'date' ? 'max="' . date('Y-m-d') . '"' : '' ?> <?= $sectionKey === 'personal' && $field['key'] === 'birth_date' ? 'data-drh-birth-date' : '' ?> <?= $sectionKey === 'personal' && $field['key'] === 'age' ? 'data-drh-age readonly aria-live="polite" placeholder="Otomatis dihitung dari tanggal lahir"' : '' ?> <?= $sectionKey === 'personal' && $field['key'] === 'position' ? 'readonly' : '' ?> <?= $fieldRequired ? 'required' : '' ?>>
                                    <?php endif; ?>
                                    <?php if ($sectionKey === 'personal' && $field['key'] === 'position'): ?>
                                        <small class="form-hint">Jabatan mengikuti pilihan saat pendaftaran dan tidak dapat diubah dari DRH.</small>
                                    <?php elseif ($sectionKey === 'personal' && $field['key'] === 'age'): ?>
                                        <small class="form-hint">Umur dihitung otomatis dari tanggal lahir.</small>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <?php
                            $rows = $drhData[$sectionKey] ?? [];
                            if (! is_array($rows) || $rows === []) {
                                $rows = [[]];
                            }
                        ?>
                        <div class="drh-repeater" data-repeater="<?= esc($sectionKey) ?>" data-next-index="<?= count($rows) ?>">
                            <?php foreach ($rows as $rowIndex => $row): ?>
                                <div class="drh-repeater-row">
                                    <div class="drh-field-grid">
                                        <?php foreach ($section['fields'] as $field): ?>
                                            <?php
                                                $value = is_array($row) ? (string) ($row[$field['key']] ?? '') : '';
                                                $id = 'drh-' . $sectionKey . '-' . $rowIndex . '-' . $field['key'];
                                                $fieldRequired = empty($section['optional']) && ($field['required'] ?? true);
                                            ?>
                                            <div class="form-group">
                                                <label for="<?= esc($id) ?>"><?= esc($field['label']) ?><?= $fieldRequired ? ' <span class="required-mark" aria-hidden="true">*</span>' : '' ?></label>
                                                <input id="<?= esc($id) ?>" type="<?= esc($field['type']) ?>" name="drh[<?= esc($sectionKey) ?>][<?= (int) $rowIndex ?>][<?= esc($field['key']) ?>]" class="form-control" value="<?= esc($value) ?>" <?= $field['type'] === 'number' ? 'min="1900" max="2100"' : '' ?> <?= $field['type'] === 'date' ? 'max="' . date('Y-m-d') . '"' : '' ?> <?= $fieldRequired ? 'required' : '' ?>>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-outline btn-small remove-repeater-row">Hapus baris</button>
                                </div>
                            <?php endforeach; ?>
                            <template>
                                <div class="drh-repeater-row">
                                    <div class="drh-field-grid">
                                        <?php foreach ($section['fields'] as $field): ?>
                                            <?php
                                                $id = 'drh-' . $sectionKey . '-__INDEX__-' . $field['key'];
                                                $fieldRequired = empty($section['optional']) && ($field['required'] ?? true);
                                            ?>
                                            <div class="form-group">
                                                <label for="<?= esc($id) ?>"><?= esc($field['label']) ?><?= $fieldRequired ? ' <span class="required-mark" aria-hidden="true">*</span>' : '' ?></label>
                                                <input id="<?= esc($id) ?>" type="<?= esc($field['type']) ?>" name="drh[<?= esc($sectionKey) ?>][__INDEX__][<?= esc($field['key']) ?>]" class="form-control" <?= $field['type'] === 'number' ? 'min="1900" max="2100"' : '' ?> <?= $field['type'] === 'date' ? 'max="' . date('Y-m-d') . '"' : '' ?> <?= $fieldRequired ? 'required' : '' ?>>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <button type="button" class="btn btn-outline btn-small remove-repeater-row">Hapus baris</button>
                                </div>
                            </template>
                            <button type="button" class="btn btn-secondary btn-small add-repeater-row">Tambah baris</button>
                        </div>
                        <?php if (empty($section['optional'])): ?>
                            <p class="drh-repeater-hint">Minimal satu baris wajib diisi.</p>
                        <?php endif; ?>
                    <?php endif; ?>
                        </fieldset>
                    <?php endforeach; ?>

                    <div class="form-actions drh-step-actions">
                        <p><?= $drhTabIndex < count($drhTabs) - 1
                            ? 'Langkah ' . ($drhTabIndex + 1) . ' dari ' . count($drhTabs) . '. Draf tersimpan otomatis, Anda dapat melanjutkan kapan saja.'
                            : 'Langkah terakhir. Setelah disimpan, PDF Daftar Riwayat Hidup dibuat otomatis pada Dokumen Wajib nomor 9.' ?></p>
                        <div class="form-actions-buttons">
                            <?php if ($drhTabIndex > 0): ?>
                                <button type="button" class="btn btn-outline" data-drh-previous>Sebelumnya</button>
                            <?php endif; ?>
                            <?php if ($drhTabIndex < count($drhTabs) - 1): ?>
                                <button type="button" class="btn btn-primary" data-drh-next>Lanjut</button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-primary">Simpan Daftar Riwayat Hidup</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php $drhTabIndex++; ?>
            <?php endforeach; ?>
        </form>
    </section>

    <section class="candidate-tab-panel dashboard-panel" id="panel-required" role="tabpanel" aria-labelledby="tab-upload" data-candidate-panel="upload" hidden>
        <div class="panel-header">
            <div>
                <h3>Dokumen Wajib Seleksi</h3>
                <p>Unduh formulir, lengkapi, lalu unggah berkas yang sudah ditandatangani bila diperlukan.</p>
            </div>
            <span class="status-pill <?= $requiredProgressPercent === 100 ? 'success' : 'status-muted' ?>"><?= $requiredProgressPercent === 100 ? 'Lengkap' : 'Belum Lengkap' ?></span>
        </div>

        <div class="status-tabs" role="group" aria-label="Filter dokumen wajib">
            <button type="button" class="status-tab active" data-filter="all" aria-pressed="true">Semua</button>
            <button type="button" class="status-tab" data-filter="pending" aria-pressed="false">Belum Upload</button>
            <button type="button" class="status-tab" data-filter="uploaded" aria-pressed="false">Sudah Upload</button>
        </div>

        <form action="<?= base_url('candidate/documents') ?>" method="post" enctype="multipart/form-data" class="doc-upload-form">
            <input type="hidden" name="return_tab" value="required">
            <div class="doc-upload-grid">
                <?php foreach ($documents as $document): ?>
                    <?php if ($document['group'] !== 'required') { continue; } ?>
                    <?php
                        $savedDocumentLabel = ! $document['uploaded']
                            ? 'Belum diunggah'
                            : ($document['review_status'] === 'pending'
                                ? 'Menunggu review'
                                : ($document['review_status'] === 'approved' ? 'Memenuhi syarat' : 'Perlu perbaikan'));
                    ?>
                    <div class="doc-upload-item" id="candidate-document-<?= (int) $document['id'] ?>" data-status="<?= $document['uploaded'] ? 'uploaded' : 'pending' ?>" data-uploaded="<?= $document['uploaded'] ? '1' : '0' ?>" data-review="<?= $document['uploaded'] ? esc($document['review_status']) : 'none' ?>">
                        <div class="doc-header-row">
                            <span class="doc-label"><?= (int) $document['id'] + 1 ?>. <?= esc($document['name']) ?></span>
                            <?php if ($document['download_url']): ?>
                                <a href="<?= esc($document['download_url']) ?>" class="link-inline" target="_blank" rel="noopener noreferrer" <?= $document['generated'] ? '' : 'download' ?>>
                                    <?= $document['generated'] ? 'Unduh PDF Terisi Otomatis' : 'Unduh Form' ?>
                                </a>
                                <?php if ($document['generated']): ?>
                                    <a href="<?= base_url(rawurlencode($document['file'])) ?>" class="link-inline" target="_blank" rel="noopener noreferrer" download>Unduh Form Kosong</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <div class="doc-upload-status-row">
                            <span class="upload-status <?= ! $document['uploaded'] ? 'status-pending' : ($document['review_status'] === 'revision' ? 'status-warning' : ($document['review_status'] === 'approved' ? 'status-success' : 'status-review')) ?>" data-saved-label="<?= esc($savedDocumentLabel) ?>" data-saved-state="<?= $document['uploaded'] ? esc($document['review_status']) : 'not_uploaded' ?>" aria-live="polite">
                                <?= esc($savedDocumentLabel) ?>
                            </span>
                            <span class="selected-file-name"><?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?></span>
                        </div>
                        <?php if ((int) $document['id'] === \App\Libraries\CandidateDocumentCatalog::REGISTRATION_FORM_DOCUMENT_KEY): ?>
                            <p class="doc-review-note">
                                <?= $document['generated']
                                    ? 'PDF ini terisi otomatis dari data Form Pendaftaran.'
                                    : 'Lengkapi Form Pendaftaran agar PDF ini terisi dan tersimpan otomatis.' ?>
                                Anda tetap dapat mengunggah salinan yang sudah ditandatangani.
                                <a href="<?= base_url('candidate/position') ?>" class="link-inline"><?= $document['generated'] ? 'Ubah Form Pendaftaran' : 'Isi Form Pendaftaran' ?></a>
                            </p>
                        <?php endif; ?>
                        <?php if ((int) $document['id'] === \App\Libraries\CandidateDocumentCatalog::DRH_DOCUMENT_KEY): ?>
                            <p class="doc-review-note">
                                <?= $document['generated']
                                    ? 'PDF ini terisi otomatis dari data Daftar Riwayat Hidup yang disimpan.'
                                    : 'Simpan data Daftar Riwayat Hidup pada tab Data Pribadi & DRH untuk mengisi dan menyimpan PDF ini secara otomatis.' ?>
                                Anda tetap dapat mengunggah salinan yang sudah ditandatangani.
                            </p>
                        <?php endif; ?>
                        <?php if ($document['review_note']): ?>
                            <p class="doc-review-note"><strong>Catatan panitia:</strong> <?= esc($document['review_note']) ?><?php if ($document['review_status'] === 'revision'): ?><br><span>Perbaiki berkas ini, lalu pilih file pengganti untuk mengirim ulang.</span><?php endif; ?></p>
                        <?php endif; ?>
                        <?php if ($document['preview_url']): ?>
                            <a href="<?= esc($document['preview_url']) ?>" class="btn btn-outline btn-small" target="_blank" rel="noopener noreferrer">Lihat file tersimpan</a>
                        <?php endif; ?>
                        <label class="document-file-picker">
                            <span><?= in_array((int) $document['id'], [\App\Libraries\CandidateDocumentCatalog::REGISTRATION_FORM_DOCUMENT_KEY, \App\Libraries\CandidateDocumentCatalog::DRH_DOCUMENT_KEY], true) ? 'Unggah salinan yang sudah ditandatangani (opsional)' : ($document['uploaded'] ? 'Pilih file pengganti' : 'Pilih file') ?> (<?= implode('/', array_map('strtoupper', $document['extensions'])) ?>, maks. <?= (int) $document['max_size_mb'] ?> MB)</span>
                            <input type="file" name="documents[<?= (int) $document['id'] ?>]" accept="<?= esc($document['accept']) ?>" data-max-size="<?= (int) $document['max_size_mb'] ?>">
                        </label>
                        <p class="file-validation-message" data-file-validation-message role="alert" hidden></p>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="form-actions">
                <p>Hanya berkas yang Anda pilih yang akan diunggah. Berkas lama diganti bila Anda memilih file baru.</p>
                <div class="form-actions-buttons">
                    <button type="submit" class="btn btn-primary">Simpan Dokumen</button>
                </div>
            </div>
        </form>
    </section>

    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Status Seleksi</h3>
            <span class="status-pill <?= $revisionCount > 0 ? 'warning' : ($requiredProgressPercent === 100 && $approvedRequiredDocumentCount === count($requiredDocuments) ? 'success' : 'info') ?>">
                <?= $revisionCount > 0 ? 'Perlu Perbaikan' : ($requiredProgressPercent === 100 && $approvedRequiredDocumentCount === count($requiredDocuments) ? 'Memenuhi Syarat' : ($requiredProgressPercent === 100 && $pendingRequiredReviewCount > 0 ? 'Menunggu Review' : ($requiredProgressPercent === 100 ? 'Sudah Upload' : 'Lengkapi Dokumen'))) ?>
            </span>
        </div>
        <ul class="activity-list">
            <li><span>Pendaftaran</span><small>Akun aktif: <?= esc($candidate['email']) ?></small></li>
            <li><span>Verifikasi Administrasi</span><small><?= $uploadedRequiredDocumentCount ?> dari <?= count($requiredDocuments) ?> dokumen wajib sudah diunggah</small></li>
            <li><span>Dokumen perlu diperbaiki</span><small><?= $revisionCount ?> dokumen memiliki catatan panitia</small></li>
        </ul>
    </section>
</div>

<script type="application/json" id="birth-place-regions"><?= json_encode($birthPlaceRegions['provinces'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
<script src="<?= base_url('js/candidate-drh-age.js') ?>"></script>
<script>
    const birthPlaceRegions = JSON.parse(document.getElementById('birth-place-regions').textContent);
    document.querySelectorAll('[data-birth-place-group]').forEach((group) => {
        const provinceSelect = group.closest('.drh-section').querySelector('[data-birth-province]');
        const citySelect = group.querySelector('[data-birth-city]');
        const otherGroup = group.querySelector('[data-birth-city-other-group]');
        const otherInput = group.querySelector('[data-birth-city-other]');
        const savedCity = citySelect.dataset.selectedCity;
        const savedOtherCity = otherInput.value;

        const updateOtherCity = (show, value = '') => {
            otherGroup.hidden = !show;
            otherInput.required = show;
            if (show && value && !otherInput.value) {
                otherInput.value = value;
            }
            if (!show) {
                otherInput.value = '';
            }
        };
        const populateCities = (selectedCity = '') => {
            const province = birthPlaceRegions.find((item) => item.name === provinceSelect.value);
            citySelect.replaceChildren(new Option(
                province ? 'Pilih kabupaten/kota' : 'Pilih provinsi terlebih dahulu',
                ''
            ));
            citySelect.disabled = !province;
            if (!province) {
                citySelect.value = '';
                updateOtherCity(false);
                return;
            }

            province.cities.forEach((city) => {
                citySelect.add(new Option(city.name, city.code));
            });
            citySelect.add(new Option('Lainnya (isi manual)', 'other'));

            const matchingCity = province.cities.find((city) =>
                city.code === selectedCity || city.name === selectedCity
            );
            if (matchingCity) {
                citySelect.value = matchingCity.code;
                updateOtherCity(false);
            } else if (selectedCity) {
                citySelect.value = 'other';
                updateOtherCity(true, selectedCity === 'other' ? savedOtherCity : selectedCity);
            } else {
                citySelect.value = '';
                updateOtherCity(false);
            }
        };

        provinceSelect.addEventListener('change', () => {
            otherInput.value = '';
            populateCities();
        });
        citySelect.addEventListener('change', () => {
            updateOtherCity(citySelect.value === 'other');
        });
        populateCities(savedCity);
    });

    const candidateTabs = document.querySelectorAll('[data-candidate-tab]');
    const candidatePanels = document.querySelectorAll('[data-candidate-panel]');
    candidateTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            candidateTabs.forEach((item) => {
                const active = item === tab;
                item.classList.toggle('active', active);
                item.setAttribute('aria-selected', active ? 'true' : 'false');
                item.tabIndex = active ? 0 : -1;
            });
            candidatePanels.forEach((panel) => {
                panel.hidden = panel.dataset.candidatePanel !== tab.dataset.candidateTab;
            });
            history.replaceState(null, '', '#' + tab.dataset.candidateTab);
        });
        tab.addEventListener('keydown', (event) => {
            const tabs = Array.from(candidateTabs);
            const currentIndex = tabs.indexOf(tab);
            const nextIndex = event.key === 'ArrowRight'
                ? (currentIndex + 1) % tabs.length
                : (event.key === 'ArrowLeft' ? (currentIndex - 1 + tabs.length) % tabs.length : -1);
            if (event.key === 'Home' || event.key === 'End') {
                event.preventDefault();
                const destination = tabs[event.key === 'Home' ? 0 : tabs.length - 1];
                destination.click();
                destination.focus();
            } else if (nextIndex >= 0) {
                event.preventDefault();
                tabs[nextIndex].click();
                tabs[nextIndex].focus();
            }
        });
    });
    document.querySelectorAll('[data-open-candidate-tab]').forEach((button) => {
        button.addEventListener('click', () => {
            const destination = document.querySelector('[data-candidate-tab="' + button.dataset.openCandidateTab + '"]');
            destination?.click();
            destination?.focus();
            if (button.dataset.targetDrhTab) {
                const drhTab = document.querySelector('[data-drh-tab="' + button.dataset.targetDrhTab + '"]');
                drhTab?.click();
                drhTab?.focus();
            }
            if (button.dataset.targetDocument) {
                const card = document.getElementById('candidate-document-' + button.dataset.targetDocument);
                card?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                card?.querySelector('input[type="file"]')?.focus({ preventScroll: true });
            }
        });
    });
    const initialHash = location.hash.slice(1);
    const initialTab = initialHash.startsWith('drh-')
        ? 'drh'
        : (['personal', 'required'].includes(initialHash) ? 'upload' : initialHash);
    if (initialTab && document.querySelector('[data-candidate-tab="' + initialTab + '"]')) {
        document.querySelector('[data-candidate-tab="' + initialTab + '"]').click();
    }

    const drhForm = document.querySelector('[data-drh-form]');
    const drhDraftStatus = document.querySelector('[data-drh-draft-status]');
    const drhRetrySaveButton = document.querySelector('[data-retry-drh-save]');
    const drhTabs = Array.from(document.querySelectorAll('[data-drh-tab]'));
    const drhPanels = Array.from(document.querySelectorAll('[data-drh-panel]'));
    const updateDrhProgress = () => {
        let totalFields = 0;
        let completedFields = 0;
        drhPanels.forEach((panel) => {
            const controls = Array.from(panel.querySelectorAll('input, select, textarea'))
                .filter((field) => field.willValidate && (field.required || field.value.trim() !== ''));
            const missing = controls.filter((field) => !field.validity.valid).length;
            totalFields += controls.length;
            completedFields += controls.length - missing;
            const tab = drhTabs.find((item) => item.dataset.drhTab === panel.dataset.drhPanel);
            const status = document.querySelector('[data-drh-tab-status="' + panel.dataset.drhPanel + '"]');
            if (status) {
                status.textContent = missing ? '· Perlu dilengkapi' : '· Lengkap';
            }
            if (tab) {
                tab.dataset.completion = missing ? 'incomplete' : 'complete';
                tab.setAttribute('aria-label', tab.textContent.trim().replace(/· (Perlu dilengkapi|Lengkap)$/, '') + (missing ? ', perlu dilengkapi' : ', lengkap'));
            }
        });
        const percentage = totalFields ? Math.round((completedFields / totalFields) * 100) : 100;
        const progress = document.querySelector('[data-drh-progress]');
        const progressFill = document.querySelector('[data-drh-progress-fill]');
        const progressLabel = document.querySelector('[data-drh-progress-label]');
        if (progress) {
            progress.setAttribute('aria-valuenow', String(percentage));
        }
        if (progressFill) {
            progressFill.style.width = percentage + '%';
        }
        if (progressLabel) {
            progressLabel.textContent = totalFields
                ? completedFields + ' dari ' + totalFields + ' kolom wajib/terisi lengkap'
                : 'Semua kolom wajib lengkap';
        }
    };
    let drhDraftTimer;
    let drhDraftRevision = 0;
    let pendingDrhDraftSaves = 0;
    let drhDraftSavePromise = Promise.resolve();
    let submittingDrhForm = false;
    const activateDrhTab = (tabKey, updateHash = true) => {
        drhTabs.forEach((tab) => {
            const active = tab.dataset.drhTab === tabKey;
            tab.classList.toggle('active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
            tab.tabIndex = active ? 0 : -1;
            if (active && tab.parentElement.scrollWidth > tab.parentElement.clientWidth) {
                tab.parentElement.scrollTo({ left: tab.offsetLeft - 12, behavior: 'smooth' });
            }
        });
        drhPanels.forEach((panel) => {
            panel.hidden = panel.dataset.drhPanel !== tabKey;
        });
        if (updateHash) {
            history.replaceState(null, '', '#drh-' + tabKey);
        }
    };
    const clearDrhFieldError = (field) => {
        const group = field.closest('.form-group');
        group?.querySelector('[data-drh-validation-tooltip]')?.remove();
        field.removeAttribute('aria-invalid');
        const describedBy = (field.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter((id) => id && id !== field.dataset.drhErrorId);
        if (describedBy.length) {
            field.setAttribute('aria-describedby', describedBy.join(' '));
        } else {
            field.removeAttribute('aria-describedby');
        }
        delete field.dataset.drhErrorId;
    };
    const updateDrhFieldError = (field) => {
        if (field.validity.valid) {
            clearDrhFieldError(field);
            return;
        }

        const group = field.closest('.form-group');
        if (!group) {
            return;
        }

        let tooltip = group.querySelector('[data-drh-validation-tooltip]');
        if (!tooltip) {
            tooltip = document.createElement('span');
            tooltip.className = 'drh-validation-tooltip';
            tooltip.dataset.drhValidationTooltip = '';
            tooltip.setAttribute('role', 'alert');
            group.append(tooltip);
        }

        if (!field.dataset.drhErrorId) {
            field.dataset.drhErrorId = field.id + '-validation-error';
        }
        tooltip.id = field.dataset.drhErrorId;
        const describedBy = new Set((field.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean));
        describedBy.add(tooltip.id);
        field.setAttribute('aria-describedby', Array.from(describedBy).join(' '));
        field.setAttribute('aria-invalid', 'true');

        if (field.validity.valueMissing) {
            tooltip.textContent = 'Wajib diisi.';
        } else if (field.validity.typeMismatch && field.type === 'email') {
            tooltip.textContent = 'Masukkan alamat e-mail dengan format yang benar.';
        } else if (field.validity.typeMismatch && field.type === 'url') {
            tooltip.textContent = 'Masukkan URL dengan format yang benar.';
        } else {
            tooltip.textContent = field.validationMessage || 'Periksa kembali isian ini.';
        }
    };
    const validateDrhPanel = (panel) => {
        const invalidFields = Array.from(panel.querySelectorAll(':invalid'));
        if (invalidFields.length === 0) {
            return true;
        }
        const firstInvalidField = invalidFields[0];
        activateDrhTab(panel.dataset.drhPanel);
        invalidFields.forEach(updateDrhFieldError);
        requestAnimationFrame(() => {
            if (!firstInvalidField.isConnected || panel.hidden) {
                return;
            }
            firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalidField.focus({ preventScroll: true });
        });
        return false;
    };
    const validateDrhBefore = (targetIndex) => {
        for (let index = 0; index < targetIndex; index++) {
            if (!validateDrhPanel(drhPanels[index])) {
                return false;
            }
        }
        return true;
    };

    if (drhForm) {
        const queueDrhDraftSave = () => {
            const revision = drhDraftRevision;
            const draft = new FormData(drhForm);
            pendingDrhDraftSaves++;
            drhDraftSavePromise = drhDraftSavePromise
                .then(async () => {
                    const response = await fetch(drhForm.dataset.draftUrl, {
                        method: 'POST',
                        body: draft,
                        keepalive: true,
                        credentials: 'same-origin',
                        headers: { Accept: 'application/json' }
                    });
                    const result = await response.json().catch(() => null);
                    if (!response.ok || !result) {
                        throw new Error(result?.message || 'Draf gagal disimpan. Periksa koneksi, lalu coba kembali.');
                    }
                    if (revision === drhDraftRevision) {
                        const savedAt = new Date(result.saved_at.replace(' ', 'T')).toLocaleString('id-ID', {
                            dateStyle: 'short',
                            timeStyle: 'short'
                        });
                        drhDraftStatus.dataset.saveState = 'saved';
                        drhDraftStatus.textContent = 'Draf tersimpan ' + savedAt + '. Simpan Daftar Riwayat Hidup untuk mengirim data dan membuat PDF.';
                        drhRetrySaveButton.hidden = true;
                    }
                })
                .catch((error) => {
                    if (revision === drhDraftRevision) {
                        drhDraftStatus.dataset.saveState = 'error';
                        drhDraftStatus.textContent = error.message || 'Draf gagal disimpan. Periksa koneksi, lalu coba kembali.';
                        drhRetrySaveButton.hidden = false;
                    }
                })
                .finally(() => {
                    pendingDrhDraftSaves--;
                });
        };
        const scheduleDrhDraftSave = () => {
            if (submittingDrhForm) {
                return;
            }
            drhDraftRevision++;
            drhDraftStatus.dataset.saveState = 'saving';
            drhDraftStatus.textContent = 'Perubahan belum disimpan. Draf akan disimpan otomatis…';
            drhRetrySaveButton.hidden = true;
            window.clearTimeout(drhDraftTimer);
            drhDraftTimer = window.setTimeout(queueDrhDraftSave, 900);
        };
        drhRetrySaveButton.addEventListener('click', () => {
            window.clearTimeout(drhDraftTimer);
            queueDrhDraftSave();
        });
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden' && drhDraftTimer && !submittingDrhForm) {
                window.clearTimeout(drhDraftTimer);
                queueDrhDraftSave();
            }
        });

        drhForm.addEventListener('input', (event) => {
            if (event.target.matches('input, select, textarea')) {
                updateDrhFieldError(event.target);
                updateDrhProgress();
                scheduleDrhDraftSave();
            }
        });
        drhForm.addEventListener('change', (event) => {
            if (event.target.matches('input, select, textarea')) {
                updateDrhFieldError(event.target);
                updateDrhProgress();
                scheduleDrhDraftSave();
            }
        });

        const requestedDrhTab = initialHash.startsWith('drh-') ? initialHash.slice(4) : 'personal';
        const requestedIndex = drhTabs.findIndex((tab) => tab.dataset.drhTab === requestedDrhTab);
        activateDrhTab(requestedIndex >= 0 ? requestedDrhTab : 'personal', false);
        updateDrhProgress();

        drhTabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
                const activeIndex = drhPanels.findIndex((panel) => !panel.hidden);
                if (index > activeIndex && !validateDrhBefore(index)) {
                    return;
                }
                activateDrhTab(tab.dataset.drhTab);
            });
            tab.addEventListener('keydown', (event) => {
                const nextIndex = event.key === 'ArrowRight'
                    ? (index + 1) % drhTabs.length
                    : (event.key === 'ArrowLeft' ? (index - 1 + drhTabs.length) % drhTabs.length : -1);
                const destinationIndex = event.key === 'Home' ? 0 : (event.key === 'End' ? drhTabs.length - 1 : nextIndex);
                if (destinationIndex >= 0) {
                    event.preventDefault();
                    const destination = drhTabs[destinationIndex];
                    destination.click();
                    destination.focus();
                }
            });
        });

        drhPanels.forEach((panel, index) => {
            panel.querySelector('[data-drh-next]')?.addEventListener('click', () => {
                if (validateDrhBefore(index + 1)) {
                    activateDrhTab(drhTabs[index + 1].dataset.drhTab);
                    drhTabs[index + 1].focus();
                }
            });
            panel.querySelector('[data-drh-previous]')?.addEventListener('click', () => {
                activateDrhTab(drhTabs[index - 1].dataset.drhTab);
                drhTabs[index - 1].focus();
            });
        });

        drhForm.addEventListener('submit', (event) => {
            if (!validateDrhBefore(drhPanels.length)) {
                event.preventDefault();
                submittingDrhForm = false;
                return;
            }
            if (submittingDrhForm) {
                submittingDrhForm = false;
                return;
            }

            window.clearTimeout(drhDraftTimer);
            if (pendingDrhDraftSaves > 0) {
                event.preventDefault();
                submittingDrhForm = true;
                const submitter = event.submitter;
                drhDraftSavePromise.finally(() => {
                    drhForm.requestSubmit(submitter || undefined);
                });
            }
        });
    }

    document.querySelectorAll('.status-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            const panel = tab.closest('[data-candidate-panel]');
            panel.querySelectorAll('.status-tab').forEach((item) => {
                item.classList.toggle('active', item === tab);
                item.setAttribute('aria-pressed', item === tab ? 'true' : 'false');
            });
            panel.querySelectorAll('.doc-upload-item').forEach((row) => {
                row.hidden = tab.dataset.filter !== 'all' && row.dataset.status !== tab.dataset.filter;
            });
        });
    });

    document.querySelectorAll('.doc-upload-item input[type="file"]').forEach((input) => {
        input.addEventListener('change', () => {
            const card = input.closest('.doc-upload-item');
            const status = card.querySelector('.upload-status');
            const fileName = card.querySelector('.selected-file-name');
            const validationMessage = card.querySelector('[data-file-validation-message]');
            if (input.files.length) {
                const maxSizeMb = Number(input.dataset.maxSize);
                if (input.files[0].size > maxSizeMb * 1024 * 1024) {
                    const message = 'Ukuran file melewati batas ' + maxSizeMb + ' MB. Pilih file yang lebih kecil.';
                    input.setCustomValidity(message);
                    input.setAttribute('aria-invalid', 'true');
                    validationMessage.textContent = message;
                    validationMessage.hidden = false;
                    status.textContent = 'File melebihi batas ukuran';
                    status.classList.remove('status-success', 'status-review');
                    status.classList.add('status-warning');
                    fileName.textContent = input.files[0].name;
                    input.reportValidity();
                    return;
                }
                input.setCustomValidity('');
                input.removeAttribute('aria-invalid');
                validationMessage.hidden = true;
                status.textContent = 'Siap diunggah';
                status.classList.add('status-success');
                status.classList.remove('status-pending', 'status-warning', 'status-review');
                fileName.textContent = input.files[0].name;
            } else {
                input.setCustomValidity('');
                input.removeAttribute('aria-invalid');
                validationMessage.hidden = true;
                status.textContent = status.dataset.savedLabel;
                status.classList.toggle('status-success', status.dataset.savedState === 'approved');
                status.classList.toggle('status-warning', status.dataset.savedState === 'revision');
                status.classList.toggle('status-review', status.dataset.savedState === 'pending');
                status.classList.toggle('status-pending', status.dataset.savedState === 'not_uploaded');
            }
        });
    });

    document.querySelectorAll('[data-repeater]').forEach((repeater) => {
        repeater.addEventListener('click', (event) => {
            if (event.target.closest('.add-repeater-row')) {
                const template = repeater.querySelector('template');
                const index = Number(repeater.dataset.nextIndex);
                const html = template.innerHTML.replaceAll('__INDEX__', String(index));
                repeater.dataset.nextIndex = String(index + 1);
                repeater.querySelector('template').insertAdjacentHTML('beforebegin', html);
            }
            if (event.target.closest('.remove-repeater-row')) {
                const rows = repeater.querySelectorAll('.drh-repeater-row');
                if (rows.length > 1) {
                    event.target.closest('.drh-repeater-row').remove();
                } else {
                    rows[0].querySelectorAll('input').forEach((input) => { input.value = ''; });
                }
            }
            if (event.target.closest('.add-repeater-row, .remove-repeater-row')) {
                repeater.querySelector('input, select, textarea')
                    ?.dispatchEvent(new Event('input', { bubbles: true }));
                updateDrhProgress();
            }
        });
    });

    const photoInput = document.querySelector('[data-drh-photo-input]');
    const photoCard = document.querySelector('[data-drh-photo-card]');
    if (photoInput && photoCard) {
        const photoPreview = photoCard.querySelector('[data-drh-photo-preview]');
        const photoPlaceholder = photoCard.querySelector('[data-drh-photo-placeholder]');
        const photoStatus = photoCard.querySelector('[data-drh-photo-status]');
        const photoBtnText = photoCard.querySelector('[data-drh-photo-btn-text]');
        const photoInfo = photoCard.querySelector('[data-drh-photo-info]');
        const photoFeedback = photoCard.querySelector('[data-drh-photo-feedback]');
        const uploadUrl = photoCard.dataset.uploadUrl;

        photoInput.addEventListener('change', async () => {
            const file = photoInput.files && photoInput.files[0];
            if (!file) return;

            const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!validTypes.includes(file.type) && !/\.(jpe?g|png)$/i.test(file.name)) {
                if (photoFeedback) {
                    photoFeedback.hidden = false;
                    photoFeedback.className = 'drh-photo-upload-feedback feedback-error';
                    photoFeedback.textContent = 'Format berkas tidak valid. Harap pilih gambar JPG atau PNG.';
                }
                photoInput.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
                if (photoFeedback) {
                    photoFeedback.hidden = false;
                    photoFeedback.className = 'drh-photo-upload-feedback feedback-error';
                    photoFeedback.textContent = 'Ukuran berkas melebihi batas 2 MB (' + sizeMb + ' MB).';
                }
                photoInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                if (photoPreview) {
                    photoPreview.src = e.target.result;
                    photoPreview.hidden = false;
                }
                if (photoPlaceholder) {
                    photoPlaceholder.hidden = true;
                }
            };
            reader.readAsDataURL(file);

            if (photoInfo) {
                photoInfo.textContent = file.name;
            }
            if (photoFeedback) {
                photoFeedback.hidden = false;
                photoFeedback.className = 'drh-photo-upload-feedback';
                photoFeedback.textContent = 'Mengunggah pas foto dan memperbarui PDF DRH…';
            }

            const formData = new FormData();
            formData.append('pas_foto', file);

            try {
                const response = await fetch(uploadUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });
                const result = await response.json();
                if (response.ok && result.success) {
                    if (photoFeedback) {
                        photoFeedback.hidden = false;
                        photoFeedback.className = 'drh-photo-upload-feedback feedback-success';
                        photoFeedback.textContent = result.message || 'Pas foto berhasil disimpan.';
                    }
                    if (photoStatus) {
                        photoStatus.textContent = 'Foto Tersimpan';
                        photoStatus.className = 'drh-photo-status status-uploaded';
                    }
                    if (photoBtnText) {
                        photoBtnText.textContent = 'Ganti Pas Foto';
                    }
                    if (result.photo_url && photoPreview) {
                        photoPreview.src = result.photo_url;
                    }
                    const doc3 = document.getElementById('candidate-document-3');
                    if (doc3) {
                        doc3.dataset.status = 'uploaded';
                        doc3.dataset.uploaded = '1';
                        const statusBadge = doc3.querySelector('.upload-status');
                        if (statusBadge) {
                            statusBadge.textContent = 'Menunggu review';
                            statusBadge.className = 'upload-status status-review';
                        }
                        const fileNameEl = doc3.querySelector('.selected-file-name');
                        if (fileNameEl && result.original_name) {
                            fileNameEl.textContent = result.original_name;
                        }
                    }
                } else {
                    if (photoFeedback) {
                        photoFeedback.hidden = false;
                        photoFeedback.className = 'drh-photo-upload-feedback feedback-error';
                        photoFeedback.textContent = result.message || 'Gagal mengunggah pas foto.';
                    }
                }
            } catch (err) {
                if (photoFeedback) {
                    photoFeedback.hidden = false;
                    photoFeedback.className = 'drh-photo-upload-feedback feedback-error';
                    photoFeedback.textContent = 'Terjadi kesalahan jaringan saat mengunggah foto.';
                }
            }
        });
    }
</script>
<?= $this->endSection() ?>
