<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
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
                    || ($field['key'] === 'birth_province' && $value === 'other'
                        && trim($fieldValue($drhData, $sectionKey, 'birth_province_other')) === '')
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
        <span class="eyebrow eyebrow-dark">Portal Kandidat Dewan Direksi</span>
        <h1>Selamat Datang, <?= esc($candidate['name']) ?></h1>
        <p>Ikuti 2 langkah di bawah ini untuk menyelesaikan pendaftaran Administrasi Seleksi Direksi LPP RRI.</p>
        <p class="candidate-position">Jabatan yang dilamar: <strong><?= esc($candidate['position']) ?></strong></p>
        <ol class="candidate-flow-guide" aria-label="Alur pengisian pendaftaran">
            <li class="<?= $nextIncompleteDrhTab === null ? 'is-complete' : 'is-current' ?>">
                <span class="flow-step-num" aria-hidden="true">1</span>
                <div>
                    <strong>Isi Data Pribadi &amp; DRH</strong>
                    <small>Draf tersimpan otomatis; PDF DRH dibuat saat Anda menekan Simpan.</small>
                </div>
            </li>
            <li class="<?= $missingRequiredDocumentCount === 0 ? 'is-complete' : ($nextIncompleteDrhTab === null ? 'is-current' : '') ?>">
                <span class="flow-step-num" aria-hidden="true">2</span>
                <div>
                    <strong>Unggah Dokumen Persyaratan</strong>
                    <small>Lengkapi semua berkas wajib. Setelah tersimpan, Anda dapat mengunggah ulang berkas tertentu (maksimal 2 MB per berkas); berkas lama akan diganti.</small>
                </div>
            </li>
        </ol>
    </header>

    <?php if ($missingRequiredDocumentCount > 0 || $nextIncompleteDrhTab !== null): ?>
        <section class="candidate-next-step" aria-labelledby="candidate-next-step-title">
            <div class="candidate-next-step-body">
                <span class="eyebrow eyebrow-dark">Langkah berikutnya</span>
                <?php if ($missingRequiredDocumentCount > 0): ?>
                    <h2 id="candidate-next-step-title">Unggah dokumen persyaratan</h2>
                    <p><?= $missingRequiredDocumentCount ?> dari <?= count($requiredDocuments) ?> dokumen wajib belum diunggah. Lengkapi semua berkas sebelum menyimpan.</p>
                <?php else: ?>
                    <h2 id="candidate-next-step-title">Lengkapi Daftar Riwayat Hidup</h2>
                    <p>Masih ada kolom wajib yang belum lengkap. Draf tersimpan otomatis saat Anda mengisi.</p>
                <?php endif; ?>
            </div>
            <div class="candidate-next-step-action">
                <?php if ($missingRequiredDocumentCount > 0): ?>
                    <button type="button" class="btn btn-primary" data-open-candidate-tab="upload" data-target-document="<?= (int) $nextMissingDocument['id'] ?>">Unggah dokumen</button>
                <?php else: ?>
                    <button type="button" class="btn btn-primary" data-open-candidate-tab="drh" data-target-drh-tab="<?= esc($nextIncompleteDrhTab) ?>">Lengkapi DRH</button>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="summary-grid modern-grid">
        <article class="summary-card summary-highlight">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
            </div>
            <span class="label">Progress Dokumen Wajib</span>
            <span class="value" data-upload-progress><?= $requiredProgressPercent ?>%</span>
            <div class="meta"><?= $uploadedRequiredDocumentCount ?> dari <?= count($requiredDocuments) ?> dokumen wajib sudah tersimpan</div>
            <div class="progress-track<?= $requiredProgressPercent === 100 ? ' progress-complete' : '' ?>" role="progressbar" aria-label="Kelengkapan unggah dokumen wajib" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $requiredProgressPercent ?>"><span class="progress-fill" data-upload-fill style="width: <?= $requiredProgressPercent ?>%"></span></div>
        </article>
        <article class="summary-card">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
            </div>
            <span class="label">Dokumen Wajib</span>
            <span class="value"><?= count($requiredDocuments) ?></span>
            <div class="meta">Dokumen identitas dan formulir seleksi yang harus diunggah</div>
        </article>
        <article class="summary-card">
            <div class="summary-card-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <span class="label">Berkas telah diunggah</span>
            <span class="value"><?= $uploadedRequiredDocumentCount ?></span>
            <div class="meta">Dokumen wajib tersimpan</div>
        </article>
    </section>

    <nav class="candidate-tabs" role="tablist" aria-label="Data pendaftaran kandidat">
        <button type="button" class="candidate-tab active" id="tab-drh" role="tab" aria-selected="true" aria-controls="panel-drh" tabindex="0" data-candidate-tab="drh">
            <span>1. Data Pribadi &amp; DRH</span>
            <span class="tab-badge <?= $nextIncompleteDrhTab === null ? 'is-done' : '' ?>"><?= $nextIncompleteDrhTab === null ? 'Lengkap' : 'Isi DRH' ?></span>
        </button>
        <button type="button" class="candidate-tab" id="tab-upload" role="tab" aria-selected="false" aria-controls="panel-upload" tabindex="-1" data-candidate-tab="upload">
            <span>2. Unggah Dokumen</span>
            <span class="tab-badge <?= $uploadedRequiredDocumentCount === count($requiredDocuments) ? 'is-done' : '' ?>"><?= $uploadedRequiredDocumentCount ?>/<?= count($requiredDocuments) ?></span>
        </button>
    </nav>

    <section class="candidate-tab-panel dashboard-panel" id="panel-drh" role="tabpanel" aria-labelledby="tab-drh" data-candidate-panel="drh" tabindex="-1">
        <div class="panel-header">
            <div>
                <!-- <span class="eyebrow eyebrow-dark">Lampiran 2</span> -->
                <h3>Daftar Riwayat Hidup</h3>
                <p>Lengkapi semua kolom bertanda *. Isi bagian A sebelum melanjutkan ke B. <?= $nipRequired ? 'NIP wajib diisi untuk jabatan pilihan Anda.' : 'NIP bersifat opsional.' ?> Nomor Fax Rumah, Nomor Fax Kantor, dan Daftar Anak bersifat opsional.</p>
            </div>
            <?php if ($drhSavedAt): ?>
                <a href="<?= base_url('candidate/download-drh') ?>" class="btn btn-secondary btn-small" target="_blank" rel="noopener noreferrer">Unduh PDF DRH</a>
            <?php endif; ?>
        </div>

        <form action="<?= esc(parse_url(base_url('candidate/drh'), PHP_URL_PATH)) ?>" method="post" enctype="multipart/form-data" class="drh-form" data-drh-form data-draft-url="<?= esc(parse_url(base_url('candidate/drh/draft'), PHP_URL_PATH)) ?>" data-csrf-token-name="<?= esc(csrf_token()) ?>" novalidate>
            <?= csrf_field() ?>
            <p class="drh-draft-status" data-drh-draft-status data-save-state="<?= $drhSavedAt ? 'saved' : 'info' ?>" role="status" aria-live="polite">
                <?php if ($drhSavedAt): ?>
                    Draf terakhir tersimpan <?= esc(date('d/m/Y H:i', strtotime($drhSavedAt))) ?>. Perubahan berikutnya akan tersimpan otomatis.
                <?php else: ?>
                    Draf akan tersimpan otomatis saat Anda mengisi data. Simpan Daftar Riwayat Hidup untuk mengirim data dan membuat PDF.
                <?php endif; ?>
            </p>
            <button type="button" class="btn btn-outline btn-small drh-retry-save" data-retry-drh-save aria-label="Coba simpan draf lagi" hidden>Coba simpan lagi</button>
            <div class="drh-progress" data-drh-progress role="progressbar" aria-label="Kelengkapan Daftar Riwayat Hidup" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                <div class="drh-progress-heading">
                    <strong>Progres pengisian DRH</strong>
                    <span data-drh-progress-label>Memeriksa kelengkapan…</span>
                </div>
                <div class="progress-track"><span class="progress-fill" data-drh-progress-fill></span></div>
                <p class="drh-incomplete-summary" data-drh-incomplete-summary hidden></p>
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
                <div class="drh-tab-panel" id="drh-panel-<?= esc($tabKey) ?>" role="tabpanel" tabindex="-1"
                    aria-labelledby="drh-tab-<?= esc($tabKey) ?>" data-drh-panel="<?= esc($tabKey) ?>"
                    <?= $tabKey === 'personal' ? '' : 'hidden' ?>>
                    <?php foreach ($tab['sections'] as $sectionKey): ?>
                        <?php $section = $drhSchema[$sectionKey]; ?>
                        <fieldset class="drh-section">
                            <?php $sectionTitle = preg_match('/^([A-Z])\.\s*(.+)$/u', $section['title'], $sectionMatch) ? [$sectionMatch[1], $sectionMatch[2]] : [null, $section['title']]; ?>
                            <legend><?php if ($sectionTitle[0]): ?><span class="registration-step" aria-hidden="true"><?= esc($sectionTitle[0]) ?></span><span class="sr-only"><?= esc($sectionTitle[0]) ?>. </span><?php endif; ?><?= esc($sectionTitle[1]) ?></legend>
                            <?php if ($sectionKey === 'personal'): ?>
                                <div class="drh-photo-card" data-drh-photo-card data-upload-url="<?= esc(parse_url(base_url('candidate/drh/photo'), PHP_URL_PATH)) ?>">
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
                                                <?= ! empty($candidatePhoto['original_name']) ? esc($candidatePhoto['original_name']) : 'Format JPG (Maks. 2 MB)' ?>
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
                                    $spouseFieldAttributes = $sectionKey === 'spouse' ? ' data-drh-spouse-field' : '';
                                    $birthProvinceOther = (string) ($drhData[$sectionKey]['birth_province_other'] ?? '');
                                    $birthCityOther = (string) ($drhData[$sectionKey]['birth_city_other'] ?? '');
                                ?>
                                <div class="form-group <?= $field['type'] === 'textarea' ? 'drh-field-wide' : '' ?>">
                                    <label for="<?= esc($id) ?>"><?= esc($field['label']) ?><?= $fieldRequired || $sectionKey === 'spouse' ? ' <span class="required-mark" aria-hidden="true" data-drh-required-mark>' . ($fieldRequired ? '*' : '') . '</span>' : '' ?></label>
                                    <?php if ($field['type'] === 'textarea'): ?>
                                        <textarea id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control" rows="3"<?= $spouseFieldAttributes ?> <?= $fieldRequired ? 'required' : '' ?>><?= esc($value) ?></textarea>
                                    <?php elseif ($field['type'] === 'province'): ?>
                                        <div class="birth-province-group" data-birth-province-group>
                                            <select id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control"
                                                data-birth-province data-selected-province="<?= esc($value) ?>"
                                                <?= $spouseFieldAttributes ?>
                                                <?= $fieldRequired ? 'required' : '' ?>>
                                                <option value="">Pilih provinsi</option>
                                                <?php foreach ($birthPlaceRegions['provinces'] as $province): ?>
                                                    <option value="<?= esc($province['name']) ?>" <?= $value === $province['name'] ? 'selected' : '' ?>><?= esc($province['name']) ?></option>
                                                <?php endforeach; ?>
                                                <option value="other" <?= $value === 'other' ? 'selected' : '' ?>>Lainnya (isi manual)</option>
                                            </select>
                                            <div class="birth-province-other" data-birth-province-other-group hidden>
                                                <label for="<?= esc($id) ?>-other">Nama provinsi</label>
                                                <textarea id="<?= esc($id) ?>-other"
                                                    name="drh[<?= esc($sectionKey) ?>][birth_province_other]"
                                                    class="form-control" rows="3" data-birth-province-other
                                                    maxlength="2000"><?= esc($birthProvinceOther) ?></textarea>
                                            </div>
                                        </div>
                                    <?php elseif ($field['type'] === 'city'): ?>
                                        <div class="birth-place-group" data-birth-place-group>
                                            <select id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control"
                                                data-birth-city data-selected-city="<?= esc($value) ?>"
                                                <?= $spouseFieldAttributes ?>
                                                <?= $fieldRequired ? 'required' : '' ?> disabled>
                                                <option value="">Pilih provinsi terlebih dahulu</option>
                                            </select>
                                            <div class="birth-city-other" data-birth-city-other-group hidden>
                                                <label for="<?= esc($id) ?>-other">Nama kota/tempat lahir</label>
                                                <textarea id="<?= esc($id) ?>-other" rows="3"
                                                    name="drh[<?= esc($sectionKey) ?>][birth_city_other]"
                                                    class="form-control" data-birth-city-other
                                                    maxlength="2000"><?= esc($birthCityOther) ?></textarea>
                                            </div>
                                        </div>
                                    <?php elseif ($field['type'] === 'select'): ?>
                                        <select id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control"<?= $spouseFieldAttributes ?> <?= $fieldRequired ? 'required' : '' ?>>
                                            <option value="">Pilih</option>
                                            <?php foreach ($field['options'] as $optionValue => $optionLabel): ?>
                                                <?php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; ?>
                                                <option value="<?= esc($optionValue) ?>" <?= $value === $optionValue ? 'selected' : '' ?>><?= esc($optionLabel) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php else: ?>
                                        <input id="<?= esc($id) ?>" type="<?= esc($field['type']) ?>" name="<?= esc($name) ?>" class="form-control" value="<?= esc($value) ?>" <?= $field['type'] === 'date' ? 'max="' . date('Y-m-d') . '"' : '' ?> <?= $sectionKey === 'personal' && $field['key'] === 'birth_date' ? 'data-drh-birth-date' : '' ?> <?= $sectionKey === 'personal' && $field['key'] === 'age' ? 'data-drh-age readonly aria-live="polite" placeholder="Otomatis dihitung dari tanggal lahir"' : '' ?> <?= $sectionKey === 'personal' && $field['key'] === 'position' ? 'readonly' : '' ?><?= $spouseFieldAttributes ?> <?= $fieldRequired ? 'required' : '' ?>>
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
                                    <div class="drh-repeater-header">
                                        <span class="drh-repeater-title">Data #<span data-repeater-number><?= $rowIndex + 1 ?></span></span>
                                        <button type="button" class="btn btn-outline btn-small remove-repeater-row">Hapus baris</button>
                                    </div>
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
                                </div>
                            <?php endforeach; ?>
                            <template>
                                <div class="drh-repeater-row">
                                    <div class="drh-repeater-header">
                                        <span class="drh-repeater-title">Data #<span data-repeater-number>1</span></span>
                                        <button type="button" class="btn btn-outline btn-small remove-repeater-row">Hapus baris</button>
                                    </div>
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
                            : 'Langkah terakhir. Setelah disimpan, PDF Daftar Riwayat Hidup dibuat otomatis dan ditempatkan pada Dokumen Wajib.' ?></p>
                        <div class="form-actions-buttons">
                            <?php if ($drhTabIndex > 0): ?>
                                <button type="button" class="btn btn-outline" data-drh-previous>Sebelumnya</button>
                            <?php endif; ?>
                            <?php if ($drhTabIndex < count($drhTabs) - 1): ?>
                                <?php if ($drhSavedAt): ?>
                                    <button type="submit" class="btn btn-secondary">Simpan DRH</button>
                                <?php endif; ?>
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

    <section class="candidate-tab-panel dashboard-panel" id="panel-upload" role="tabpanel" aria-labelledby="tab-upload" data-candidate-panel="upload" tabindex="-1" hidden>
        <?php
            $personalGroupDocuments = array_values(array_filter($documents, static fn ($doc) => $doc['group'] === 'personal'));
            $requiredGroupDocuments = array_values(array_filter($documents, static fn ($doc) => $doc['group'] === 'required'));
            $allDocumentsCount = count($documents);
            $allUploadedCount = count(array_filter($documents, static fn ($doc) => $doc['uploaded']));
            $allPendingCount = $allDocumentsCount - $allUploadedCount;
        ?>
        <div class="panel-header">
            <div>
                <h3>Unggah Dokumen Persyaratan</h3>
                <p>Unduh formulir yang tersedia, lengkapi dan bubuhkan materai Rp10.000,- jika dipersyaratkan, lalu pilih atau seret berkas pada dokumen terkait (maks. 2 MB per berkas).</p>
            </div>
            <span class="status-pill <?= $allUploadedCount === $allDocumentsCount ? 'success' : 'status-muted' ?>"><?= $allUploadedCount ?>/<?= $allDocumentsCount ?> diunggah</span>
        </div>

        <div class="doc-upload-toolbar">
            <div class="doc-search-box">
                <label for="candidate-doc-search" class="sr-only">Cari dokumen</label>
                <input id="candidate-doc-search" type="search" class="form-control" placeholder="Cari dokumen, mis. KTP, NPWP, SKCK, Pakta…" autocomplete="off" data-doc-search>
            </div>
            <div class="status-tabs" role="group" aria-label="Filter dokumen">
                <button type="button" class="status-tab active" data-filter="all" aria-pressed="true">Semua (<?= $allDocumentsCount ?>)</button>
                <button type="button" class="status-tab" data-filter="pending" aria-pressed="false">Belum diunggah (<?= $allPendingCount ?>)</button>
                <button type="button" class="status-tab" data-filter="uploaded" aria-pressed="false">Berkas telah diunggah (<?= $allUploadedCount ?>)</button>
            </div>
        </div>

        <form action="<?= esc(parse_url(base_url('candidate/documents'), PHP_URL_PATH)) ?>" method="post" enctype="multipart/form-data" class="doc-upload-form" data-doc-upload-form>
            <?= csrf_field() ?>
            <input type="hidden" name="return_tab" value="required">
            <?php foreach ([
                'personal' => ['title' => 'A. Dokumen Identitas & Pendukung', 'items' => $personalGroupDocuments],
                'required' => ['title' => 'B. Dokumen Wajib & Surat Pernyataan', 'items' => $requiredGroupDocuments],
            ] as $groupKey => $groupData): ?>
                <div class="doc-group-block" id="panel-<?= esc($groupKey) ?>" data-doc-group>
                    <h4 class="doc-group-title"><?= esc($groupData['title']) ?></h4>
                    <div class="doc-upload-grid">
                        <?php foreach ($groupData['items'] as $document): ?>
                            <?php
                                    $savedDocumentLabel = $document['uploaded'] ? 'Berkas telah diunggah' : 'Belum diunggah';
                                    $documentSearchText = $document['display_number'] . ' ' . $document['display_name']
                                        . ' ' . implode(' ', $document['sub_items']);
                                    $isDrhDocument = (int) $document['id'] === \App\Libraries\CandidateDocumentCatalog::DRH_DOCUMENT_KEY;
                                    $showDownloadLink = $document['download_url'] !== null
                                        && (! $isDrhDocument || $document['generated']);
                            ?>
                                    <div class="doc-upload-item" id="candidate-document-<?= (int) $document['id'] ?>" data-status="<?= $document['uploaded'] ? 'uploaded' : 'pending' ?>" data-uploaded="<?= $document['uploaded'] ? '1' : '0' ?>" data-required="<?= empty($document['additional']) ? '1' : '0' ?>" data-review="<?= $document['uploaded'] ? 'uploaded' : 'none' ?>" data-doc-name="<?= esc(mb_strtolower($documentSearchText, 'UTF-8')) ?>">
                                <div class="doc-header-row">
                                        <div class="doc-label">
                                            <span class="doc-label-number"><?= (int) $document['display_number'] ?>.</span>
                                            <div class="doc-label-content">
                                                <span><?= esc($document['display_name']) ?></span>
                                                <?php if ($document['sub_items'] !== []): ?>
                                                    <ul class="doc-label-subitems">
                                                        <?php foreach ($document['sub_items'] as $subItem): ?>
                                                            <li><?= esc($subItem) ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php if ($showDownloadLink): ?>
                                        <div class="doc-download-links">
                                            <a href="<?= esc($document['download_url']) ?>" class="btn btn-secondary btn-small" target="_blank" rel="noopener noreferrer" <?= $document['generated'] ? '' : 'download' ?>>
                                                <?= $document['generated'] ? 'Unduh Dokumen yang telah terisi secara Otomatis' : 'Unduh Form' ?>
                                            </a>
                                            <!-- <?php if ($document['generated']): ?>
                                                <a href="<?= base_url(rawurlencode($document['file'])) ?>" class="btn btn-outline btn-small" target="_blank" rel="noopener noreferrer" download>Form Kosong</a>
                                            <?php endif; ?> -->
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="doc-upload-status-row">
                                    <span class="upload-status <?= $document['uploaded'] ? 'status-success' : 'status-pending' ?>" data-saved-label="<?= esc($savedDocumentLabel) ?>" data-saved-state="<?= $document['uploaded'] ? 'uploaded' : 'not_uploaded' ?>" aria-live="polite">
                                        <?= esc($savedDocumentLabel) ?>
                                    </span>
                                    <span class="selected-file-name" data-saved-name="<?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?>"><?= esc($document['original_name'] ?? 'Belum ada file dipilih') ?></span>
                                </div>
                                <?php if ($isDrhDocument): ?>
                                    <p class="doc-review-note">
                                        <?= $document['generated']
                                            ? 'PDF ini terisi otomatis dari data Daftar Riwayat Hidup yang disimpan.'
                                            : 'Simpan data Daftar Riwayat Hidup pada tab Data Pribadi & DRH untuk mengisi dan menyimpan PDF ini secara otomatis.' ?>
                                        Anda tetap dapat mengunggah salinan yang sudah ditandatangani.
                                    </p>
                                <?php endif; ?>
                                <?php if ($document['preview_url']): ?>
                                    <a href="<?= esc($document['preview_url']) ?>"
                                       class="btn btn-outline btn-small"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       data-preview-trigger
                                       data-preview-url="<?= esc($document['preview_url']) ?>"
                                       data-preview-title="<?= (int) $document['display_number'] ?>. <?= esc($document['name']) ?>"
                                       data-preview-filename="<?= esc($document['original_name'] ?? 'Dokumen tersimpan') ?>">Lihat file tersimpan</a>
                                <?php endif; ?>
                                <label class="document-file-picker">
                                    <span><?= $isDrhDocument ? 'Unggah salinan yang sudah ditandatangani (opsional)' : ($document['uploaded'] ? 'Pilih atau seret file pengganti' : 'Pilih atau seret file ke sini') ?> (<?= implode('/', array_map('strtoupper', $document['extensions'])) ?>, maks. <?= (int) $document['max_size_mb'] ?> MB)</span>
                                    <input type="file" name="documents[<?= (int) $document['id'] ?>]" accept="<?= esc($document['accept']) ?>" data-max-size="<?= (int) $document['max_size_mb'] ?>">
                                </label>
                                <p class="file-validation-message" data-file-validation-message role="alert" hidden></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            <p class="empty-state" data-filter-empty hidden>Tidak ada dokumen yang cocok dengan pencarian atau filter ini.</p>
            <div class="doc-upload-actions-shell" data-doc-actions-shell>
                <div class="form-actions form-actions-sticky">
                    <div>
                        <?php if ($missingRequiredDocumentCount > 0): ?>
                            <p>Pilih semua berkas wajib yang belum diunggah sebelum menyimpan. Berkas lama diganti bila Anda memilih file baru.</p>
                        <?php else: ?>
                            <p>Pilih berkas yang ingin diunggah ulang. Berkas lama akan diganti dan dokumen akan perlu diverifikasi kembali.</p>
                        <?php endif; ?>
                        <span class="upload-selected-count" data-selected-count aria-live="polite" hidden></span>
                    </div>
                    <div class="form-actions-buttons">
                        <button type="submit" class="btn btn-primary" data-doc-submit><?= $missingRequiredDocumentCount > 0 ? 'Simpan Semua Dokumen' : 'Simpan atau Ganti Dokumen' ?></button>
                    </div>
                </div>
            </div>
        </form>
    </section>


    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Status Seleksi</h3>
            <div class="panel-header-actions">
                <span class="status-pill <?= $requiredProgressPercent === 100 ? 'success' : 'info' ?>">
                    <?= $requiredProgressPercent === 100 ? 'Berkas telah diunggah' : 'Lengkapi Dokumen' ?>
                </span>
                <button type="button" class="btn btn-outline btn-small" onclick="window.print()">Cetak Ringkasan</button>
            </div>
        </div>
        <ul class="activity-list">
            <li><span>Pendaftaran</span><small>Akun aktif: <?= esc($candidate['email']) ?></small></li>
            <li><span>Verifikasi Administrasi</span><small><?= $uploadedRequiredDocumentCount ?> dari <?= count($requiredDocuments) ?> dokumen wajib sudah diunggah</small></li>
        </ul>
    </section>
</div>

<dialog class="doc-preview-modal" data-preview-modal aria-labelledby="candidate-preview-modal-title">
    <div class="doc-preview-header">
        <div>
            <h3 id="candidate-preview-modal-title" data-preview-modal-title>Pratinjau Dokumen</h3>
            <small data-preview-modal-filename></small>
        </div>
        <div class="doc-preview-actions">
            <a href="#" class="btn btn-outline btn-small" target="_blank" rel="noopener noreferrer" data-preview-modal-external>Buka di tab baru</a>
            <button type="button" class="btn btn-primary btn-small" data-preview-modal-close>Tutup</button>
        </div>
    </div>
    <div class="doc-preview-body" data-preview-modal-body></div>
</dialog>

<dialog class="confirm-upload-modal" data-confirm-upload-modal aria-labelledby="confirm-upload-modal-title">
    <div class="confirm-upload-content">
        <h3 id="confirm-upload-modal-title" data-confirm-upload-title>Konfirmasi Simpan Dokumen</h3>
        <p data-confirm-upload-message>Apakah anda yakin semua dokumen sudah terisi dengan lengkap dan benar?</p>
        <div class="confirm-upload-actions">
            <button type="button" class="btn btn-outline" data-confirm-upload-cancel>Batal</button>
            <button type="button" class="btn btn-primary" data-confirm-upload-submit>Ya, Simpan Semua Dokumen</button>
        </div>
    </div>
</dialog>

<script type="application/json" id="birth-place-regions"><?= json_encode($birthPlaceRegions['provinces'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
<script src="<?= base_url('js/candidate-drh-age.js') ?>"></script>
<script src="<?= base_url('js/candidate-drh-photo.js') ?>"></script>
<script src="<?= base_url('js/candidate-dashboard-tabs.js') ?>"></script>
<script>
    const birthPlaceRegions = JSON.parse(document.getElementById('birth-place-regions').textContent);
    document.querySelectorAll('[data-birth-place-group]').forEach((group) => {
        const provinceSelect = group.closest('.drh-section').querySelector('[data-birth-province]');
        const provinceOtherGroup = group.closest('.drh-section').querySelector('[data-birth-province-other-group]');
        const provinceOtherInput = group.closest('.drh-section').querySelector('[data-birth-province-other]');
        const citySelect = group.querySelector('[data-birth-city]');
        const otherGroup = group.querySelector('[data-birth-city-other-group]');
        const otherInput = group.querySelector('[data-birth-city-other]');
        const savedProvince = provinceSelect.dataset.selectedProvince;
        const savedCity = citySelect.dataset.selectedCity;
        const savedOtherProvince = provinceOtherInput.value;
        const savedOtherCity = otherInput.value;

        const updateOtherProvince = (show, value = '') => {
            provinceOtherGroup.hidden = !show;
            provinceOtherInput.required = show && provinceSelect.required;
            if (show && value && !provinceOtherInput.value) {
                provinceOtherInput.value = value;
            }
            if (!show) {
                provinceOtherInput.value = '';
            }
        };
        const updateOtherCity = (show, value = '') => {
            otherGroup.hidden = !show;
            otherInput.required = show && citySelect.required;
            if (show && value && !otherInput.value) {
                otherInput.value = value;
            }
            if (!show) {
                otherInput.value = '';
            }
        };
        const populateCities = (selectedCity = '') => {
            const province = birthPlaceRegions.find((item) => item.name === provinceSelect.value);
            const manualProvince = provinceSelect.value === 'other';
            const provinceSelected = province !== undefined || manualProvince;
            citySelect.replaceChildren(new Option(
                provinceSelected ? 'Pilih kabupaten/kota' : 'Pilih provinsi terlebih dahulu',
                ''
            ));
            citySelect.disabled = !provinceSelected;
            if (!provinceSelected) {
                citySelect.value = '';
                updateOtherCity(false);
                return;
            }

            province?.cities.forEach((city) => citySelect.add(new Option(city.name, city.code)));
            citySelect.add(new Option('Lainnya (isi manual)', 'other'));

            const matchingCity = province?.cities.find((city) =>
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

        const matchingProvince = birthPlaceRegions.find((item) => item.name === savedProvince);
        if (matchingProvince) {
            provinceSelect.value = matchingProvince.name;
            updateOtherProvince(false);
        } else if (savedProvince) {
            provinceSelect.value = 'other';
            updateOtherProvince(true, savedProvince === 'other' ? savedOtherProvince : savedProvince);
        } else {
            provinceSelect.value = '';
            updateOtherProvince(false);
        }
        provinceSelect.addEventListener('change', () => {
            updateOtherProvince(provinceSelect.value === 'other');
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
    const activateCandidateTab = (tabKey, focusPanel = true, updateHash = true) => {
        window.activateDashboardTab(Array.from(candidateTabs), Array.from(candidatePanels), tabKey, {
            tabDataKey: 'candidateTab',
            panelDataKey: 'candidatePanel',
            focusPanel,
            updateHash,
        });
    };
    candidateTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            activateCandidateTab(tab.dataset.candidateTab);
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
        activateCandidateTab(initialTab, false, false);
    }
    if (initialHash === 'required' && <?= $nextMissingDocument !== null ? 'true' : 'false' ?>) {
        const firstMissingDocument = document.getElementById('candidate-document-<?= $nextMissingDocument !== null ? (int) $nextMissingDocument['id'] : 0 ?>');
        const firstMissingInput = firstMissingDocument?.querySelector('input[type="file"]');
        firstMissingDocument?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstMissingInput?.focus({ preventScroll: true });
    }

    const docUploadPanel = document.querySelector('[data-candidate-panel="upload"]');
    const docUploadToolbar = docUploadPanel?.querySelector('.doc-upload-toolbar');
    const actionShell = docUploadPanel?.querySelector('[data-doc-actions-shell]');
    const actionBar = actionShell?.querySelector('.form-actions-sticky');
    if (docUploadPanel && docUploadToolbar && actionShell && actionBar) {
        let isActionBarFloating = false;
        const setActionBarFloating = (shouldFloat) => {
            if (isActionBarFloating === shouldFloat) {
                return;
            }

            isActionBarFloating = shouldFloat;
            actionShell.classList.toggle('is-floating', shouldFloat);
            docUploadPanel.classList.toggle('has-floating-actions', shouldFloat);
            if (shouldFloat) {
                updateFloatingActionHeight();
            } else {
                actionShell.style.removeProperty('height');
                docUploadPanel.style.removeProperty('--doc-actions-height');
            }
        };
        const updateFloatingActionHeight = () => {
            if (!isActionBarFloating) {
                return;
            }

            const height = `${actionBar.offsetHeight}px`;
            actionShell.style.height = height;
            docUploadPanel.style.setProperty('--doc-actions-height', height);
        };
        const updateActionBarFloating = () => {
            const actionBounds = actionShell.getBoundingClientRect();
            const toolbarBounds = docUploadToolbar.getBoundingClientRect();
            const actionIsVisible = actionBounds.bottom > 0 && actionBounds.top < window.innerHeight;
            const actionIsAboveViewport = actionBounds.bottom <= 0;
            const toolbarIsBelowViewport = toolbarBounds.top >= window.innerHeight;
            // Preserve the floating action while scrolling up through the filter toolbar.
            const shouldFloat = !docUploadPanel.hidden && (
                actionIsVisible
                || (
                    isActionBarFloating
                    && !actionIsAboveViewport
                    && !toolbarIsBelowViewport
                )
            );

            setActionBarFloating(shouldFloat);
        };

        window.addEventListener('scroll', updateActionBarFloating, { passive: true });
        window.addEventListener('resize', updateActionBarFloating);

        const uploadPanelObserver = new MutationObserver(() => {
            if (docUploadPanel.hidden) {
                setActionBarFloating(false);
            } else {
                updateActionBarFloating();
            }
        });
        uploadPanelObserver.observe(docUploadPanel, { attributes: true, attributeFilter: ['hidden'] });
        window.addEventListener('resize', updateFloatingActionHeight);

        if ('ResizeObserver' in window) {
            const uploadPanelResizeObserver = new ResizeObserver(updateActionBarFloating);
            uploadPanelResizeObserver.observe(docUploadPanel);
        }

        updateActionBarFloating();
    }

    const drhForm = document.querySelector('[data-drh-form]');
    const drhDraftStatus = document.querySelector('[data-drh-draft-status]');
    const drhRetrySaveButton = document.querySelector('[data-retry-drh-save]');
    const drhTabs = Array.from(document.querySelectorAll('[data-drh-tab]'));
    const drhPanels = Array.from(document.querySelectorAll('[data-drh-panel]'));
    const updateDrhProgress = () => {
        let totalFields = 0;
        let completedFields = 0;
        const incompleteTabs = [];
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
                const tabTitleText = tab.querySelector('.drh-tab-title')?.textContent?.trim() || '';
                if (missing && tabTitleText) {
                    incompleteTabs.push(tabTitleText);
                }
                tab.setAttribute('aria-label', tab.textContent.trim().replace(/· (Perlu dilengkapi|Lengkap)$/, '') + (missing ? ', perlu dilengkapi' : ', lengkap'));
            }
        });
        const percentage = totalFields ? Math.round((completedFields / totalFields) * 100) : 100;
        const progress = document.querySelector('[data-drh-progress]');
        const progressFill = document.querySelector('[data-drh-progress-fill]');
        const progressLabel = document.querySelector('[data-drh-progress-label]');
        const incompleteSummary = document.querySelector('[data-drh-incomplete-summary]');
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
        if (incompleteSummary) {
            incompleteSummary.textContent = incompleteTabs.length
                ? 'Perlu dilengkapi: ' + incompleteTabs.join(', ')
                : '';
            incompleteSummary.hidden = incompleteTabs.length === 0;
        }
    };
    let drhDraftTimer;
    let drhDraftRevision = 0;
    let pendingDrhDraftSaves = 0;
    let drhDraftSavePromise = Promise.resolve();
    let submittingDrhForm = false;
    const scrollDrhTabListIntoView = () => {
        drhTabs[0]?.parentElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
    };
    const activateDrhTab = (tabKey, updateHash = true, focusPanel = false) => {
        window.activateDashboardTab(drhTabs, drhPanels, tabKey, {
            tabDataKey: 'drhTab',
            panelDataKey: 'drhPanel',
            hashPrefix: 'drh-',
            updateHash,
            focusPanel,
        });
        const activeTab = drhTabs.find((tab) => tab.dataset.drhTab === tabKey);
        if (activeTab && activeTab.parentElement.scrollWidth > activeTab.parentElement.clientWidth) {
            activeTab.parentElement.scrollTo({ left: activeTab.offsetLeft - 12, behavior: 'smooth' });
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
    const updateSpouseRequiredFields = () => {
        const maritalStatus = drhForm.querySelector('[name="drh[personal][marital_status]"]');
        const status = (maritalStatus?.value || '').trim().toLowerCase();
        const spouseRequired = !['belum kawin', 'janda', 'duda'].includes(status);
        drhForm.querySelectorAll('[data-drh-spouse-field]').forEach((field) => {
            field.required = spouseRequired;
            const requiredMark = field.closest('.form-group')?.querySelector('[data-drh-required-mark]');
            if (requiredMark) {
                requiredMark.textContent = spouseRequired ? '*' : '';
            }
            if (!spouseRequired) {
                clearDrhFieldError(field);
            }
        });
        drhForm.querySelectorAll('[data-birth-province-other-group], [data-birth-city-other-group]').forEach((group) => {
            const provinceGroup = group.hasAttribute('data-birth-province-other-group');
            const field = group.querySelector('textarea');
            const select = group.closest('.drh-section').querySelector(
                provinceGroup ? '[data-birth-province]' : '[data-birth-city]'
            );
            field.required = !group.hidden && select.required;
        });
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
                if (event.target.matches('[name="drh[personal][marital_status]"]')) {
                    updateSpouseRequiredFields();
                }
                updateDrhFieldError(event.target);
                updateDrhProgress();
                scheduleDrhDraftSave();
            }
        });

        const requestedDrhTab = initialHash.startsWith('drh-') ? initialHash.slice(4) : 'personal';
        const requestedIndex = drhTabs.findIndex((tab) => tab.dataset.drhTab === requestedDrhTab);
        activateDrhTab(requestedIndex >= 0 ? requestedDrhTab : 'personal', false);
        updateSpouseRequiredFields();
        updateDrhProgress();

        drhTabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
                const activeIndex = drhPanels.findIndex((panel) => !panel.hidden);
                if (index > activeIndex && !validateDrhBefore(index)) {
                    return;
                }
                activateDrhTab(tab.dataset.drhTab, true, true);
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
                    const nextTab = drhTabs[index + 1];
                    activateDrhTab(nextTab.dataset.drhTab, true);
                    nextTab.focus({ preventScroll: true });
                    scrollDrhTabListIntoView();
                }
            });
            panel.querySelector('[data-drh-previous]')?.addEventListener('click', () => {
                const previousTab = drhTabs[index - 1];
                activateDrhTab(previousTab.dataset.drhTab, true);
                previousTab.focus({ preventScroll: true });
                scrollDrhTabListIntoView();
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

    const uploadPanel = document.getElementById('panel-upload');
    const docSearchInput = uploadPanel?.querySelector('[data-doc-search]');
    const filterUploadDocuments = () => {
        if (!uploadPanel) {
            return;
        }
        const activeFilterTab = uploadPanel.querySelector('.status-tab.active');
        const filter = activeFilterTab ? activeFilterTab.dataset.filter : 'all';
        const query = (docSearchInput?.value || '').trim().toLowerCase();
        let totalVisible = 0;

        uploadPanel.querySelectorAll('[data-doc-group]').forEach((group) => {
            let groupVisible = 0;
            group.querySelectorAll('.doc-upload-item').forEach((row) => {
                const matchesStatus = filter === 'all' || row.dataset.status === filter;
                const matchesQuery = !query || (row.dataset.docName || '').includes(query);
                const visible = matchesStatus && matchesQuery;
                row.hidden = !visible;
                if (visible) {
                    groupVisible++;
                    totalVisible++;
                }
            });
            group.hidden = groupVisible === 0;
        });

        const emptyState = uploadPanel.querySelector('[data-filter-empty]');
        if (emptyState) {
            emptyState.hidden = totalVisible > 0;
        }
    };

    document.querySelectorAll('.status-tab').forEach((tab) => {
        tab.addEventListener('click', () => {
            const panel = tab.closest('[data-candidate-panel]');
            panel.querySelectorAll('.status-tab').forEach((item) => {
                item.classList.toggle('active', item === tab);
                item.setAttribute('aria-pressed', item === tab ? 'true' : 'false');
            });
            filterUploadDocuments();
        });
    });
    docSearchInput?.addEventListener('input', filterUploadDocuments);

    document.querySelectorAll('.doc-upload-item').forEach((card) => {
        const input = card.querySelector('input[type="file"]');
        if (!input) {
            return;
        }
        ['dragenter', 'dragover'].forEach((eventName) => {
            card.addEventListener(eventName, (event) => {
                event.preventDefault();
                card.dataset.dragover = '1';
            });
        });
        ['dragleave', 'drop'].forEach((eventName) => {
            card.addEventListener(eventName, (event) => {
                event.preventDefault();
                delete card.dataset.dragover;
            });
        });
        card.addEventListener('drop', (event) => {
            const files = event.dataTransfer?.files;
            if (files && files.length > 0) {
                const dt = new DataTransfer();
                dt.items.add(files[0]);
                input.files = dt.files;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    });

    const formatFileSize = (bytes) => {
        if (bytes >= 1024 * 1024) {
            return (bytes / (1024 * 1024)).toFixed(1).replace('.', ',') + ' MB';
        }
        return Math.max(1, Math.round(bytes / 1024)) + ' KB';
    };

    const isAcceptedFile = (file, acceptAttr) => {
        if (!acceptAttr) {
            return true;
        }
        const allowed = acceptAttr.split(',').map((item) => item.trim().toLowerCase()).filter(Boolean);
        const fileNameLower = file.name.toLowerCase();
        const fileTypeLower = (file.type || '').toLowerCase();
        return allowed.some((rule) => {
            if (rule.startsWith('.')) {
                return fileNameLower.endsWith(rule);
            }
            if (rule.endsWith('/*')) {
                return fileTypeLower.startsWith(rule.slice(0, -1));
            }
            return fileTypeLower === rule;
        });
    };

    document.querySelectorAll('.doc-upload-item input[type="file"]').forEach((input) => {
        input.addEventListener('change', () => {
            const card = input.closest('.doc-upload-item');
            const status = card.querySelector('.upload-status');
            const fileName = card.querySelector('.selected-file-name');
            const validationMessage = card.querySelector('[data-file-validation-message]');
            if (input.files.length) {
                const file = input.files[0];
                const maxSizeMb = Number(input.dataset.maxSize);
                if (!isAcceptedFile(file, input.accept)) {
                    const message = 'Format file tidak sesuai (' + input.accept.toUpperCase() + '). Pilih file dengan format yang benar.';
                    input.value = '';
                    input.setCustomValidity(message);
                    input.setAttribute('aria-invalid', 'true');
                    delete card.dataset.selected;
                    validationMessage.textContent = message;
                    validationMessage.hidden = false;
                    status.textContent = 'Format file tidak sesuai';
                    status.classList.remove('status-success', 'status-review');
                    status.classList.add('status-warning');
                    fileName.textContent = file.name;
                    updateFormSelectedCount(input.closest('[data-doc-upload-form]'));
                    input.reportValidity();
                    return;
                }
                if (file.size > maxSizeMb * 1024 * 1024) {
                    const message = 'Ukuran file melewati batas ' + maxSizeMb + ' MB. Pilih file yang lebih kecil.';
                    input.setCustomValidity(message);
                    input.setAttribute('aria-invalid', 'true');
                    delete card.dataset.selected;
                    validationMessage.textContent = message;
                    validationMessage.hidden = false;
                    status.textContent = 'File melebihi batas ukuran';
                    status.classList.remove('status-success', 'status-review');
                    status.classList.add('status-warning');
                    fileName.textContent = file.name + ' (' + formatFileSize(file.size) + ')';
                    updateFormSelectedCount(input.closest('[data-doc-upload-form]'));
                    input.reportValidity();
                    return;
                }
                input.setCustomValidity('');
                input.removeAttribute('aria-invalid');
                validationMessage.hidden = true;
                card.dataset.selected = '1';
                status.textContent = 'Siap diunggah (klik Simpan Semua Dokumen)';
                status.classList.add('status-success');
                status.classList.remove('status-pending', 'status-warning', 'status-review');
                fileName.textContent = file.name + ' (' + formatFileSize(file.size) + ')';
            } else {
                input.setCustomValidity('');
                input.removeAttribute('aria-invalid');
                validationMessage.hidden = true;
                delete card.dataset.selected;
                status.textContent = status.dataset.savedLabel;
                status.classList.remove('status-warning', 'status-review');
                status.classList.toggle('status-success', status.dataset.savedState === 'uploaded');
                status.classList.toggle('status-pending', status.dataset.savedState === 'not_uploaded');
                fileName.textContent = fileName.dataset.savedName || 'Belum ada file dipilih';
            }
            updateFormSelectedCount(input.closest('[data-doc-upload-form]'));
        });
    });

    let isSubmittingDocuments = false;
    const updateFormSelectedCount = (form) => {
        if (!form) {
            return;
        }
        const selectedFiles = Array.from(form.querySelectorAll('input[type="file"]'))
            .filter((el) => el.files && el.files.length > 0).length;
        const counter = form.querySelector('[data-selected-count]');
        if (counter) {
            counter.textContent = selectedFiles > 0 ? selectedFiles + ' berkas baru siap diunggah' : '';
            counter.hidden = selectedFiles === 0;
        }
    };
    const confirmUploadModal = document.querySelector('[data-confirm-upload-modal]');
    const confirmUploadTitle = confirmUploadModal?.querySelector('[data-confirm-upload-title]');
    const confirmUploadMessage = confirmUploadModal?.querySelector('[data-confirm-upload-message]');
    const confirmUploadSubmitBtn = confirmUploadModal?.querySelector('[data-confirm-upload-submit]');
    const confirmUploadCancelBtn = confirmUploadModal?.querySelector('[data-confirm-upload-cancel]');
    let pendingUploadForm = null;
    let confirmedUpload = false;

    if (confirmUploadModal) {
        confirmUploadCancelBtn?.addEventListener('click', () => {
            pendingUploadForm = null;
            confirmUploadModal.close();
        });
        confirmUploadModal.addEventListener('click', (event) => {
            if (event.target === confirmUploadModal) {
                pendingUploadForm = null;
                confirmUploadModal.close();
            }
        });
        confirmUploadSubmitBtn?.addEventListener('click', () => {
            if (!pendingUploadForm) {
                return;
            }
            confirmedUpload = true;
            const targetForm = pendingUploadForm;
            pendingUploadForm = null;
            confirmUploadModal.close();
            targetForm.requestSubmit();
        });
    }

    document.querySelectorAll('[data-doc-upload-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const selectedCount = Array.from(form.querySelectorAll('input[type="file"]'))
                .filter((el) => el.files && el.files.length > 0).length;
            const missingCard = Array.from(form.querySelectorAll('.doc-upload-item[data-required="1"]'))
                .find((card) => card.dataset.uploaded !== '1' && !card.querySelector('input[type="file"]').files.length);
            if (missingCard) {
                event.preventDefault();
                const allTab = uploadPanel?.querySelector('[data-filter="all"]');
                if (allTab && !allTab.classList.contains('active')) {
                    allTab.click();
                }
                if (docSearchInput) {
                    docSearchInput.value = '';
                    filterUploadDocuments();
                }
                const input = missingCard.querySelector('input[type="file"]');
                const validationMessage = missingCard.querySelector('[data-file-validation-message]');
                const message = 'Pilih berkas ini sebelum menyimpan semua dokumen.';
                input.setCustomValidity(message);
                input.setAttribute('aria-invalid', 'true');
                validationMessage.textContent = message;
                validationMessage.hidden = false;
                missingCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
                input.focus();
                input.reportValidity();
                return;
            }
            if (confirmUploadModal && typeof confirmUploadModal.showModal === 'function' && !confirmedUpload) {
                event.preventDefault();
                if (!form.reportValidity()) {
                    return;
                }
                if (selectedCount === 0) {
                    if (confirmUploadTitle) {
                        confirmUploadTitle.textContent = 'Belum Ada File Dipilih';
                    }
                    if (confirmUploadMessage) {
                        confirmUploadMessage.textContent = 'Pilih minimal satu file baru untuk diunggah terlebih dahulu.';
                    }
                    if (confirmUploadSubmitBtn) {
                        confirmUploadSubmitBtn.hidden = true;
                    }
                    if (confirmUploadCancelBtn) {
                        confirmUploadCancelBtn.textContent = 'Tutup';
                    }
                    pendingUploadForm = null;
                    confirmUploadModal.showModal();
                    return;
                }
                if (confirmUploadTitle) {
                    confirmUploadTitle.textContent = 'Konfirmasi Simpan Dokumen';
                }
                if (confirmUploadMessage) {
                    confirmUploadMessage.textContent = 'Apakah anda yakin semua dokumen sudah terisi dengan lengkap dan benar? (' + selectedCount + ' berkas baru akan diunggah)';
                }
                if (confirmUploadSubmitBtn) {
                    confirmUploadSubmitBtn.hidden = false;
                }
                if (confirmUploadCancelBtn) {
                    confirmUploadCancelBtn.textContent = 'Batal';
                }
                pendingUploadForm = form;
                confirmUploadModal.showModal();
                return;
            }
            confirmedUpload = false;
            isSubmittingDocuments = true;
            const btn = form.querySelector('[data-doc-submit]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Mengunggah…';
            }
        });
    });
    window.addEventListener('beforeunload', (event) => {
        if (isSubmittingDocuments) {
            return;
        }
        const hasPendingFile = Array.from(document.querySelectorAll('[data-doc-upload-form] input[type="file"]'))
            .some((el) => el.files && el.files.length > 0);
        if (hasPendingFile) {
            event.preventDefault();
            event.returnValue = '';
        }
    });

    const renumberRepeaterRows = (repeater) => {
        repeater.querySelectorAll('.drh-repeater-row [data-repeater-number]').forEach((el, idx) => {
            el.textContent = String(idx + 1);
        });
    };

    document.querySelectorAll('[data-repeater]').forEach((repeater) => {
        renumberRepeaterRows(repeater);
        repeater.addEventListener('click', (event) => {
            if (event.target.closest('.add-repeater-row')) {
                const template = repeater.querySelector('template');
                const index = Number(repeater.dataset.nextIndex);
                const html = template.innerHTML.replaceAll('__INDEX__', String(index));
                repeater.dataset.nextIndex = String(index + 1);
                repeater.querySelector('template').insertAdjacentHTML('beforebegin', html);
            }
            if (event.target.closest('.remove-repeater-row')) {
                const row = event.target.closest('.drh-repeater-row');
                const hasContent = Array.from(row.querySelectorAll('input, select, textarea'))
                    .some((field) => field.value.trim() !== '');
                if (hasContent && !window.confirm('Hapus baris data ini?')) {
                    return;
                }
                const rows = repeater.querySelectorAll('.drh-repeater-row');
                if (rows.length > 1) {
                    row.remove();
                } else {
                    rows[0].querySelectorAll('input').forEach((input) => { input.value = ''; });
                }
            }
            if (event.target.closest('.add-repeater-row, .remove-repeater-row')) {
                renumberRepeaterRows(repeater);
                repeater.querySelector('input, select, textarea')
                    ?.dispatchEvent(new Event('input', { bubbles: true }));
                updateDrhProgress();
            }
        });
    });

    window.initCandidateDrhPhotoUpload();

    const candidatePreviewModal = document.querySelector('[data-preview-modal]');
    if (candidatePreviewModal && typeof candidatePreviewModal.showModal === 'function') {
        const modalTitle = candidatePreviewModal.querySelector('[data-preview-modal-title]');
        const modalFilename = candidatePreviewModal.querySelector('[data-preview-modal-filename]');
        const modalExternal = candidatePreviewModal.querySelector('[data-preview-modal-external]');
        const modalBody = candidatePreviewModal.querySelector('[data-preview-modal-body]');
        const closeModal = () => {
            candidatePreviewModal.close();
            modalBody.replaceChildren();
        };
        document.querySelectorAll('[data-preview-trigger]').forEach((trigger) => {
            trigger.addEventListener('click', (event) => {
                if (event.metaKey || event.ctrlKey || event.shiftKey) {
                    return;
                }
                event.preventDefault();
                const url = trigger.dataset.previewUrl;
                const filename = trigger.dataset.previewFilename || '';
                modalTitle.textContent = trigger.dataset.previewTitle || 'Pratinjau Dokumen';
                modalFilename.textContent = filename;
                modalExternal.href = url;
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
                candidatePreviewModal.showModal();
            });
        });
        candidatePreviewModal.querySelector('[data-preview-modal-close]')?.addEventListener('click', closeModal);
        candidatePreviewModal.addEventListener('click', (event) => {
            if (event.target === candidatePreviewModal) {
                closeModal();
            }
        });
        candidatePreviewModal.addEventListener('cancel', () => {
            modalBody.replaceChildren();
        });
    }
</script>
<?= $this->endSection() ?>
