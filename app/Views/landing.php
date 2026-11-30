<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Info Seleksi - RRI 2026-2031<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="hero hero-banner">
    <div class="hero-copy">
        <span class="eyebrow">Panitia Seleksi</span>
        <h1>Seleksi Calon Dewan Direksi<br>LPP RRI Tahun 2026-2031</h1>
        <p>
            Panitia Seleksi membuka pendaftaran bagi warga negara Republik Indonesia yang memenuhi persyaratan.
            Masa pendaftaran dimulai pada
        </p>
         <p class="hero-date">
            <strong>15 September s.d. 20 Oktober 2026</strong>.
        </p>
        <div class="hero-actions">
            <a href="<?= base_url('register') ?>" class="btn btn-primary">Daftar Sekarang</a>
            <a href="#pengumuman" class="btn btn-secondary">Lihat Pengumuman</a>
        </div>
    </div>

    <div class="hero-panel">
        <div class="status-badge">Status Seleksi</div>
        <div class="status-value">Dibuka</div>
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
                    Unduh pengumuman resmi seleksi (PDF)
                </a>
            </li>
            <li><span>Pemanggilan Seleksi Wawancara <small>Belum tersedia</small></span></li>
            <li><span>Penerimaan Masukan Rekam Jejak <small>Belum tersedia</small></span></li>
        </ul>
        <p class="info-card-note">Periksa halaman ini secara berkala untuk pengumuman dan perubahan jadwal.</p>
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
                <p>Buat akun, pilih jabatan, lalu lengkapi data pribadi dan berkas persyaratan sebelum batas pendaftaran.</p>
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
                <p>Mengukur kompetensi teknis, kemampuan analitis, serta potensi kepemimpinan melalui simulasi, studi kasus, atau psikotes.</p>
            </div>
        </div>
        <div class="timeline-item">
            <span class="timeline-step">05</span>
            <div>
                <h4>Tes Kesehatan</h4>
                <p>Pemeriksaan kondisi fisik dan mental untuk memastikan kandidat mampu menjalankan tugas secara optimal. </p>
            </div>
        </div>
        <div class="timeline-item">
            <span class="timeline-step">06</span>
            <div>
                <h4>Uji Kelayakan dan Kepatutan</h4>
                <p>Evaluasi integritas, rekam jejak, serta komitmen moral kandidat terhadap nilai-nilai organisasi dan jabatan yang dilamar. </p>
            </div>
        </div>
    </div>

    <div class="landing-prep-strip">
        <div>
            <strong>Panduan Singkat Berkas Pendaftaran</strong>
            <p>Siapkan berkas dalam format <strong>PDF</strong> (atau <strong>JPG/PNG</strong> untuk pas foto 4 × 6 cm berlatar merah) dengan ukuran maksimal <strong>2 MB</strong> per dokumen. Pengisian DRH tersimpan otomatis dan dokumen dapat diunggah secara bertahap.</p>
        </div>
        <a href="<?= base_url('register') ?>" class="btn btn-secondary">Mulai Pendaftaran</a>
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
