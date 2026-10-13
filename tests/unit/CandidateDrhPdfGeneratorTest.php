<?php

use App\Libraries\CandidateDrhPdfGenerator;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CandidateDrhPdfGeneratorTest extends CIUnitTestCase
{
    public function testGenerateCreatesValidPdfUsingArialFont(): void
    {
        $generator = new CandidateDrhPdfGenerator();
        $testOutputPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'test_drh_arial.pdf';

        if (is_file($testOutputPath)) {
            unlink($testOutputPath);
        }

        $sampleDrhData = [
            'personal' => [
                'full_name'      => 'Dr. H. Ahmad Fauzi, M.Si.',
                'nip'            => '197501012000031001',
                'birth_city'     => 'Jakarta',
                'birth_province' => 'DKI Jakarta',
                'birth_date'     => '1975-01-01',
                'gender'         => 'Laki-laki',
                'religion'       => 'Islam',
                'marital_status' => 'Kawin',
                'age'            => '51 tahun 9 bulan',
                'position'       => 'Direktur Utama',
                'organization'   => 'LPP RRI',
                'home_address'   => 'Jl. Medan Merdeka Barat No. 4-5, Gambir, Jakarta Pusat',
                'home_phone'     => '0213840001',
                'mobile_phone'   => '081234567890',
                'home_fax'       => '',
                'personal_email' => 'ahmad.fauzi@example.test',
                'office_address' => 'Gedung RRI Lantai 7',
                'office_phone'   => '0213840002',
                'office_fax'     => '',
                'office_email'   => 'fauzi@rri.co.id',
            ],
            'spouse' => [
                'name'           => 'Siti Aminah, S.Pd.',
                'birth_city'     => 'Bandung',
                'birth_province' => 'Jawa Barat',
                'birth_date'     => '1978-05-12',
                'occupation'     => 'PNS Guru',
            ],
            'children' => [
                [
                    'name'       => 'Rizky Pratama',
                    'birth_date' => '2005-08-17',
                    'gender'     => 'Laki-laki',
                    'status'     => 'Anak Kandung',
                ],
            ],
            'education' => [
                [
                    'level'           => 'S3',
                    'institution'     => 'Universitas Indonesia',
                    'major'           => 'Ilmu Komunikasi',
                    'graduation_year' => '2015',
                ],
            ],
            'training' => [
                [
                    'name'      => 'Pelatihan Kepemimpinan Nasional',
                    'organizer' => 'LAN RI',
                    'year'      => '2020',
                ],
            ],
            'work' => [
                [
                    'position'    => 'Kepala Stasiun',
                    'institution' => 'RRI Jakarta',
                    'start_year'  => '2018',
                    'end_year'    => '2023',
                ],
            ],
            'awards' => [
                [
                    'name'        => 'Satyalancana Karya Satya XX',
                    'institution' => 'Presiden RI',
                    'year'        => '2022',
                ],
            ],
        ];

        $generator->generate($sampleDrhData, $testOutputPath);

        $this->assertFileExists($testOutputPath);
        $this->assertGreaterThan(0, filesize($testOutputPath));

        $pdfContent = file_get_contents($testOutputPath);
        $this->assertStringStartsWith('%PDF-', $pdfContent);

        // Must contain Arial (for LAMPIRAN 2) — either as built-in or system-loaded
        $this->assertTrue(
            str_contains($pdfContent, 'Arial') || str_contains($pdfContent, 'arial') || str_contains($pdfContent, 'Helvetica'),
            'PDF must reference Arial font (used for LAMPIRAN 2 header)'
        );

        // Must contain Calibri (for body text) — either embedded or fallen back to Helvetica
        $this->assertTrue(
            str_contains($pdfContent, 'Calibri') || str_contains($pdfContent, 'calibri') || str_contains($pdfContent, 'Helvetica'),
            'PDF must reference Calibri font (used for body text)'
        );

        $extracted = $this->extractPdfText($pdfContent);
        $this->assertStringContainsString('Umur', $extracted);
        $this->assertStringContainsString('Agama', $extracted);
        $this->assertStringContainsString('E-mail', $extracted);
        $this->assertStringNotContainsString('U m u r', $extracted);
        $this->assertStringNotContainsString('A g a m a', $extracted);
        $this->assertStringContainsString('LPP RRI', $extracted);
        $this->assertStringContainsString('ahmad.fauzi@example.test', $extracted);
        $this->assertStringContainsString('Siti Aminah, S.Pd.', $extracted);
        $this->assertStringContainsString('PNS Guru', $extracted);

        // Clean up test file
        if (is_file($testOutputPath)) {
            unlink($testOutputPath);
        }
    }

    private function extractPdfText(string $pdfContent): string
    {
        $chunks = [];
        if (preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $pdfContent, $matches) === false) {
            return '';
        }

        foreach ($matches[1] as $stream) {
            $decoded = @gzuncompress($stream);
            if ($decoded === false) {
                $decoded = $stream;
            }
            if (preg_match_all('/\((\\\\.|[^\\\\)])*\)/', $decoded, $strings) === 1 || isset($strings[0])) {
                foreach ($strings[0] as $raw) {
                    $text = substr($raw, 1, -1);
                    $text = str_replace(['\\(', '\\)', '\\\\', '\\n', '\\r'], ['(', ')', '\\', ' ', ' '], $text);
                    if (str_contains($text, "\x00")) {
                        $text = str_replace("\x00", '', $text);
                    }
                    if (preg_match('/[A-Za-z0-9]/', $text) === 1) {
                        $chunks[] = $text;
                    }
                }
            }
        }

        return implode("\n", $chunks);
    }
}
