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
            <strong>XX XXXX s.d. XX XXXX 2026</strong>.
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
                <strong>XX XXXX 2026</strong>
            </li>
            <li>
                <span>Jumlah Pendaftar</span>
                <strong><?= (int) $totals['candidates'] ?></strong>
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
            <button type="button" class="landing-tab-item" role="tab" aria-selected="false" aria-controls="landing-tab-tahapan-dan-jadwal-pelaksanaan" id="tab-btn-tahapan-dan-jadwal-pelaksanaan" data-landing-tab="tahapan-dan-jadwal-pelaksanaan">
                <svg class="landing-tab-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 16 9.5"/></svg>
                <span>Tahapan dan Jadwal Pelaksanaan</span>
            </button>
            <button type="button" class="landing-tab-item" role="tab" aria-selected="false" aria-controls="landing-tab-ketentuan-lain-lain" id="tab-btn-ketentuan-lain-lain" data-landing-tab="ketentuan-lain-lain">
                <svg class="landing-tab-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="9 12 11.5 14.5 16 9.5"/></svg>
                <span>Ketentuan Lain-Lain</span>
            </button>
        </div>

        <div class="landing-tab-content">
            <div class="landing-tab-panel" id="landing-tab-pengumuman" role="tabpanel" aria-labelledby="tab-btn-pengumuman" data-landing-panel="pengumuman">
                <div class="landing-doc-header">
                    <p><strong>PENGUMUMAN</strong></p>
                    <p><strong>PANITIA SELEKSI CALON ANGGOTA<br>DEWAN PENGAWAS LEMBAGA PENYIARAN PUBLIK RADIO REPUBLIK INDONESIA TAHUN 2026-2031</strong></p>
                    <p><strong>NOMOR: 02/PANSEL.DEWAS-RRI/04/2026</strong></p>
                    <p><strong>TENTANG<br>SELEKSI CALON ANGGOTA DEWAN PENGAWAS LEMBAGA PENYIARAN PUBLIK RADIO REPUBLIK INDONESIA PERIODE 2026-2031</strong></p>
                </div>
                <p>Panitia Seleksi (Pansel) Calon Anggota Dewan Pengawas Lembaga Penyiaran Publik Radio Republik Indonesia (LPP RRI) Tahun 2026-2031 membuka pendaftaran Calon Anggota Dewan Pengawas LPP RRI Tahun 2026-2031 mulai tanggal <strong>22 April s.d. 5 Mei 2026</strong> bagi warga negara Republik Indonesia yang memenuhi persyaratan.</p>
                <p>Ketentuan, Tata Cara dan Jadwal Pelaksanaan Lengkap dapat dilihat pada <a href="https://seleksi.komdigi.go.id/info-seleksi/seleksi-calon-anggota-dewan-pengawas-lembaga-penyiaran-publik-radio-republik-indonesia-tahun-2026-2031" target="_blank" rel="noopener noreferrer">tautan berikut</a>.</p>
                <div class="landing-doc-signature">
                    <p>ttd</p>
                    <p>Ketua Panitia Seleksi<br>Calon Anggota Dewan Pengawas<br>Lembaga Penyiaran Publik Radio Republik Indonesia Tahun 2026-2031</p>
                    <p><strong>Edwin Hidayat Abdullah</strong></p>
                </div>
            </div>

            <div class="landing-tab-panel" id="landing-tab-persyaratan-umum" role="tabpanel" aria-labelledby="tab-btn-persyaratan-umum" data-landing-panel="persyaratan-umum" hidden>
                <h3>Persyaratan Umum</h3>
                <ol class="landing-ordered-list">
                    <li>warga negara Indonesia yang bertakwa kepada Tuhan Yang Maha Esa;</li>
                    <li>setia pada Pancasila dan Undang-Undang Dasar Negara Republik Indonesia Tahun 1945;</li>
                    <li>sehat jasmani dan rohani;</li>
                    <li>berwibawa, jujur, adil, dan berkelakuan tidak tercela;</li>
                    <li>mempunyai integritas dan dedikasi tinggi untuk mempertahankan persatuan dan kesatuan bangsa dan negara;</li>
                    <li>memiliki kepedulian, pengetahuan, dan/atau pengalaman dalam bidang penyiaran publik;</li>
                    <li>tidak terkait langsung atau tidak langsung dengan kepemilikan dan kepengurusan media massa lainnya;</li>
                    <li>bukan anggota legislatif atau yudikatif;</li>
                    <li>bukan pejabat pemerintah atau tidak merangkap sebagai pejabat pemerintah pada saat dilantik; dan</li>
                    <li>tidak menjabat sebagai direksi, komisaris, dan/atau karyawan pada perusahaan bidang penyiaran pada saat dilantik; dan</li>
                    <li>bukan pengurus dan/atau anggota partai politik pada saat dilantik.</li>
                </ol>
            </div>

            <div class="landing-tab-panel" id="landing-tab-persyaratan-khusus" role="tabpanel" aria-labelledby="tab-btn-persyaratan-khusus" data-landing-panel="persyaratan-khusus" hidden>
                <h3>Persyaratan Khusus</h3>
                <ol class="landing-ordered-list">
                    <li>berusia minimal 30 tahun pada saat pendaftaran;</li>
                    <li>berpendidikan paling rendah sarjana, untuk lulusan luar negeri harus menyampaikan penyetaraan ijazah dari Dikti;</li>
                    <li>memiliki pengalaman minimal 8 (delapan) tahun di bidang terkait tugas-tugas yang relevan dengan penyiaran dan/atau jurnalistik;</li>
                    <li>tidak pernah dijatuhi hukuman yang diancam pidana penjara 5 (lima) tahun atau lebih;</li>
                    <li>bersedia bekerja penuh waktu;</li>
                    <li>tidak memiliki benturan kepentingan.</li>
                </ol>
            </div>

            <div class="landing-tab-panel" id="landing-tab-tata-cara-pendaftaran" role="tabpanel" aria-labelledby="tab-btn-tata-cara-pendaftaran" data-landing-panel="tata-cara-pendaftaran" hidden>
                <h3>Tata Cara Pendaftaran</h3>
                <ul class="landing-bullet-list">
                    <li>
                        Pelamar dapat melakukan registrasi akun melalui website <a href="https://seleksi.komdigi.go.id/" target="_blank" rel="noopener noreferrer">https://seleksi.komdigi.go.id</a> dengan cara:
                        <ul>
                            <li>Untuk melakukan pendaftaran, silahkan klik menu Daftar Sekarang atau ke tautan berikut: <a href="https://seleksi.komdigi.go.id/auth/register" target="_blank" rel="noopener noreferrer">https://seleksi.komdigi.go.id/auth/register</a>;</li>
                            <li>Silahkan isi data Pelamar dengan lengkap dan tepat. Pastikan Pelamar mengingat password yang telah diisi;</li>
                            <li>Cek email Pelamar, akan ada email berisi petunjuk untuk aktivasi email pendaftaran;</li>
                            <li>Klik atau salin link aktivasi yang Pelamar terima dalam email, lalu buka pada browser internet, kemudian masukan email beserta password yang sudah didaftarkan;</li>
                            <li>Setelah selesai mengisi kata sandi, Pelamar wajib mengisi identitas daftar riwayat hidup dengan akurat dan mengganti foto profil dengan menggunakan foto formal;</li>
                            <li>Setelah mengisi daftar riwayat hidup dengan lengkap, pilih <strong>Seleksi Calon Anggota Dewan Pengawas Lembaga Penyiaran Publik Radio Republik Indonesia Tahun 2026-2031</strong> pada seleksi yang tersedia;</li>
                            <li>Kemudian klik Daftar Sekarang;</li>
                            <li>Kemudian upload dokumen persyaratan yang telah ditentukan dan klik daftar seleksi.</li>
                        </ul>
                    </li>
                    <li>
                        Penyampaian dokumen kelengkapan administrasi dilakukan secara daring melalui situs web <a href="https://seleksi.komdigi.go.id/" target="_blank" rel="noopener noreferrer">https://seleksi.komdigi.go.id</a> dengan mengunggah dokumen (scan berwarna) sebagai berikut:
                        <ul>
                            <li>Kartu Tanda Penduduk (KTP) dengan format PDF/JPG/JPEG;</li>
                            <li>Kartu Keluarga (KK) dengan format PDF/JPG/JPEG;</li>
                            <li>Ijazah asli pendidikan terakhir dan/atau ijazah penyetaraan dari Dikti bagi lulusan luar negeri dengan format PDF/JPG/JPEG;</li>
                            <li>Pas foto berwarna terbaru ukuran 4x6 berlatar belakang merah dengan format JPG/JPEG;</li>
                            <li>Surat keterangan sehat secara fisik, surat keterangan sehat secara mental, dan surat keterangan bebas narkoba dari rumah sakit pemerintah maksimal 6 (enam) bulan terakhir dengan format PDF/JPG/JPEG;</li>
                            <li>Surat keterangan pengalaman kerja dari instansi, lembaga, dan/atau perusahaan terkait dengan format PDF/JPG/JPEG;</li>
                            <li>Surat Pendaftaran yang ditandatangani sesuai lampiran dengan format PDF (Lampiran 1);</li>
                            <li>Daftar Riwayat Hidup (CV) sesuai lampiran dengan format PDF (Lampiran 2);</li>
                            <li>
                                Surat Pernyataan yang ditandatangani di atas materai Rp10.000,- sesuai lampiran dengan format PDF (Lampiran 3), yang menyatakan bahwa pendaftar:
                                <ul>
                                    <li>Tidak pernah dijatuhi hukuman yang diancam pidana penjara 5 (lima) tahun atau lebih;</li>
                                    <li>Tidak terkait langsung atau tidak langsung dengan kepemilikan dan kepengurusan media massa lainnya;</li>
                                    <li>Tidak menjabat sebagai Direksi, Komisaris, dan/atau karyawan pada perusahaan bidang penyiaran pada saat dilantik;</li>
                                    <li>Bersedia mengundurkan diri sebagai pengurus dan/atau anggota partai politik pada saat dilantik;</li>
                                    <li>Bersedia bekerja penuh waktu;</li>
                                    <li>Bersedia mengundurkan diri sebagai Anggota Dewan Pengawas Lembaga Penyiaran Publik Radio Republik Indonesia apabila di kemudian hari melakukan tindakan indisipliner;</li>
                                    <li>Bersedia diberhentikan sementara sebagai Aparatur Sipil Negara pada saat dilantik; dan</li>
                                    <li>Bersedia mengundurkan diri apabila di kemudian hari ditemukan dokumen yang disampaikan terbukti tidak benar.</li>
                                </ul>
                            </li>
                            <li>Pakta Integritas yang ditandatangani di atas materai Rp10.000,- sesuai lampiran dengan format PDF (Lampiran 4).</li>
                        </ul>
                    </li>
                </ul>
                <p class="landing-tab-note">Formulir Lampiran dan informasi lebih lanjut dapat diunduh melalui laman: <a href="https://seleksi.komdigi.go.id/" target="_blank" rel="noopener noreferrer">https://seleksi.komdigi.go.id</a>.</p>
                <p class="landing-tab-note"><em>*ukuran dokumen PDF/JPG/JPEG maksimal 2MB / dokumen.</em></p>
            </div>

            <div class="landing-tab-panel" id="landing-tab-tahapan-dan-jadwal-pelaksanaan" role="tabpanel" aria-labelledby="tab-btn-tahapan-dan-jadwal-pelaksanaan" data-landing-panel="tahapan-dan-jadwal-pelaksanaan" hidden>
                <h3>Tahapan dan Jadwal Pelaksanaan</h3>
                <div class="landing-table-wrap">
                    <table class="landing-schedule-table">
                        <thead>
                            <tr>
                                <th>Tahapan Seleksi</th>
                                <th>Jadwal *)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Pendaftaran Calon Anggota Dewan Pengawas LPP RRI</td>
                                <td>22 April - 5 Mei 2026</td>
                            </tr>
                            <tr>
                                <td>Pengumuman Hasil Seleksi Administratif dan Undangan Tes Tertulis/Penulisan Makalah</td>
                                <td>20 Mei 2026</td>
                            </tr>
                            <tr>
                                <td>Tes Tertulis/Penulisan Makalah</td>
                                <td>25 Mei 2026</td>
                            </tr>
                            <tr>
                                <td>Pengumuman Hasil Penilaian Makalah dan Undangan Tes Asesmen</td>
                                <td>8 Juni 2026</td>
                            </tr>
                            <tr>
                                <td>Tes Asesmen</td>
                                <td>17-19 Juni 2026</td>
                            </tr>
                            <tr>
                                <td>Pengumuman Hasil Asesmen dan Undangan Wawancara</td>
                                <td>31 Juli 2026</td>
                            </tr>
                            <tr>
                                <td>Wawancara oleh Panitia Seleksi dan Penilaian</td>
                                <td>5 - 6 Agustus 2026</td>
                            </tr>
                            <tr>
                                <td>Pengumuman Hasil Seleksi Calon Anggota Dewan Pengawas Lembaga Penyiaran Publik Radio Republik Indonesia Tahun 2026-2031</td>
                                <td>Akan diumumkan kemudian</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="landing-tab-note">*) Jadwal dapat berubah sewaktu-waktu</p>
            </div>

            <div class="landing-tab-panel" id="landing-tab-ketentuan-lain-lain" role="tabpanel" aria-labelledby="tab-btn-ketentuan-lain-lain" data-landing-panel="ketentuan-lain-lain" hidden>
                <h3>Ketentuan Lain-Lain</h3>
                <ol class="landing-ordered-list">
                    <li>Berkas administrasi yang diproses untuk mengikuti tahap seleksi berikutnya adalah berkas yang lengkap sesuai dengan ketentuan yang dipersyaratkan;</li>
                    <li>Proses dan tahapan seleksi ini <strong>TIDAK DIKENAKAN BIAYA ATAU PUNGUTAN DALAM BENTUK APAPUN</strong>;</li>
                    <li>Setiap perkembangan informasi seleksi ini akan disampaikan melalui laman <a href="https://seleksi.komdigi.go.id" target="_blank" rel="noopener noreferrer">https://seleksi.komdigi.go.id</a> dan/atau email yang dikirim Sekretariat Pansel;</li>
                    <li>Kelalaian tidak mengikuti perkembangan informasi menjadi tanggung jawab pelamar;</li>
                    <li>Seluruh biaya akomodasi, transportasi, kelengkapan administrasi, dan biaya pribadi yang dikeluarkan oleh pelamar selama melaksanakan proses seleksi ditanggung oleh pelamar;</li>
                    <li>Pelamar yang memberikan keterangan/data dengan tidak benar, maka keikutsertaan/kelulusan sebagai pelamar dapat digugurkan secara sepihak oleh Panitia Seleksi;</li>
                    <li>Keputusan Panitia Seleksi Calon Dewan Pengawas Lembaga Penyiaran Publik Radio Republik Indonesia Tahun 2026-2031 bersifat mutlak dan tidak dapat diganggu gugat.</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="info-grid info-grid-two">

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
