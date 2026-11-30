<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Masuk - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Akses Portal</span>
            <h1>Masuk</h1>
            <p>Silakan masuk untuk melanjutkan proses pendaftaran seleksi.</p>
        </div>

        <form action="<?= base_url('login') ?>" method="POST" class="auth-form">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" autocomplete="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-field-wrap">
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" data-toggle-password="password" aria-pressed="false">Tampilkan</button>
                </div>
            </div>

            <div class="text-right">
                <a href="<?= base_url('forgot-password') ?>" class="link-inline">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-primary auth-submit">Masuk</button>
        </form>

        <div class="auth-footer">
            <span>Belum punya akun?</span>
            <a href="<?= base_url('register') ?>">Daftar di sini</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
