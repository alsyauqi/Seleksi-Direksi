<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Unggah Dokumen - Dashboard Kandidat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="dashboard-shell">
    <header class="page-header">
        <span class="eyebrow eyebrow-dark">Dokumen</span>
        <h1>Unggah Dokumen Persyaratan</h1>
        <p>Silakan unggah semua berkas yang diperlukan untuk proses verifikasi administrasi.</p>
    </header>

    <section class="upload-panel">
        <form action="<?= base_url('candidate/documents') ?>" method="POST" enctype="multipart/form-data">
            <div class="upload-grid">
                <div class="file-box">
                    <label for="ktp">KTP / Kartu Identitas</label>
                    <input type="file" id="ktp" name="ktp" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="file-box">
                    <label for="ijazah">Ijazah Terakhir</label>
                    <input type="file" id="ijazah" name="ijazah" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="file-box">
                    <label for="sehat">Surat Keterangan Sehat</label>
                    <input type="file" id="sehat" name="sehat" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>

                <div class="file-box">
                    <label for="cv">CV / Riwayat Hidup</label>
                    <input type="file" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
                </div>
            </div>

            <div class="action-row">
                <button type="submit" class="btn btn-primary">Unggah Dokumen</button>
                <a href="<?= base_url('candidate') ?>" class="btn btn-secondary">Kembali ke Dashboard</a>
            </div>
        </form>
    </section>
</div>
<?= $this->endSection() ?>
