<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Reset Password - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Keamanan</span>
            <h1>Reset Password</h1>
            <?php if ($tokenValid): ?>
                <p>Buat password baru. Gunakan minimal 8 karakter.</p>
            <?php else: ?>
                <p>Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru untuk mengatur ulang password.</p>
            <?php endif; ?>
        </div>

        <?php if ($tokenValid): ?>
        <form action="<?= base_url('reset-password') ?>" method="POST" class="auth-form">
            <?= csrf_field() ?>
            <input type="hidden" name="token" value="<?= esc($token) ?>">
            <div class="form-group">
                <label for="password">Password Baru</label>
                <div class="password-field-wrap">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password baru (minimal 8 karakter)" autocomplete="new-password" minlength="8" required>
                    <button type="button" class="password-toggle" data-toggle-password="password" aria-pressed="false">Tampilkan</button>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Konfirmasi Password Baru</label>
                <div class="password-field-wrap">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Ulangi password baru" autocomplete="new-password" minlength="8" required>
                    <button type="button" class="password-toggle" data-toggle-password="confirm_password" aria-pressed="false">Tampilkan</button>
                </div>
                <small class="file-validation-message" data-password-match-error hidden>Konfirmasi password belum sama dengan password baru.</small>
            </div>

            <button type="submit" class="btn btn-primary auth-submit">Simpan Password Baru</button>
        </form>
        <?php else: ?>
        <div class="auth-form">
            <a href="<?= base_url('forgot-password') ?>" class="btn btn-primary auth-submit">Minta Tautan Reset Baru</a>
        </div>
        <?php endif; ?>

        <div class="auth-footer">
            <a href="<?= base_url('login') ?>">Kembali ke halaman masuk</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
