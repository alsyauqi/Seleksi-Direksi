<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Kandidat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="dashboard-shell">
    <header class="page-header">
        <span class="eyebrow eyebrow-dark">Portal Kandidat</span>
        <h1>Selamat Datang, Kandidat</h1>
        <p>Silakan lengkapi profil, unggah dokumen, dan pantau progres seleksi Anda.</p>
    </header>

    <section class="summary-grid">
        <article class="summary-card">
            <span class="label">Dokumen</span>
            <span class="value">3/5</span>
            <div class="meta">Belum lengkap</div>
        </article>

        <article class="summary-card">
            <span class="label">Tahap Seleksi</span>
            <span class="value">Admin</span>
            <div class="meta">Verifikasi administrasi</div>
        </article>

        <article class="summary-card">
            <span class="label">Status</span>
            <span class="value">Aktif</span>
            <div class="meta">Akun berhasil terdaftar</div>
        </article>
    </section>

    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Dokumen Wajib</h3>
            <span class="status-pill">Belum Lengkap</span>
        </div>

        <ul class="document-list">
            <li>
                <span>KTP / Kartu Identitas</span>
                <small>Belum diunggah</small>
            </li>
            <li>
                <span>Ijazah Terakhir</span>
                <small>Belum diunggah</small>
            </li>
            <li>
                <span>Surat Keterangan Sehat</span>
                <small>Belum diunggah</small>
            </li>
            <li>
                <span>Riwayat Hidup / CV</span>
                <small>Belum diunggah</small>
            </li>
        </ul>

        <div class="action-row">
            <button type="button" class="btn btn-primary">Unggah Dokumen</button>
            <a href="<?= base_url('/') ?>" class="btn btn-secondary">Kembali ke Beranda</a>
        </div>
    </section>

    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Status Seleksi</h3>
            <span class="status-pill info">Menunggu</span>
        </div>

        <ul class="activity-list">
            <li>
                <span>Pendaftaran</span>
                <small>Selesai</small>
            </li>
            <li>
                <span>Verifikasi Administrasi</span>
                <small>Sedang diproses</small>
            </li>
            <li>
                <span>Seleksi Makalah</span>
                <small>Belum dimulai</small>
            </li>
        </ul>
    </section>
</div>
<?= $this->endSection() ?>
