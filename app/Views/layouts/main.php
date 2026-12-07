<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?: 'Seleksi Calon Dewan Direksi LPP RRI 2026-2031' ?></title>
    <link rel="icon" type="image/png" sizes="64x64" href="<?= base_url('rri-favicon.png?v=3') ?>">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>
    
    <!-- Toast Notification Container -->
    <div class="toast-container" aria-live="polite" aria-atomic="true"></div>
    
    <div class="container">
        <nav class="navbar" aria-label="Navigasi utama">
            <a href="<?= base_url() ?>" class="nav-brand">
                <img src="<?= base_url('Logo_RRI.png?v=1') ?>" alt="Radio Republik Indonesia" class="brand-logo">
                <span class="brand-copy">
                    <strong>Seleksi Calon Dewan Direksi</strong>
                    <small>LPP RRI 2026-2031</small>
                </span>
            </a>
            
            <!-- Mobile Menu Toggle -->
            <button type="button" class="mobile-menu-toggle" aria-label="Buka menu navigasi" aria-expanded="false" data-mobile-menu-toggle>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
            
            <div class="nav-links" data-nav-links>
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
    <button type="button" class="back-to-top" data-back-to-top aria-label="Kembali ke atas" hidden>↑</button>
    <script>
        // Mobile menu toggle
        const mobileToggle = document.querySelector('[data-mobile-menu-toggle]');
        const navLinks = document.querySelector('[data-nav-links]');
        if (mobileToggle && navLinks) {
            mobileToggle.addEventListener('click', () => {
                const isOpen = navLinks.classList.toggle('open');
                mobileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                mobileToggle.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!mobileToggle.contains(e.target) && !navLinks.contains(e.target)) {
                    navLinks.classList.remove('open');
                    mobileToggle.setAttribute('aria-expanded', 'false');
                }
            });
            
            // Close menu on link click (mobile)
            navLinks.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    navLinks.classList.remove('open');
                    mobileToggle.setAttribute('aria-expanded', 'false');
                });
            });
        }
        
        // Toast notifications from PHP flashdata
        <?php if (session()->getFlashdata('success')): ?>
        showToast('<?= esc(session()->getFlashdata('success')) ?>', 'success', 5000);
        <?php elseif (session()->getFlashdata('error')): ?>
        showToast('<?= esc(session()->getFlashdata('error')) ?>', 'error', 6000);
        <?php endif; ?>
        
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
        // Auto-hide alerts after 6 seconds
        document.querySelectorAll('.alert').forEach(function(alert) {
            setTimeout(function() {
                if (alert.parentElement) {
                    alert.style.transition = 'opacity 0.3s, max-height 0.3s';
                    alert.style.opacity = '0';
                    setTimeout(function() { alert.remove(); }, 300);
                }
            }, 6000);
        });
        
        // Toast notification system
        function showToast(message, type, duration) {
            type = type || 'info';
            duration = duration || 5000;
            var container = document.querySelector('.toast-container');
            if (!container) return;
            
            var icons = {
                success: '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
                error: '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
                warning: '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
                info: '<svg class="toast-icon" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
            };
            
            var toast = document.createElement('div');
            toast.className = 'toast toast-' + type;
            toast.style.position = 'relative';
            toast.innerHTML = (icons[type] || icons.info) + '<div class="toast-content">' + message + '</div><button class="toast-close" aria-label="Tutup">&times;</button><div class="toast-progress" style="animation-duration: ' + duration + 'ms"></div>';
            
            container.appendChild(toast);
            
            toast.querySelector('.toast-close').addEventListener('click', function() { removeToast(toast); });
            
            setTimeout(function() { removeToast(toast); }, duration);
        }
        
        function removeToast(toast) {
            if (!toast || !toast.parentElement) return;
            toast.classList.add('removing');
            setTimeout(function() { toast.remove(); }, 300);
        }
    </script>
</body>
</html>
