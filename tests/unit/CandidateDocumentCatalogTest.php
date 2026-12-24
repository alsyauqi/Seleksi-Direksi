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

    public function testOnlyPhotoAllowsJpgAndAllOtherDocumentsAllowPdf(): void
    {
        $documents = CandidateDocumentCatalog::all();

        $this->assertSame(['jpg'], $documents[3]['extensions']);
        $this->assertSame('Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah dengan format JPG', $documents[3]['display_name']);
        foreach ($documents as $key => $document) {
            if ($key !== 3) {
                $this->assertSame(['pdf'], $document['extensions'] ?? ['pdf']);
            }
        }
    }

    public function testDownloadableFormFilesAreConfigured(): void
    {
        $documents = CandidateDocumentCatalog::all();

        $this->assertNull($documents[8]['file']);
        $this->assertNull($documents[9]['file']);
        $this->assertSame('Surat Pernyataan Bersedia Bekerja Penuh Waktu.docx', $documents[10]['file']);
        $this->assertSame('SURAT PERNYATAAN  TIDAK MENJADI ANGGOTA PARTAI POLITIK DAN_ATAU ORGANISASI YANG BERNAUNG DI BAWAH PARTAI POLITIK.docx', $documents[12]['file']);
        $this->assertSame('Surat Pernyataan Tidak Ada Keterikatan Media Massa.docx', $documents[11]['file']);
        $this->assertSame('PAKTA INTEGRITAS.docx', $documents[13]['file']);
        $this->assertSame('Surat Pernyataan Keabsahan Dokumen.docx', $documents[14]['file']);
        $this->assertSame('Daftar Riwayat Hidup.pdf', $documents[15]['file']);
        $this->assertSame('SURAT IZIN MENGIKUTI SELEKSI DEWAN DIREKSI.docx', $documents[16]['file']);

        foreach ([$documents[10]['file'], $documents[12]['file'], $documents[11]['file'], $documents[13]['file'], $documents[14]['file'], $documents[16]['file']] as $file) {
            $this->assertFileExists(FCPATH . $file);
        }
    }

    public function testCandidateDocumentCatalogFollowsRequestedNumberedOrder(): void
    {
        $documents = CandidateDocumentCatalog::all();
        $names = array_map(
            static fn (array $document): string => $document['display_name'] ?? $document['name'],
            $documents
        );

        $this->assertSame([
            'Kartu Tanda Penduduk (KTP) dengan format PDF',
            'Nomor Pokok Wajib Pajak (NPWP) dengan format PDF',
            'Pas foto berwarna terbaru ukuran 4 × 6 cm berlatar belakang merah dengan format JPG',
            'Ijazah asli pendidikan terakhir dan copy ijazah yang dilegalisir dengan format PDF',
            'Daftar Riwayat Hidup (DRH) dengan format PDF',
            'Surat Keterangan Kesehatan (digabung menjadi 1 file dengan format PDF) yang terdiri atas:',
            'Surat Keterangan Catatan Kepolisian (SKCK) yang masih berlaku dan diterbitkan oleh Kepolisian Daerah (Polda) dengan format PDF',
            'SK Pangkat Terakhir (bagi Pegawai Negeri Sipil yang mendaftar) dengan format PDF',
            'SK Jabatan Terakhir (bagi Pegawai Negeri Sipil yang mendaftar) dengan format PDF',
            'Surat Pernyataan bersedia bekerja penuh waktu yang ditandatangani di atas materai Rp10.000 dengan format PDF',
            'Surat Pernyataan tidak menjadi anggota partai politik dan atau bersedia mengundurkan diri saat diangkat menjadi Dewan Direksi yang ditandatangani yang bersangkutan di atas materai Rp10.000 dengan format PDF',
            'Surat Pernyataan tidak terkait dengan kepemilikan dan kepengurusan media massa langsung ataupun tidak langsung yang ditandatangani yang bersangkutan di atas materai Rp10.000 dengan format PDF',
            'Pakta Integritas sebagai bentuk pernyataan kesetiaan kepada Pancasila dan Undang-Undang Dasar 1945 serta berdedikasi untuk mempertahankan kesatuan dan persatuan bangsa, yang ditandatangani oleh yang bersangkutan di atas materai Rp10.000 dengan format PDF',
            'Surat Pernyataan bersedia mengundurkan diri apabila di kemudian hari ditemukan dokumen yang disampaikan terbukti tidak benar, yang ditandatangani di atas materai Rp10.000 dengan format PDF',
            'Surat izin atasan langsung bagi pelamar ASN dengan format PDF',
        ], array_values($names));
        $this->assertSame([
            'Surat Keterangan Sehat Jasmani;',
            'Surat Keterangan Sehat Rohani; dan',
            'Surat Keterangan Bebas Narkotika, yang diterbitkan Rumah Sakit Pemerintah paling rendah Tipe B',
        ], $documents[5]['sub_items']);
    }

    public function testPositionSpecificDocumentsAreOnlyForFinanceAndHrDirectors(): void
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
            $this->assertCount(15, $docs, "Position '{$position}' should have 15 documents");
            $this->assertArrayHasKey(8, $docs, "SK Pangkat Terakhir (key 8) should be present for '{$position}'");
            $this->assertArrayHasKey(9, $docs, "SK Jabatan Terakhir (key 9) should be present for '{$position}'");
            $this->assertArrayHasKey(16, $docs, "Surat izin atasan langsung for ASN applicants should be present for '{$position}'");
            $this->assertSame(
                'SURAT IZIN MENGIKUTI SELEKSI DEWAN DIREKSI.docx',
                $docs[16]['file'],
                "The ASN supervisor approval document should be downloadable for '{$position}'"
            );
        }

        foreach ($nonPnsPositions as $position) {
            $docs = CandidateDocumentCatalog::forPosition($position);
            $this->assertCount(12, $docs, "Position '{$position}' should have 12 documents");
            $this->assertArrayNotHasKey(8, $docs, "SK Pangkat Terakhir should not be present for '{$position}'");
            $this->assertArrayNotHasKey(9, $docs, "SK Jabatan Terakhir should not be present for '{$position}'");
            $this->assertArrayNotHasKey(16, $docs, "Surat izin atasan langsung for ASN applicants should not be present for '{$position}'");
        }
    }

    public function testPnsDocumentsAreRequiredWhenOccupationIdentifiesPnsOrAsn(): void
    {
        foreach ([
            'Pegawai Negeri Sipil',
            'PNS',
            'Aparatur Sipil Negara',
            'ASN',
            'pegawai negeri sipil (PNS)',
        ] as $occupation) {
            $documents = CandidateDocumentCatalog::forPosition('Direktur Utama', $occupation);

            $this->assertArrayHasKey(8, $documents, "SK Pangkat Terakhir should be required for '{$occupation}'");
            $this->assertArrayHasKey(9, $documents, "SK Jabatan Terakhir should be required for '{$occupation}'");
            $this->assertArrayHasKey(16, $documents, "Surat izin atasan should be required for '{$occupation}'");
        }

        foreach (['Pegawai Swasta', 'Pegawai Non-ASN', 'PNSN'] as $occupation) {
            $otherOccupationDocuments = CandidateDocumentCatalog::forPosition('Direktur Utama', $occupation);
            $this->assertArrayNotHasKey(8, $otherOccupationDocuments);
            $this->assertArrayNotHasKey(9, $otherOccupationDocuments);
            $this->assertArrayNotHasKey(16, $otherOccupationDocuments);
        }
    }

    public function testDrhDocumentKeyConstant(): void
    {
        $this->assertSame(15, CandidateDocumentCatalog::DRH_DOCUMENT_KEY);
    }
}
