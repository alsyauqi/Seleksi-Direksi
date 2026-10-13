<?php

use App\Libraries\CandidateDocumentCatalog;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CandidateDocumentCatalogTest extends CIUnitTestCase
{
    public function testRequiredDocumentsHaveTwoMegabyteMaximum(): void
    {
        $documents = CandidateDocumentCatalog::all();
        $this->assertCount(15, $documents);
        foreach ($documents as $document) {
            $this->assertSame(2, $document['max_size_mb']);
        }
    }

    public function testPhotoOnlyAllowsImageFileTypes(): void
    {
        $documents = CandidateDocumentCatalog::all();

        $this->assertSame(['jpg', 'jpeg', 'png'], $documents[3]['extensions']);
        $this->assertSame('Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah', $documents[3]['name']);
    }

    public function testDownloadableFormFilesAreConfigured(): void
    {
        $documents = CandidateDocumentCatalog::all();

        $this->assertSame('FormPendaftaran.pdf', $documents[7]['file']);
        $this->assertSame('Daftar Riwayat Hidup.pdf', $documents[8]['file']);
        $this->assertSame('S Pernyatan Bersedia Penuh Waktu.pdf', $documents[9]['file']);
        $this->assertSame('S Bersedia CTLN bagi PNS.pdf', $documents[10]['file']);
        $this->assertSame('S Pernyataan Tidak ada keterikatan Media Massa.pdf', $documents[11]['file']);
        $this->assertSame('S Pernyataan Tidak Menjadi Parpol.pdf', $documents[12]['file']);
        $this->assertNull($documents[13]['file']);
        $this->assertNull($documents[14]['file']);
    }

    public function testCandidateDocumentCatalogFollowsRequestedNumberedOrder(): void
    {
        $documents = CandidateDocumentCatalog::all();
        $names = array_map(
            static fn (array $document): string => $document['name'],
            $documents
        );

        $this->assertSame([
            'Kartu Tanda Penduduk (KTP)',
            'Kartu Keluarga (KK)',
            'Nomor Pokok Wajib Pajak (NPWP)',
            'Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah',
            'Ijazah asli pendidikan terakhir',
            'Surat Keterangan Sehat Jasmani, Rohani, dan Bebas Narkotika yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B',
            'Surat Keterangan Catatan Kepolisian (SKCK) Polres yang masih berlaku',
            'Form Pendaftaran',
            'Daftar Riwayat Hidup',
            'Surat Pernyataan Bersedia Bekerja Penuh Waktu',
            'Surat Bersedia CTLN bagi PNS',
            'Surat Pernyataan Tidak ada keterikatan Media Massa',
            'Surat Pernyataan Tidak Menjadi Anggota Partai Politik',
            'Pakta Integritas',
            'Surat Pernyataan Keabsahan Dokumen',
        ], array_values($names));
    }

    public function testAllPositionsRequireAllFifteenDocuments(): void
    {
        $positions = [
            'Direktur Utama',
            'Direktur Program dan Produksi',
            'Direktur Teknologi dan Media Baru',
            'Direktur Layanan dan Pengembangan Usaha',
            'Direktur Keuangan',
            'Direktur SDM dan Umum',
        ];

        foreach ($positions as $position) {
            $this->assertCount(15, CandidateDocumentCatalog::forPosition($position));
        }
    }
}
