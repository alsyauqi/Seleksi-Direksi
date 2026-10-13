<?php

namespace App\Libraries;

class CandidateDocumentCatalog
{
    public const REGISTRATION_FORM_DOCUMENT_KEY = 7;
    public const DRH_DOCUMENT_KEY = 8;

    public static function all(): array
    {
        return [
            0 => ['name' => 'Kartu Tanda Penduduk (KTP)', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            1 => ['name' => 'Kartu Keluarga (KK)', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            2 => ['name' => 'Nomor Pokok Wajib Pajak (NPWP)', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            3 => ['name' => 'Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2, 'extensions' => ['jpg', 'jpeg', 'png']],
            4 => ['name' => 'Ijazah asli pendidikan terakhir', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            5 => ['name' => 'Surat Keterangan Sehat Jasmani, Rohani, dan Bebas Narkotika yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            6 => ['name' => 'Surat Keterangan Catatan Kepolisian (SKCK) Polres yang masih berlaku', 'file' => null, 'group' => 'personal', 'max_size_mb' => 2],
            7 => ['name' => 'Form Pendaftaran', 'file' => 'FormPendaftaran.pdf', 'group' => 'required', 'max_size_mb' => 2],
            8 => ['name' => 'Daftar Riwayat Hidup', 'file' => 'Daftar Riwayat Hidup.pdf', 'group' => 'required', 'max_size_mb' => 2],
            9 => ['name' => 'Surat Pernyataan Bersedia Bekerja Penuh Waktu', 'file' => 'S Pernyatan Bersedia Penuh Waktu.pdf', 'group' => 'required', 'max_size_mb' => 2],
            10 => ['name' => 'Surat Bersedia CTLN bagi PNS', 'file' => 'S Bersedia CTLN bagi PNS.pdf', 'group' => 'required', 'max_size_mb' => 2],
            11 => ['name' => 'Surat Pernyataan Tidak ada keterikatan Media Massa', 'file' => 'S Pernyataan Tidak ada keterikatan Media Massa.pdf', 'group' => 'required', 'max_size_mb' => 2],
            12 => ['name' => 'Surat Pernyataan Tidak Menjadi Anggota Partai Politik', 'file' => 'S Pernyataan Tidak Menjadi Parpol.pdf', 'group' => 'required', 'max_size_mb' => 2],
            13 => ['name' => 'Pakta Integritas', 'file' => null, 'group' => 'required', 'max_size_mb' => 2],
            14 => ['name' => 'Surat Pernyataan Keabsahan Dokumen', 'file' => null, 'group' => 'required', 'max_size_mb' => 2],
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
