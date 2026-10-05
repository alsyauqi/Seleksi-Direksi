<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="glass-panel" style="padding: 40px;">
    <h2 class="mb-4">Admin Panel</h2>
    
    <div class="card-grid mt-4">
        <div class="card glass-panel" style="background: rgba(255, 255, 255, 0.9);">
            <h3>Data Pendaftar</h3>
            <p>Total: <strong>356 Kandidat</strong></p>
            <p>Perlu Verifikasi: <strong>45 Kandidat</strong></p>
            <button class="btn btn-primary mt-4">Verifikasi Sekarang</button>
        </div>
        
        <div class="card glass-panel" style="background: rgba(255, 255, 255, 0.9);">
            <h3>Manajemen Pengumuman</h3>
            <p>Kelola pengumuman untuk ditampilkan di halaman utama.</p>
            <button class="btn btn-outline mt-4">Tambah Pengumuman</button>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
