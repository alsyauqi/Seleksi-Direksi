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
        $this->assertCount(16, $documents);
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

        $this->assertSame('S Bersedia CTLN bagi PNS.pdf', $documents[7]['file']);
        $this->assertNull($documents[8]['file']);
        $this->assertNull($documents[9]['file']);
        $this->assertSame('S Pernyatan Bersedia Penuh Waktu.pdf', $documents[10]['file']);
        $this->assertSame('S Pernyataan Tidak ada keterikatan Media Massa.pdf', $documents[11]['file']);
        $this->assertSame('S Pernyataan Tidak Menjadi Parpol.pdf', $documents[12]['file']);
        $this->assertNull($documents[13]['file']);
        $this->assertNull($documents[14]['file']);
        $this->assertSame('Daftar Riwayat Hidup.pdf', $documents[15]['file']);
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
            'Nomor Pokok Wajib Pajak (NPWP)',
            'Kartu Keluarga',
            'Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah',
            'Ijazah asli pendidikan terakhir',
            'Surat Keterangan Sehat Jasmani, Rohani; dan Bebas Narkotika, yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B',
            'Surat Keterangan Catatan Kepolisian tingkat Polda yang masih berlaku',
            'Surat pernyataan bersedia cuti di luar tanggungan negara atau mengundurkan diri sebagai PNS apabila terpilih sebagai Dewan Direksi LPP RRI periode 2026-2031',
            'SK Pangkat Terakhir',
            'SK Jabatan Terakhir',
            'Surat Pernyataan Bersedia Bekerja Penuh Waktu',
            'Surat Pernyataan Tidak ada keterikatan Media Massa',
            'Surat Pernyataan Tidak Menjadi Anggota Partai Politik',
            'Pakta Integritas',
            'Surat Pernyataan Bersedia Mengundurkan Diri jika Dokumen Tidak Benar',
            'Form Daftar Riwayat Hidup',
        ], array_values($names));
    }

    public function testSkPangkatAndSkJabatanAreOnlyForPnsDirectors(): void
    {
        $pnsPositions = ['Direktur Sumber Daya Manusia dan Umum', 'Direktur Keuangan'];
        $nonPnsPositions = [
            'Direktur Utama',
            'Direktur Program dan Produksi',
            'Direktur Teknologi dan Media Baru',
            'Direktur Layanan dan Pengembangan Usaha',
        ];

        foreach ($pnsPositions as $position) {
            $docs = CandidateDocumentCatalog::forPosition($position);
            $this->assertCount(16, $docs, "Position '{$position}' should have 16 documents");
            $this->assertArrayHasKey(8, $docs, "SK Pangkat Terakhir (key 8) should be present for '{$position}'");
            $this->assertArrayHasKey(9, $docs, "SK Jabatan Terakhir (key 9) should be present for '{$position}'");
        }

        foreach ($nonPnsPositions as $position) {
            $docs = CandidateDocumentCatalog::forPosition($position);
            $this->assertCount(14, $docs, "Position '{$position}' should have 14 documents");
            $this->assertArrayNotHasKey(8, $docs, "SK Pangkat Terakhir should not be present for '{$position}'");
            $this->assertArrayNotHasKey(9, $docs, "SK Jabatan Terakhir should not be present for '{$position}'");
        }
    }

    public function testDrhDocumentKeyConstant(): void
    {
        $this->assertSame(15, CandidateDocumentCatalog::DRH_DOCUMENT_KEY);
    }
}
