<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="success-page">
    <div class="success-card">
        <div class="success-icon-animated">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"></polyline></svg>
        </div>
        <h1>Pendaftaran Berhasil</h1>
        <p>
            Akun Anda telah berhasil dibuat. Silakan masuk ke portal untuk melanjutkan proses pengisian dokumen dan verifikasi data.
        </p>

        <div class="action-row" style="justify-content: center;">
            <a href="<?= base_url('login') ?>" class="btn btn-primary">Masuk ke Portal</a>
            <a href="<?= base_url('/') ?>" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
