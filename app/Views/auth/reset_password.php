<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Reset Password - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Keamanan</span>
            <h2>Reset Password</h2>
            <p>Buat password baru untuk melanjutkan proses akun Anda.</p>
        </div>

        <form action="<?= base_url('reset-password') ?>" method="POST" class="auth-form">
            <div class="form-group">
                <label for="password">Password Baru</label>
                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password baru" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password Baru</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Ulangi password baru" required>
            </div>

            <button type="submit" class="btn btn-primary auth-submit">Simpan Password Baru</button>
        </form>

        <div class="auth-footer">
            <a href="<?= base_url('login') ?>">Kembali ke halaman masuk</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
