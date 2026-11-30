<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?? 'Seleksi Calon Dewan Direksi LPP RRI 2026-2031' ?></title>
    <link rel="icon" type="image/png" sizes="64x64" href="<?= base_url('rri-favicon.png?v=3') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>
    <div class="container">
        <nav class="navbar" aria-label="Navigasi utama">
            <a href="<?= base_url() ?>" class="nav-brand">
                <img src="<?= base_url('Logo_RRI.png?v=1') ?>" alt="Radio Republik Indonesia" class="brand-logo">
                <span class="brand-copy">
                    <strong>Seleksi Calon Dewan Direksi</strong>
                    <small>LPP RRI 2026-2031</small>
                </span>
            </a>
            <div class="nav-links">
                <?php if(session()->get('role') == 'admin'): ?>
                    <span class="nav-role-badge">Panitia</span>
                    <a href="<?= base_url('admin') ?>">Dashboard panitia</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline">Keluar</a>
                <?php elseif(session()->get('role') == 'candidate'): ?>
                    <span class="nav-role-badge">Kandidat</span>
                    <a href="<?= base_url('candidate') ?>">Dashboard saya</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline">Keluar</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline">Daftar</a>
                <?php endif; ?>
            </div>
        </nav>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="status">
                <span><?= esc(session()->getFlashdata('success')) ?></span>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php elseif (session()->getFlashdata('error')): ?>
            <div class="alert alert-error" role="alert">
                <span><?= esc(session()->getFlashdata('error')) ?></span>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">&times;</button>
            </div>
        <?php endif; ?>
        
        <main id="konten-utama">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
    <button type="button" class="back-to-top" data-back-to-top aria-label="Kembali ke atas" hidden>↑ Ke Atas</button>
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.togglePassword);
                if (!input) {
                    return;
                }
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.textContent = show ? 'Sembunyikan' : 'Tampilkan';
                button.setAttribute('aria-pressed', show ? 'true' : 'false');
            });
        });
        const newPasswordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const passwordMatchError = document.querySelector('[data-password-match-error]');
        if (newPasswordInput && confirmPasswordInput && passwordMatchError) {
            const checkPasswordMatch = () => {
                const mismatch = confirmPasswordInput.value !== '' && confirmPasswordInput.value !== newPasswordInput.value;
                confirmPasswordInput.setCustomValidity(mismatch ? 'Konfirmasi password belum sama.' : '');
                passwordMatchError.hidden = !mismatch;
            };
            newPasswordInput.addEventListener('input', checkPasswordMatch);
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        }
        const nikInput = document.querySelector('[data-nik-input]');
        const nikHint = document.querySelector('[data-nik-hint]');
        if (nikInput && nikHint) {
            const updateNikHint = () => {
                const digits = nikInput.value.replace(/\D/g, '');
                if (nikInput.value !== digits) {
                    nikInput.value = digits;
                }
                nikHint.textContent = digits.length + '/16 digit angka' + (digits.length === 16 ? ' (lengkap)' : '');
                nikHint.classList.toggle('is-valid', digits.length === 16);
                nikInput.setCustomValidity(digits.length > 0 && digits.length !== 16 ? 'NIK harus terdiri dari tepat 16 digit angka.' : '');
            };
            nikInput.addEventListener('input', updateNikHint);
            updateNikHint();
        }
        const backToTopBtn = document.querySelector('[data-back-to-top]');
        if (backToTopBtn) {
            const toggleBackToTop = () => {
                backToTopBtn.hidden = window.scrollY < 420;
            };
            window.addEventListener('scroll', toggleBackToTop, { passive: true });
            backToTopBtn.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
            toggleBackToTop();
        }
    </script>
</body>
</html>
