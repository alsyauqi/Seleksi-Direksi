<?= $this->extend('layouts/main') ?>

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

            <button type="submit" class="btn btn-primary auth-submit" data-form-submit>
                <span class="btn-label">Daftar Sekarang</span>
            </button>
        </form>

        <div class="auth-footer">
            <span>Sudah punya akun?</span>
            <a href="<?= base_url('login') ?>">Masuk</a>
        </div>
    </div>
    
    <!-- Password Strength Indicator -->
    <script>
        const passInput = document.getElementById('password');
        if (passInput) {
            const strengthBar = document.createElement('div');
            strengthBar.className = 'password-strength';
            strengthBar.innerHTML = '<div class="password-strength-bar"><div class="password-strength-fill" id="pass-strength-fill"></div></div><small class="password-strength-text" id="pass-strength-text">Kekuatan password</small>';
            passInput.parentElement.after(strengthBar);
            
            const checkStrength = () => {
                const val = passInput.value;
                const fill = document.getElementById('pass-strength-fill');
                const text = document.getElementById('pass-strength-text');
                if (!val) {
                    fill.className = 'password-strength-fill';
                    text.textContent = 'Kekuatan password';
                    return;
                }
                let score = 0;
                if (val.length >= 8) score++;
                if (/[A-Z]/.test(val)) score++;
                if (/[0-9]/.test(val)) score++;
                if (/[^A-Za-z0-9]/.test(val)) score++;
                
                const levels = ['weak', 'fair', 'good', 'strong'];
                const labels = ['Lemah — tambahkan huruf besar, angka, atau simbol', 'Cukup — sebaiknya tambahkan variasi karakter', 'Bagus — hampir kuat', 'Kuat — password aman'];
                fill.className = 'password-strength-fill ' + levels[Math.min(score, 4) - 1] || 'password-strength-fill';
                if (score > 0) fill.classList.add(levels[score - 1]);
                text.textContent = score > 0 ? labels[score - 1] : 'Kekuatan password';
            };
            passInput.addEventListener('input', checkStrength);
        }
        
        // Form submit loading state
        const form = document.querySelector('.auth-form');
        if (form) {
            form.addEventListener('submit', function() {
                const btn = form.querySelector('[data-form-submit]');
                if (btn) {
                    btn.classList.add('is-loading');
                    btn.disabled = true;
                }
            });
        }
    </script>
</div>
<?= $this->endSection() ?>
