<?php

namespace App\Libraries;

class CandidateDocumentCatalog
{
    public static function all(): array
    {
        return [
            0 => ['name' => 'Daftar Riwayat Hidup', 'file' => 'Daftar Riwayat Hidup.pdf'],
            1 => ['name' => 'Formulir Pendaftaran', 'file' => 'FormPendaftaran.pdf'],
            2 => ['name' => 'Surat Bersedia CLTN bagi PNS', 'file' => 'S Bersedia CTLN bagi PNS.pdf'],
            3 => ['name' => 'Surat Pernyataan Tidak Ada Keterikatan Media Massa', 'file' => 'S Pernyataan Tidak ada keterikatan Media Massa.pdf'],
            4 => ['name' => 'Surat Pernyataan Tidak Menjadi Anggota Partai Politik', 'file' => 'S Pernyataan Tidak Menjadi Parpol.pdf'],
            5 => ['name' => 'Surat Pernyataan Berkerja Penuh Waktu', 'file' => 'S Pernyatan Bersedia Penuh Waktu.pdf'],
        ];
    }
}
