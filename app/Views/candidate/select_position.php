<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Pilih Jabatan - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Pendaftaran Kandidat</span>
            <h1>Pilih Jabatan yang Dilamar</h1>
            <p>Pilihan jabatan diperlukan sebelum Anda melanjutkan pengisian data pendaftaran.</p>
        </div>

        <form action="<?= base_url('candidate/position') ?>" method="post" class="auth-form">
            <div class="form-group">
                <label for="applied_position">Jabatan yang dilamar</label>
                <select id="applied_position" name="applied_position" class="form-control" required autofocus>
                    <option value="">Pilih jabatan</option>
                    <?php foreach ($positions as $position): ?>
                        <option value="<?= esc($position) ?>" <?= old('applied_position') === $position ? 'selected' : '' ?>><?= esc($position) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary auth-submit">Simpan dan Lanjutkan</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
