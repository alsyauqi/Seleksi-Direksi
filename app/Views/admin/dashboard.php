<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard Admin<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="dashboard-shell">
    <header class="page-header">
        <span class="eyebrow eyebrow-dark">Panel Admin</span>
        <h1>Dashboard Seleksi</h1>
        <p>Kelola pendaftar, verifikasi persyaratan, dan pengumuman kegiatan seleksi.</p>
    </header>

    <section class="summary-grid">
        <article class="summary-card">
            <span class="label">Total Pendaftar</span>
            <span class="value">356</span>
            <div class="meta">Seluruh peserta aktif</div>
        </article>

        <article class="summary-card">
            <span class="label">Perlu Verifikasi</span>
            <span class="value">45</span>
            <div class="meta">Dokumen belum diperiksa</div>
        </article>

        <article class="summary-card">
            <span class="label">Pengumuman</span>
            <span class="value">12</span>
            <div class="meta">Item aktif</div>
        </article>
    </section>

    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Aktivitas Terbaru</h3>
            <span class="status-pill success">Online</span>
        </div>

        <table class="table-card">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Andi Pratama</td>
                    <td>Dokumen</td>
                    <td><span class="status-pill info">Review</span></td>
                    <td>09.15</td>
                </tr>
                <tr>
                    <td>Siti Rahma</td>
                    <td>Administrasi</td>
                    <td><span class="status-pill success">Diterima</span></td>
                    <td>08.40</td>
                </tr>
                <tr>
                    <td>Rizki Fadli</td>
                    <td>Pengumuman</td>
                    <td><span class="status-pill">Draft</span></td>
                    <td>07.55</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="dashboard-panel">
        <div class="panel-header">
            <h3>Manajemen</h3>
            <span class="status-pill info">Tersedia</span>
        </div>

        <ul class="admin-list">
            <li>
                <span>Verifikasi pendaftar</span>
                <small>45 data menunggu</small>
            </li>
            <li>
                <span>Kelola pengumuman</span>
                <small>12 item diterbitkan</small>
            </li>
            <li>
                <span>Jadwal seleksi</span>
                <small>Siap dilakukan</small>
            </li>
        </ul>

        <div class="action-row">
            <button type="button" class="btn btn-primary">Verifikasi Sekarang</button>
            <button type="button" class="btn btn-outline">Tambah Pengumuman</button>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
