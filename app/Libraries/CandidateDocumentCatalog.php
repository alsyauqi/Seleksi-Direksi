<?php

namespace App\Libraries;

class CandidateDocumentCatalog
{
    public const DRH_DOCUMENT_KEY = 15;

    /**
     * Form Pendaftaran is auto-generated and stored internally but is no longer
     * part of the active upload catalog shown to candidates.
     * Key 66 is the archived slot used by the migration.
     */
    public const REGISTRATION_FORM_DOCUMENT_KEY = 66;

    private const PNS_POSITIONS = ['Direktur Sumber Daya Manusia dan Umum', 'Direktur Keuangan'];

    public static function all(): array
    {
        return [
            0  => ['name' => 'Kartu Tanda Penduduk (KTP)', 'display_name' => 'Kartu Tanda Penduduk (KTP) dengan format PDF', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            1  => ['name' => 'Nomor Pokok Wajib Pajak (NPWP)', 'display_name' => 'Nomor Pokok Wajib Pajak (NPWP) dengan format PDF', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            3  => ['name' => 'Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah', 'display_name' => 'Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah dengan format JPG', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2, 'extensions' => ['jpg']],
            4  => ['name' => 'Ijazah asli pendidikan terakhir', 'display_name' => 'Ijazah asli pendidikan terakhir dan copy ijazah yang dilegalisir dengan format PDF', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            15 => ['name' => 'Form Daftar Riwayat Hidup', 'display_name' => 'Daftar Riwayat Hidup (DRH) dengan format PDF', 'file' => 'Daftar Riwayat Hidup.pdf', 'group' => 'personal', 'max_size_mb' => 2, 'generated' => true],
            5  => ['name' => 'Surat Keterangan Kesehatan', 'display_name' => 'Surat Keterangan Kesehatan (digabung menjadi 1 file dengan format PDF) yang terdiri atas:', 'sub_items' => [
                'Surat Keterangan Sehat Jasmani;',
                'Surat Keterangan Sehat Rohani; dan',
                'Surat Keterangan Bebas Narkotika, yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B',
            ], 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            6  => ['name' => 'Surat Keterangan Catatan Kepolisian tingkat Polda yang masih berlaku', 'display_name' => 'Surat Keterangan Catatan Kepolisian (SKCK) yang masih berlaku dan diterbitkan oleh Kepolisian Daerah (Polda) dengan format PDF', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            8  => ['name' => 'SK Pangkat Terakhir', 'display_name' => 'SK Pangkat Terakhir (bagi Pegawai Negeri Sipil yang mendaftar) dengan format PDF', 'file' => null, 'group' => 'required', 'max_size_mb' => 2, 'positions' => self::PNS_POSITIONS],
            9  => ['name' => 'SK Jabatan Terakhir', 'display_name' => 'SK Jabatan Terakhir (bagi Pegawai Negeri Sipil yang mendaftar) dengan format PDF', 'file' => null, 'group' => 'required', 'max_size_mb' => 2, 'positions' => self::PNS_POSITIONS],
            10 => ['name' => 'Surat Pernyataan Bersedia Bekerja Penuh Waktu', 'display_name' => 'Surat Pernyataan bersedia bekerja penuh waktu yang ditandatangani di atas materai Rp10.000 dengan format PDF', 'file' => 'Surat Pernyataan Bersedia Bekerja Penuh Waktu.docx', 'group' => 'required', 'max_size_mb' => 2],
            12 => ['name' => 'Surat Pernyataan Tidak Menjadi Anggota Partai Politik', 'display_name' => 'Surat Pernyataan tidak menjadi anggota partai politik dan atau bersedia mengundurkan diri saat diangkat menjadi Dewan Direksi yang ditandatangani yang bersangkutan di atas materai Rp10.000 dengan format PDF', 'file' => 'SURAT PERNYATAAN  TIDAK MENJADI ANGGOTA PARTAI POLITIK DAN_ATAU ORGANISASI YANG BERNAUNG DI BAWAH PARTAI POLITIK.docx', 'group' => 'required', 'max_size_mb' => 2],
            11 => ['name' => 'Surat Pernyataan Tidak ada keterikatan Media Massa', 'display_name' => 'Surat Pernyataan tidak terkait dengan kepemilikan dan kepengurusan media massa langsung ataupun tidak langsung yang ditandatangani yang bersangkutan di atas materai Rp10.000 dengan format PDF', 'file' => 'Surat Pernyataan Tidak Ada Keterikatan Media Massa.docx', 'group' => 'required', 'max_size_mb' => 2],
            13 => ['name' => 'Pakta Integritas', 'display_name' => 'Pakta Integritas sebagai bentuk pernyataan kesetiaan kepada Pancasila dan Undang-Undang Dasar 1945 serta berdedikasi untuk mempertahankan kesatuan dan persatuan bangsa, yang ditandatangani oleh yang bersangkutan di atas materai Rp10.000 dengan format PDF', 'file' => 'PAKTA INTEGRITAS.docx', 'group' => 'required', 'max_size_mb' => 2],
            14 => ['name' => 'Surat Pernyataan Bersedia Mengundurkan Diri jika Dokumen Tidak Benar', 'display_name' => 'Surat Pernyataan bersedia mengundurkan diri apabila di kemudian hari ditemukan dokumen yang disampaikan terbukti tidak benar, yang ditandatangani di atas materai Rp10.000 dengan format PDF', 'file' => 'Surat Pernyataan Keabsahan Dokumen.docx', 'group' => 'required', 'max_size_mb' => 2],
            16 => ['name' => 'Surat izin atasan langsung bagi pelamar ASN', 'display_name' => 'Surat izin atasan langsung bagi pelamar ASN dengan format PDF', 'file' => 'SURAT IZIN MENGIKUTI SELEKSI DEWAN DIREKSI.docx', 'group' => 'required', 'max_size_mb' => 2, 'positions' => self::PNS_POSITIONS],
        ];
    }

    public static function forPosition(string $position, string $occupation = ''): array
    {
        $occupationIndicatesNonPns = preg_match(
            '/(?<![\p{L}\p{N}])(?:non|bukan)\s*[- ]*\s*(?:PNS|ASN|pegawai\s+negeri\s+sipil|aparatur\s+sipil\s+negara)(?![\p{L}\p{N}])/iu',
            $occupation
        ) === 1;
        $occupationIndicatesPns = ! $occupationIndicatesNonPns && preg_match(
            '/(?<![\p{L}\p{N}])(?:PNS|ASN|pegawai\s+negeri\s+sipil|aparatur\s+sipil\s+negara)(?![\p{L}\p{N}])/iu',
            $occupation
        ) === 1;

        return array_filter(
            self::all(),
            static fn (array $document): bool => ! isset($document['positions'])
                || in_array($position, $document['positions'], true)
                || $occupationIndicatesPns
        );
    }
}
