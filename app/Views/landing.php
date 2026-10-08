<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Info Seleksi - RRI 2026-2031<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="hero hero-banner">
    <div class="hero-copy">
        <span class="eyebrow">Panitia Seleksi</span>
        <h1>Seleksi Calon Dewan Direksi<br>LPP RRI Tahun 2026-2031</h1>
        <p>
            Panitia Seleksi membuka pendaftaran bagi warga negara Republik Indonesia yang memenuhi persyaratan.
            Masa pendaftaran dimulai pada <strong>15 September s.d. 20 Oktober 2026</strong>.
        </p>
        <div class="hero-actions">
            <a href="<?= base_url('register') ?>" class="btn btn-primary">Daftar Sekarang</a>
            <a href="#pengumuman" class="btn btn-secondary">Lihat Pengumuman</a>
        </div>
    </div>

    <div class="hero-panel">
        <div class="status-badge">Status Seleksi</div>
        <div class="status-value">Open</div>
        <ul class="status-list">
            <li>
                <span>Batas Akhir Pendaftaran</span>
                <strong>20 Oktober 2026</strong>
            </li>
            <li>
                <span>Jumlah Pendaftar</span>
                <strong><?= (int) $totals['candidates'] ?></strong>
            </li>
        </ul>
    </div>
</section>

<section class="info-grid">
    <article class="info-card">
        <h3>Status Seleksi</h3>
        <ul class="meta-list">
            <li><span>Status</span><strong>Aktif</strong></li>
            <li><span>Pendaftaran Terakhir</span><strong>20 Oktober 2026</strong></li>
            <li><span>Jumlah Pendaftar</span><strong><?= (int) $totals['candidates'] ?></strong></li>
        </ul>
    </article>

    <article class="info-card" id="pengumuman">
        <h3>Pengumuman Terbaru</h3>
        <ul class="link-list">
            <li>
                <a href="<?= base_url('Pengumuman Seleksi.pdf') ?>" target="_blank" rel="noopener noreferrer" download>
                    Pengumuman Seleksi Calon Dewan Direksi LPP RRI 2026-2031
                </a>
            </li>
            <li><a href="#">Pemanggilan Seleksi Wawancara</a></li>
            <li><a href="#">Penerimaan Masukan Rekam Jejak</a></li>
        </ul>
    </article>

    <article class="info-card">
        <h3>Persyaratan Umum</h3>
        <ul class="check-list">
            <li>Warga Negara Indonesia yang bertakwa kepada Tuhan Yang Maha Esa</li>
            <li>Sehat jasmani dan rohani</li>
            <li>Memiliki pemahaman dan pengetahuan di bidang penyiaran</li>
            <li>Memiliki integritas dan komitmen terhadap tata kelola lembaga penyiaran publik</li>
        </ul>
    </article>
</section>

<section class="section-panel">
    <div class="section-heading">
        <span class="eyebrow eyebrow-dark">Informasi</span>
        <h2>Proses Seleksi</h2>
    </div>

    <div class="timeline">
        <div class="timeline-item">
            <span class="timeline-step">01</span>
            <div>
                <h4>Pendaftaran</h4>
                <p>Dokumen dan data peserta dapat disampaikan sesuai tata cara yang ditentukan.</p>
            </div>
        </div>
        <div class="timeline-item">
            <span class="timeline-step">02</span>
            <div>
                <h4>Seleksi Administrasi</h4>
                <p>Evaluasi kelengkapan persyaratan dan keabsahan dokumen yang diajukan.</p>
            </div>
        </div>
        <div class="timeline-item">
            <span class="timeline-step">03</span>
            <div>
                <h4>Makalah & Wawancara</h4>
                <p>Penilaian substansi, kemampuan komunikasi, serta kesesuaian profil kandidat.</p>
            </div>
        </div>
        <div class="timeline-item">
            <span class="timeline-step">04</span>
            <div>
                <h4>Tes Asesmen</h4>
                <p>detail </p>
            </div>
        </div>
        <div class="timeline-item">
            <span class="timeline-step">05</span>
            <div>
                <h4>Tes Kesehatan</h4>
                <p>detail </p>
            </div>
        </div>
        <div class="timeline-item">
            <span class="timeline-step">06</span>
            <div>
                <h4>Uji Kelayakan dan Kepatutan</h4>
                <p>detail </p>
            </div>
        </div>
    </div>
</section>

<footer class="site-footer">
    <div>
        <strong>Panitia Seleksi</strong>
        <p>Calon Dewan Direksi LPP RRI 2026-2031</p>
    </div>
    <div>
        <strong>Kontak</strong>
        <p>panselrri@komdigi.go.id</p>
    </div>
</footer>
<?= $this->endSection() ?>
