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
        <nav class="navbar glass-panel" aria-label="Navigasi utama">
            <a href="<?= base_url() ?>" class="nav-brand">
                <img src="<?= base_url('Logo_RRI.png?v=1') ?>" alt="Radio Republik Indonesia" class="brand-logo">
                <span class="brand-copy">
                    <strong>Seleksi Calon Dewan Direksi</strong>
                    <small>LPP RRI 2026-2031</small>
                </span>
            </a>
            <div class="nav-links">
                <?php if(session()->get('role') == 'admin'): ?>
                    <a href="<?= base_url('admin') ?>">Dashboard panitia</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline">Keluar</a>
                <?php elseif(session()->get('role') == 'candidate'): ?>
                    <a href="<?= base_url('candidate') ?>">Dashboard saya</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline">Keluar</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline">Daftar</a>
                <?php endif; ?>
            </div>
        </nav>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php elseif (session()->getFlashdata('error')): ?>
            <div class="alert alert-error" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        
        <main id="konten-utama">
            <?= $this->renderSection('content') ?>
        </main>
    </div>
</body>
</html>
