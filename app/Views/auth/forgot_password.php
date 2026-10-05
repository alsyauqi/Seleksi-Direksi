<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Lupa Password - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Akun</span>
            <h2>Lupa Password</h2>
            <p>Masukkan alamat email Anda untuk menerima tautan reset password.</p>
        </div>

        <form action="<?= base_url('forgot-password') ?>" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required>
            </div>

            <button type="submit" class="btn btn-primary auth-submit">Kirim Tautan Reset</button>
        </form>

        <div class="auth-footer">
            <a href="<?= base_url('login') ?>">Kembali ke halaman masuk</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
