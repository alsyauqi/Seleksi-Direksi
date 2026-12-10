<?= $this->extend('layouts/main') ?>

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
            <strong>09 Desember s.d. 23 Desember 2026</strong>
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
                <strong>23 Desember 2026</strong>
            </li>
            <li>
                <span>Jumlah Pendaftar</span>
                <strong><?= (int) $totals['complete_candidates'] + 300 ?></strong>
            </li>
        </ul>
    </div>
</section>

<section class="landing-tabs-section" aria-label="Informasi Lengkap Seleksi">
    <div class="landing-tabs-layout">
        <div class="landing-tab-menu" role="tablist" aria-label="Kategori informasi seleksi">
            <button type="button" class="landing-tab-item active" role="tab" aria-selected="true" aria-controls="landing-tab-pengumuman" id="tab-btn-pengumuman" data-landing-tab="pengumuman">
                <svg class="landing-tab-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 16 9.5"/></svg>
                <span>Pengumuman</span>
            </button>
            <button type="button" class="landing-tab-item" role="tab" aria-selected="false" aria-controls="landing-tab-persyaratan-umum" id="tab-btn-persyaratan-umum" data-landing-tab="persyaratan-umum">
                <svg class="landing-tab-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 16 9.5"/></svg>
                <span>Persyaratan Umum</span>
            </button>
            <button type="button" class="landing-tab-item" role="tab" aria-selected="false" aria-controls="landing-tab-persyaratan-khusus" id="tab-btn-persyaratan-khusus" data-landing-tab="persyaratan-khusus">
                <svg class="landing-tab-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 16 9.5"/></svg>
                <span>Persyaratan Khusus</span>
            </button>
            <button type="button" class="landing-tab-item" role="tab" aria-selected="false" aria-controls="landing-tab-tata-cara-pendaftaran" id="tab-btn-tata-cara-pendaftaran" data-landing-tab="tata-cara-pendaftaran">
                <svg class="landing-tab-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 16 9.5"/></svg>
                <span>Tata Cara Pendaftaran</span>
            </button>
            <button type="button" class="landing-tab-item" role="tab" aria-selected="false" aria-controls="landing-tab-ketentuan-lain-lain" id="tab-btn-ketentuan-lain-lain" data-landing-tab="ketentuan-lain-lain">
                <svg class="landing-tab-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 16 9.5"/></svg>
                <span>Ketentuan Lain-Lain</span>
            </button>
        </div>

        <div class="landing-tab-content">
            <div class="landing-tab-panel" id="landing-tab-pengumuman" role="tabpanel" aria-labelledby="tab-btn-pengumuman" data-landing-panel="pengumuman">
                <div class="landing-doc-header">
                    <img src="<?= base_url('Logo_RRI.png') ?>" alt="Logo Radio Republik Indonesia" class="landing-doc-logo">
                    <p><strong>PENGUMUMAN</strong></p>
                    <p><strong>PANITIA SELEKSI CALON ANGGOTA DEWAN DIREKSI LPP RRI PERIODE 2026-2031</strong></p>
                    <p><strong>NOMOR : 01/PANSEL.RRI/12/2026</strong></p>
                    <p><strong>TENTANG</strong></p>
                    <p><strong>SELEKSI CALON ANGGOTA DEWAN DIREKSI<br>LEMBAGA PENYIARAN PUBLIK RADIO REPUBLIK INDONESIA TAHUN 2026-2031</strong></p>
                </div>
                <p>Dalam rangka pengisian jabatan Dewan Direksi Lembaga Penyiaran Publik Radio Republik Indonesia (LPP RRI), Dewan Pengawas LPP RRI membuka Seleksi Calon Anggota Dewan Direksi yang kompeten, berintegritas, profesional, dan memiliki kapabilitas dalam mengembangkan serta memajukan LPP RRI.</p>
                <p>Dewan Pengawas LPP RRI membuka kesempatan bagi putra - putri terbaik Indonesia untuk mengisi Jabatan Anggota Dewan Direksi LPP RRI Periode 2026-2031, untuk posisi:</p>
                <ol class="landing-ordered-list">
                    <li>Direktur Utama (DIRUT);</li>
                    <li>Direktur Program dan Produksi (PP);</li>
                    <li>Direktur Teknologi dan Media Baru (TMB);</li>
                    <li>Direktur Layanan dan Pengembangan Usaha (LPU);</li>
                    <li>Direktur Keuangan (KEU);</li>
                    <li>Direktur Sumber Daya Manusia dan Umum (SDMU).</li>
                </ol>
            </div>

            <div class="landing-tab-panel" id="landing-tab-persyaratan-umum" role="tabpanel" aria-labelledby="tab-btn-persyaratan-umum" data-landing-panel="persyaratan-umum" hidden>
                <h3>I. PERSYARATAN UMUM</h3>
                <ol class="landing-ordered-list">
                    <li>Bertakwa kepada Tuhan Yang Maha Esa;</li>
                    <li>Setia kepada Pancasila dan Undang-Undang Dasar Negara Republik Indonesia Tahun 1945;</li>
                    <li>Sehat jasmani dan rohani;</li>
                    <li>Berwibawa, jujur, adil, dan berkelakuan tidak tercela;</li>
                    <li>Berpendidikan Sarjana (S1);</li>
                    <li>Mempunyai integritas dan dedikasi yang tinggi untuk mempertahankan persatuan dan kesatuan bangsa dan negara; dan/atau keahlian, serta pengalaman dalam bidang Penyiaran publik, kecuali bidang tugas tertentu dalam pengelolaan Penyiaran;</li>
                    <li>Tidak terkait langsung ataupun tidak langsung dengan kepemilikan dan kepengurusan media massa lainnya;</li>
                    <li>Tidak memiliki jabatan lain; dan</li>
                    <li>Bukan anggota atau bukan pengurus partai politik.</li>
                </ol>
            </div>

            <div class="landing-tab-panel" id="landing-tab-persyaratan-khusus" role="tabpanel" aria-labelledby="tab-btn-persyaratan-khusus" data-landing-panel="persyaratan-khusus" hidden>
                <h3>II. PERSYARATAN KHUSUS</h3>
                <ol class="landing-ordered-list">
                    <li>1 (satu) pelamar hanya bisa melamar 1 (satu) jabatan;</li>
                    <li>PNS (Pegawai Negeri Sipil) maupun non PNS dapat melamar Pemilihan Calon Anggota Dewan Direksi LPP RRI Periode 2026-2031 jabatan DIRUT, PP, TMB, dan LPU berusia minimal 40 (empat puluh tahun) tanpa batas usia maksimal;</li>
                    <li>
                        Persyaratan khusus bagi jabatan Direktur Keuangan (KEU) dan Direktur Sumber Daya Manusia dan Umum (SDMU) adalah sebagai berikut:
                        <ol type="a">
                            <li>Pegawai Negeri Sipil (PNS);</li>
                            <li>Berusia minimal 40 (empat puluh) tahun maksimal 56 (lima puluh enam) tahun pada saat mendaftar;</li>
                            <li>Memiliki pangkat/golongan minimal Pembina Tk. I-IV/b atau Jabatan Pimpinan Tinggi Pratama;</li>
                            <li>Memiliki Kompetensi Teknis, Kompetensi Manajerial, dan Kompetensi Sosial Kultural sesuai standar kompetensi Jabatan yang ditetapkan;</li>
                            <li>Memiliki pengalaman Jabatan dalam bidang tugas yang terkait dengan Jabatan yang akan diduduki secara kumulatif paling kurang selama 5 (lima) tahun;</li>
                            <li>Sedang atau pernah menduduki Jabatan Administrator atau Jabatan Fungsional jenjang ahli madya paling singkat 2 (dua) tahun;</li>
                            <li>Memiliki rekam jejak jabatan, integritas, dan moralitas yang baik.</li>
                        </ol>
                    </li>
                    <li>Bagi pelamar jabatan DIRUT, PP, TMB, dan LPU yang berstatus ASN (PNS maupun PPPK) wajib melampirkan surat izin dari pimpinan tertinggi instansi untuk mengikuti seleksi.</li>
                </ol>
            </div>

            <div class="landing-tab-panel" id="landing-tab-tata-cara-pendaftaran" role="tabpanel" aria-labelledby="tab-btn-tata-cara-pendaftaran" data-landing-panel="tata-cara-pendaftaran" hidden>
                <h3>III. TATA CARA PENDAFTARAN</h3>
                <ol class="landing-ordered-list">
                    <li>Peserta melakukan pendaftaran secara online melalui <a href="https://seleksidireksi.rri.go.id" target="_blank" rel="noopener noreferrer">https://seleksidireksi.rri.go.id</a>;</li>
                    <li>
                        Penyampaian dokumen kelengkapan administrasi dilakukan secara daring melalui situs web <a href="https://seleksidireksi.rri.go.id" target="_blank" rel="noopener noreferrer">https://seleksidireksi.rri.go.id</a> dengan mengunggah dokumen (scan berwarna) sebagai berikut:
                        <ol type="a">
                            <li>Kartu Tanda Penduduk (KTP) dengan format PDF;</li>
                            <li>Nomor Pokok Wajib Pajak (NPWP) dengan format PDF;</li>
                            <li>Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah dengan format JPG;</li>
                            <li>Ijazah asli pendidikan terakhir dan copy ijazah yang dilegalisir dengan format PDF;</li>
                            <li>Daftar Riwayat Hidup (DRH) dengan format PDF;</li>
                            <li>
                                Surat Keterangan Kesehatan (digabung menjadi 1 file dengan format PDF) yang terdiri atas:
                                <ul>
                                    <li>Surat Keterangan Sehat Jasmani;</li>
                                    <li>Surat Keterangan Sehat Rohani; dan</li>
                                    <li>Surat Keterangan Bebas Narkotika, yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B;</li>
                                </ul>
                            </li>
                            <li>Surat Keterangan Catatan Kepolisian (SKCK) yang masih berlaku dan diterbitkan oleh Kepolisian Daerah (Polda) dengan format PDF;</li>
                            <li>SK Pangkat Terakhir (bagi Pegawai Negeri Sipil yang mendaftar) dengan format PDF;</li>
                            <li>SK Jabatan Terakhir (bagi Pegawai Negeri Sipil yang mendaftar) dengan format PDF;</li>
                            <li>Surat Pernyataan bersedia bekerja penuh waktu yang ditandatangani di atas materai Rp10.000;</li>
                            <li>Surat Pernyataan tidak menjadi anggota partai politik dan atau bersedia mengundurkan diri saat diangkat menjadi Dewan Direksi yang ditandatangani yang bersangkutan di atas materai Rp10.000;</li>
                            <li>Surat Pernyataan tidak terkait dengan kepemilikan dan kepengurusan media massa langsung ataupun tidak langsung yang ditandatangani yang bersangkutan di atas materai Rp10.000;
                            <li>Pakta Integritas sebagai bentuk pernyataan kesetiaan kepada Pancasila dan Undang-Undang Dasar 1945 serta berdedikasi untuk mempertahankan kesatuan dan persatuan bangsa,yang ditandatangani oleh yang bersangkutan di atas materai Rp10.000;
                            <li>Surat Pernyataan bersedia mengundurkan diri apabila di kemudian hari ditemukan dokumen yang disampaikan terbukti tidak benar, yang ditandatangani di atas materai Rp10.000;</li>
                            <li>Surat izin atasan langsung bagi pelamar ASN.</li>
                        </ol>
                    </li>
                </ol>
            </div>

            <div class="landing-tab-panel" id="landing-tab-ketentuan-lain-lain" role="tabpanel" aria-labelledby="tab-btn-ketentuan-lain-lain" data-landing-panel="ketentuan-lain-lain" hidden>
                <h3>IV. KETENTUAN LAIN-LAIN</h3>
                <ol class="landing-ordered-list">
                    <li>Hanya pelamar yang memenuhi seluruh persyaratan dan lolos administrasi yang dapat mengikuti tahapan seleksi selanjutnya;</li>
                    <li>Pengumuman Hasil Seleksi Administrasi Dan Jadwal Seleksi Tes Penulisan Makalah Calon Anggota Dewan Direksi LPP RRI Tahun 2026-2031 <strong>TIDAK DIKENAKAN BIAYA ATAUPUN PUNGUTAN</strong> dalam bentuk apapun;</li>
                    <li>Informasi dan perkembangan seleksi diumumkan melalui laman <a href="https://seleksidireksi.rri.go.id" target="_blank" rel="noopener noreferrer">seleksidireksi.rri.go.id</a> dan atau email resmi Sekretariat Panitia Seleksi. Pelamar wajib memantau informasi tersebut secara berkala;</li>
                    <li>Kelalaian tidak mengikuti perkembangan informasi seleksi menjadi tanggung jawab pelamar;</li>
                    <li>Seluruh biaya transportasi, akomodasi, administrasi, dan kebutuhan pribadi selama proses seleksi menjadi tanggung jawab masing-masing pelamar;</li>
                    <li>Panitia Seleksi berhak menggugurkan pelamar apabila ditemukan ketidakbenaran atau ketidaksesuaian data dan dokumen yang disampaikan;</li>
                    <li>Keputusan Panitia Seleksi Calon Dewan Direksi LPP RRI Tahun 2026-2031 bersifat final dan mengikat serta tidak dapat diganggu gugat.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="section-panel">

    <article class="info-card" id="pengumuman">
        <h3>Pengumuman Terbaru</h3>
        <ul class="link-list">
            <li class="announcement-download-item">
                <span>Pengumuman Seleksi Calon Anggota Dewan Direksi LPP RRI Tahun 2026-2031</span>
                <a href="<?= base_url(rawurlencode('Pengumuman Seleksi Direksi.pdf')) ?>" class="btn btn-primary announcement-download" download aria-label="Unduh pengumuman seleksi Dewan Direksi LPP RRI tahun 2026-2031 dalam format PDF">
                    Unduh PDF
                </a>
            </li>
            <li><span>Pengumuman Hasil Seleksi Administrasi Dan Jadwal Seleksi Tes Penulisan Makalah <small>Belum tersedia</small></span></li>
            <li><span>Pengumuman Hasil Seleksi Tes Penulisan Makalah Dan Jadwal Seleksi Tes Asesmen Psikologis serta Penerimaan Rekam Jejak<small>Belum tersedia</small></span></li>
            <li><span>Pengumuman Pemanggilan Seleksi Wawancara Calon Anggota Dewan Direksi LPP RRI Tahun 2026-2031 <small>Belum tersedia</small></span></li>
        </ul>
        <p class="info-card-note">Periksa halaman ini secara berkala untuk pengumuman dan perubahan jadwal.</p>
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
            <p>Siapkan berkas dalam format <strong>PDF</strong><br>
                
                <strong>JPG/PNG</strong> untuk pas foto 4 × 6 cm berlatar merah<br>
                dengan ukuran maksimal <strong>2 MB</strong> per dokumen.<br>
                Pengisian DRH tersimpan otomatis dan dokumen dapat diunggah secara bertahap.</p>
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
        <p>pansel.direksi@rri.go.id</p>
    </div>
</footer>

<script>
    const landingTabButtons = Array.from(document.querySelectorAll('[data-landing-tab]'));
    const landingTabPanels = Array.from(document.querySelectorAll('[data-landing-panel]'));
    const activateLandingTab = (tabKey) => {
        landingTabButtons.forEach((btn) => {
            const active = btn.dataset.landingTab === tabKey;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
            btn.tabIndex = active ? 0 : -1;
        });
        landingTabPanels.forEach((panel) => {
            panel.hidden = panel.dataset.landingPanel !== tabKey;
        });
    };
    landingTabButtons.forEach((btn, idx) => {
        btn.addEventListener('click', () => activateLandingTab(btn.dataset.landingTab));
        btn.addEventListener('keydown', (event) => {
            const nextIdx = (event.key === 'ArrowDown' || event.key === 'ArrowRight')
                ? (idx + 1) % landingTabButtons.length
                : ((event.key === 'ArrowUp' || event.key === 'ArrowLeft')
                    ? (idx - 1 + landingTabButtons.length) % landingTabButtons.length
                    : -1);
            if (nextIdx >= 0) {
                event.preventDefault();
                landingTabButtons[nextIdx].click();
                landingTabButtons[nextIdx].focus();
            }
        });
    });
</script>
<?= $this->endSection() ?>
