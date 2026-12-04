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
            0  => ['name' => 'Kartu Tanda Penduduk (KTP)', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            1  => ['name' => 'Nomor Pokok Wajib Pajak (NPWP)', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            2  => ['name' => 'Kartu Keluarga', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            3  => ['name' => 'Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2, 'extensions' => ['jpg', 'jpeg', 'png']],
            4  => ['name' => 'Ijazah asli pendidikan terakhir', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            5  => ['name' => 'Surat Keterangan Sehat Jasmani, Rohani; dan Bebas Narkotika, yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            6  => ['name' => 'Surat Keterangan Catatan Kepolisian tingkat Polda yang masih berlaku', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            7  => ['name' => 'Surat pernyataan bersedia cuti di luar tanggungan negara atau mengundurkan diri sebagai PNS apabila terpilih sebagai Dewan Direksi LPP RRI periode 2026-2031', 'file' => 'S Bersedia CTLN bagi PNS.pdf', 'group' => 'required', 'max_size_mb' => 2],
            8  => ['name' => 'SK Pangkat Terakhir', 'file' => null, 'group' => 'required', 'max_size_mb' => 2, 'positions' => self::PNS_POSITIONS],
            9  => ['name' => 'SK Jabatan Terakhir', 'file' => null, 'group' => 'required', 'max_size_mb' => 2, 'positions' => self::PNS_POSITIONS],
            10 => ['name' => 'Surat Pernyataan Bersedia Bekerja Penuh Waktu', 'file' => 'S Pernyatan Bersedia Penuh Waktu.pdf', 'group' => 'required', 'max_size_mb' => 2],
            11 => ['name' => 'Surat Pernyataan Tidak ada keterikatan Media Massa', 'file' => 'S Pernyataan Tidak ada keterikatan Media Massa.pdf', 'group' => 'required', 'max_size_mb' => 2],
            12 => ['name' => 'Surat Pernyataan Tidak Menjadi Anggota Partai Politik', 'file' => 'S Pernyataan Tidak Menjadi Parpol.pdf', 'group' => 'required', 'max_size_mb' => 2],
            13 => ['name' => 'Pakta Integritas', 'file' => null, 'group' => 'required', 'max_size_mb' => 2],
            14 => ['name' => 'Surat Pernyataan Bersedia Mengundurkan Diri jika Dokumen Tidak Benar', 'file' => null, 'group' => 'required', 'max_size_mb' => 2],
            15 => ['name' => 'Form Daftar Riwayat Hidup', 'file' => 'Daftar Riwayat Hidup.pdf', 'group' => 'required', 'max_size_mb' => 2, 'generated' => true],
        ];
    }

    public static function forPosition(string $position): array
    {
        return array_filter(
            self::all(),
            static fn (array $document): bool => ! isset($document['positions'])
                || in_array($position, $document['positions'], true)
        );
    }
}
