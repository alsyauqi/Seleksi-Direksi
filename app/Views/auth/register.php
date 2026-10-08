<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Daftar - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card auth-card-wide">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Pendaftaran</span>
            <h2>Registrasi Akun</h2>
            <p>Lengkapi data berikut untuk membuat akun pendaftaran seleksi.</p>
        </div>

        <form action="<?= base_url('register') ?>" method="POST" class="auth-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="nik">NIK (Sesuai KTP)</label>
                    <input type="text" id="nik" name="nik" class="form-control" placeholder="Nomor induk kependudukan" required>
                </div>

                <div class="form-group">
                    <label for="fullname">Nama Lengkap</label>
                    <input type="text" id="fullname" name="fullname" class="form-control" placeholder="Nama lengkap sesuai identitas" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Buat password (minimal 12 karakter)" minlength="12" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary auth-submit">Daftar Sekarang</button>
        </form>

        <div class="auth-footer">
            <span>Sudah punya akun?</span>
            <a href="<?= base_url('login') ?>">Masuk</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
