<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= $isEdit ? 'Form Pendaftaran' : 'Pendaftaran Kandidat' ?> - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$submittedRegistration = old('registration');
if (is_array($submittedRegistration)) {
    $registrationData = array_merge($registrationData, $submittedRegistration);
}
$selectedPosition = $isEdit ? $appliedPosition : (string) old('applied_position');
$fields = array_column($registrationSchema, null, 'key');
$sections = [
    ['title' => 'Data Diri', 'description' => 'Isi sesuai data pada KTP.', 'fields' => ['full_name', 'birth_place', 'birth_date', 'gender']],
    ['title' => 'Pekerjaan & Pendidikan', 'description' => 'Pekerjaan dan jabatan saat ini serta pendidikan terakhir.', 'fields' => ['occupation', 'job_title', 'education', 'major', 'npwp']],
    ['title' => 'Alamat & Kontak', 'description' => 'Kontak ini dipakai panitia untuk menghubungi Anda.', 'fields' => ['address', 'phone', 'mobile_phone', 'email']],
    ['title' => 'Penandatanganan', 'description' => 'Melengkapi bagian tanda tangan pada formulir.', 'fields' => ['sign_city']],
];
$fieldMeta = [
    'full_name' => ['wide' => true, 'autocomplete' => 'name', 'hint' => 'Tulis lengkap beserta gelar bila ada.'],
    'birth_place' => ['placeholder' => 'Contoh: Bandung'],
    'birth_date' => ['autocomplete' => 'bday'],
    'gender' => [],
    'occupation' => ['placeholder' => 'Contoh: Pegawai BUMN'],
    'job_title' => ['placeholder' => 'Jabatan saat ini'],
    'education' => ['placeholder' => 'Contoh: S2', 'list' => 'education-levels'],
    'major' => ['placeholder' => 'Contoh: Ilmu Komunikasi'],
    'npwp' => ['wide' => true, 'inputmode' => 'numeric', 'placeholder' => '00.000.000.0-000.000', 'hint' => '15 atau 16 digit. Boleh dengan titik dan tanda hubung.'],
    'address' => ['wide' => true, 'autocomplete' => 'street-address', 'placeholder' => 'Jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten, kode pos'],
    'phone' => ['autocomplete' => 'tel', 'inputmode' => 'tel', 'placeholder' => 'Opsional'],
    'mobile_phone' => ['autocomplete' => 'tel', 'inputmode' => 'tel', 'placeholder' => '08xxxxxxxxxx'],
    'email' => ['wide' => true, 'autocomplete' => 'email'],
    'sign_city' => ['placeholder' => 'Contoh: Jakarta', 'hint' => 'Tanggal tanda tangan diisi otomatis dengan tanggal penyimpanan.'],
];
$step = 1;
?>
<div class="registration-page">
    <div class="auth-card registration-card">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Pendaftaran Kandidat</span>
            <h1><?= $isEdit ? 'Ubah Form Pendaftaran' : 'Formulir Pendaftaran' ?></h1>
            <p><?= $isEdit
                ? 'Perbarui data Formulir Pendaftaran Anda. PDF pada Dokumen Wajib nomor 8 akan diperbarui otomatis.'
                : 'Pilih jabatan yang dilamar dan lengkapi Formulir Pendaftaran. Data ini otomatis mengisi PDF Form Pendaftaran pada Dokumen Wajib nomor 8.' ?></p>
        </div>

        <?php if ($registrationSavedAt): ?>
            <div class="registration-saved">
                <span>Terakhir disimpan <?= esc(date('d/m/Y H:i', strtotime($registrationSavedAt))) ?></span>
                <a href="<?= base_url('candidate/download-registration-form') ?>" class="link-inline" target="_blank" rel="noopener noreferrer">Lihat PDF terakhir</a>
            </div>
        <?php endif; ?>

        <p class="registration-required-note">Kolom bertanda <span class="required-mark" aria-hidden="true">*</span> wajib diisi.</p>

        <form action="<?= base_url('candidate/position') ?>" method="post" class="registration-form">
            <fieldset class="registration-section">
                <legend><span class="registration-step"><?= $step++ ?></span>Jabatan yang Dilamar<?= $isEdit ? '' : ' <span class="required-mark" aria-hidden="true">*</span>' ?></legend>
                <p class="registration-section-desc"><?= $isEdit ? 'Jabatan sudah dipilih dan tidak dapat diubah.' : 'Pilih satu jabatan. Pilihan tidak dapat diubah setelah disimpan.' ?></p>
                <div class="position-options" role="radiogroup" aria-label="Jabatan yang dilamar">
                    <?php foreach ($positions as $index => $position): ?>
                        <label class="position-option">
                            <input type="radio" name="applied_position" value="<?= esc($position) ?>"
                                <?= $selectedPosition === $position ? 'checked' : '' ?>
                                <?= $isEdit ? 'disabled' : '' ?>
                                <?= ! $isEdit && $index === 0 ? 'required' : '' ?>>
                            <span class="position-option-mark" aria-hidden="true"></span>
                            <span class="position-option-name"><?= esc($position) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <?php foreach ($sections as $section): ?>
                <fieldset class="registration-section">
                    <legend><span class="registration-step"><?= $step++ ?></span><?= esc($section['title']) ?></legend>
                    <p class="registration-section-desc"><?= esc($section['description']) ?></p>
                    <div class="registration-grid">
                        <?php foreach ($section['fields'] as $key): ?>
                            <?php
                                $field = $fields[$key];
                                $meta = $fieldMeta[$key] ?? [];
                                $id = 'registration-' . $key;
                                $name = 'registration[' . $key . ']';
                                $value = (string) ($registrationData[$key] ?? '');
                                $required = $field['required'] ?? true;
                                $hintId = isset($meta['hint']) ? $id . '-hint' : null;
                            ?>
                            <div class="form-group<?= ! empty($meta['wide']) || $field['type'] === 'textarea' ? ' registration-wide' : '' ?>">
                                <?php if ($field['type'] === 'select'): ?>
                                    <span class="registration-label" id="<?= esc($id) ?>-label"><?= esc($field['label']) ?><?= $required ? ' <span class="required-mark" aria-hidden="true">*</span>' : '' ?></span>
                                    <div class="segmented-options" role="radiogroup" aria-labelledby="<?= esc($id) ?>-label">
                                        <?php foreach ($field['options'] as $optionIndex => $option): ?>
                                            <label class="segmented-option">
                                                <input type="radio" name="<?= esc($name) ?>" value="<?= esc($option) ?>" <?= $value === $option ? 'checked' : '' ?> <?= $required && $optionIndex === 0 ? 'required' : '' ?>>
                                                <span><?= esc(ucfirst($option)) ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <label for="<?= esc($id) ?>"><?= esc($field['label']) ?><?= $required ? ' <span class="required-mark" aria-hidden="true">*</span>' : ' <span class="optional-mark">(opsional)</span>' ?></label>
                                    <?php if ($field['type'] === 'textarea'): ?>
                                        <textarea id="<?= esc($id) ?>" name="<?= esc($name) ?>" class="form-control" rows="3" maxlength="2000"
                                            <?= isset($meta['placeholder']) ? 'placeholder="' . esc($meta['placeholder']) . '"' : '' ?>
                                            <?= isset($meta['autocomplete']) ? 'autocomplete="' . esc($meta['autocomplete']) . '"' : '' ?>
                                            <?= $hintId ? 'aria-describedby="' . esc($hintId) . '"' : '' ?>
                                            <?= $required ? 'required' : '' ?>><?= esc($value) ?></textarea>
                                    <?php else: ?>
                                        <input id="<?= esc($id) ?>" type="<?= esc($field['type']) ?>" name="<?= esc($name) ?>" class="form-control" value="<?= esc($value) ?>" maxlength="255"
                                            <?= $field['type'] === 'date' ? 'max="' . date('Y-m-d') . '"' : '' ?>
                                            <?= isset($meta['placeholder']) ? 'placeholder="' . esc($meta['placeholder']) . '"' : '' ?>
                                            <?= isset($meta['autocomplete']) ? 'autocomplete="' . esc($meta['autocomplete']) . '"' : '' ?>
                                            <?= isset($meta['inputmode']) ? 'inputmode="' . esc($meta['inputmode']) . '"' : '' ?>
                                            <?= isset($meta['list']) ? 'list="' . esc($meta['list']) . '"' : '' ?>
                                            <?= $key === 'npwp' ? 'pattern="[0-9.\-\s]{15,20}" title="NPWP 15 atau 16 digit angka"' : '' ?>
                                            <?= $hintId ? 'aria-describedby="' . esc($hintId) . '"' : '' ?>
                                            <?= $required ? 'required' : '' ?>>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <?php if ($hintId): ?>
                                    <small class="form-hint" id="<?= esc($hintId) ?>"><?= esc($meta['hint']) ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
            <?php endforeach; ?>

            <datalist id="education-levels">
                <?php foreach (['SMA/SMK', 'D3', 'D4', 'S1', 'S2', 'S3'] as $level): ?>
                    <option value="<?= esc($level) ?>"></option>
                <?php endforeach; ?>
            </datalist>

            <div class="registration-actions">
                <p>Setelah disimpan, PDF Form Pendaftaran dibuat otomatis dan tersedia pada Dokumen Wajib nomor 8. Anda masih dapat mengubahnya dari dashboard.</p>
                <div class="registration-buttons">
                    <?php if ($isEdit): ?>
                        <a href="<?= base_url('candidate#required') ?>" class="btn btn-outline">Kembali ke Dashboard</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan dan Lanjutkan' ?></button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
