<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Daftar - Seleksi RRI<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card auth-card-wide">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Pendaftaran</span>
            <h1>Registrasi Akun</h1>
            <p>Lengkapi data berikut untuk membuat akun pendaftaran seleksi.</p>
        </div>

        <form action="<?= base_url('register') ?>" method="POST" class="auth-form">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label for="nik">NIK (Sesuai KTP)</label>
                    <input type="text" id="nik" name="nik" class="form-control" placeholder="16 digit nomor induk kependudukan" inputmode="numeric" maxlength="16" pattern="[0-9]{16}" title="NIK harus terdiri dari 16 digit angka" autocomplete="off" data-nik-input required>
                    <small class="form-hint" data-nik-hint>0/16 digit angka</small>
                </div>

                <div class="form-group">
                    <label for="fullname">Nama Lengkap</label>
                    <input type="text" id="fullname" name="fullname" class="form-control" placeholder="Nama lengkap sesuai identitas" autocomplete="name" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-field-wrap">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Buat password (minimal 8 karakter)" autocomplete="new-password" minlength="8" required>
                        <button type="button" class="password-toggle" data-toggle-password="password" aria-pressed="false">Tampilkan</button>
                    </div>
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
