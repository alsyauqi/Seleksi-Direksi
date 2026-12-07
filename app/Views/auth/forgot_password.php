<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <span class="eyebrow eyebrow-dark">Akun</span>
            <h1>Lupa Password</h1>
            <p>Masukkan alamat email yang terhubung dengan akun. Jika terdaftar, kami akan mengirimkan tautan yang berlaku selama 60 menit.</p>
        </div>

        <div class="forgot-password-hint">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            <span>Tautan reset password akan dikirim ke email Anda. Periksa inbox dan folder spam. Tautan berlaku selama 60 menit dan hanya dapat digunakan satu kali.</span>
        </div>

        <form action="<?= base_url('forgot-password') ?>" method="POST" class="auth-form" data-form-submit>
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nama@email.com" autocomplete="email" required>
            </div>

            <button type="submit" class="btn btn-primary auth-submit">
                <span class="btn-label">Kirim Tautan Reset</span>
            </button>
        </form>

        <div class="auth-footer">
            <a href="<?= base_url('login') ?>">Kembali ke halaman masuk</a>
        </div>
    </div>
    
    <!-- Form submit loading state -->
    <script>
        const form = document.querySelector('.auth-form');
        if (form) {
            form.addEventListener('submit', function() {
                const btn = form.querySelector('.auth-submit');
                if (btn) {
                    btn.classList.add('is-loading');
                    btn.disabled = true;
                }
            });
        }
    </script>
</div>
<?= $this->endSection() ?>
