<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $this->renderSection('title') ?? 'Seleksi Dewas LPP RRI 2026-2031' ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <div class="container">
        <nav class="navbar glass-panel" style="margin-top: 20px; padding: 20px;">
            <a href="<?= base_url() ?>" class="nav-brand">Seleksi Dewas RRI</a>
            <div class="nav-links">
                <?php if(session()->get('role') == 'admin'): ?>
                    <a href="<?= base_url('admin') ?>">Admin Dashboard</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline">Logout</a>
                <?php elseif(session()->get('role') == 'candidate'): ?>
                    <a href="<?= base_url('candidate') ?>">My Dashboard</a>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary">Masuk</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline">Daftar</a>
                <?php endif; ?>
            </div>
        </nav>
        
        <?= $this->renderSection('content') ?>
    </div>
    
    <script src="<?= base_url('js/main.js') ?>"></script>
</body>
</html>
