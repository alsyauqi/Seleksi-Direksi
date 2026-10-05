<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Kandidat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="glass-panel" style="padding: 40px;">
    <h2 class="mb-4">Selamat Datang, Kandidat!</h2>
    <p>Silakan lengkapi profil Anda dan unggah dokumen yang dipersyaratkan.</p>
    
    <div class="card-grid mt-4">
        <div class="card glass-panel" style="background: rgba(255, 255, 255, 0.9);">
            <h3>Dokumen Wajib</h3>
            <ul style="padding-left: 20px; margin-top: 10px;">
                <li>KTP (Belum diunggah)</li>
                <li>Ijazah Terakhir (Belum diunggah)</li>
                <li>Surat Keterangan Sehat (Belum diunggah)</li>
            </ul>
            <button class="btn btn-primary mt-4">Unggah Dokumen</button>
        </div>
        
        <div class="card glass-panel" style="background: rgba(255, 255, 255, 0.9);">
            <h3>Status Seleksi</h3>
            <p style="font-size: 1.2rem; margin-top: 10px;">
                <span style="color: #f59e0b; font-weight: bold;">Menunggu Verifikasi Administrasi</span>
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
