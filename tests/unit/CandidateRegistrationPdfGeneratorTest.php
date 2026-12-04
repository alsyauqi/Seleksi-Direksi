<?php

use App\Libraries\CandidateRegistrationPdfGenerator;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CandidateRegistrationPdfGeneratorTest extends CIUnitTestCase
{
    public function testGenerateCreatesSinglePagePdf(): void
    {
        $outputPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'test_registration_form.pdf';
        if (is_file($outputPath)) {
            unlink($outputPath);
        }

        (new CandidateRegistrationPdfGenerator())->generate([
            'full_name'    => 'Dr. H. Ahmad Fauzi, M.Si.',
            'birth_place'  => 'Jakarta',
            'birth_date'   => '1975-01-01',
            'gender'       => 'laki-laki',
            'occupation'   => 'Pegawai Swasta',
            'job_title'    => 'Kepala Divisi Teknologi Informasi',
            'education'    => 'S3',
            'major'        => 'Ilmu Komunikasi',
            'npwp'         => '12.345.678.9-012.345',
            'address'      => 'Jl. Medan Merdeka Barat No. 4-5, RT 01/RW 02, Kel. Gambir, Kec. Gambir, Jakarta Pusat 10110',
            'phone'        => '0213840001',
            'mobile_phone' => '081234567890',
            'email'        => 'ahmad.fauzi@example.test',
            'position'     => 'Direktur Sumber Daya Manusia dan Umum',
            'sign_city'    => 'Jakarta',
        ], $outputPath);

        $this->assertFileExists($outputPath);
        $content = (string) file_get_contents($outputPath);
        $this->assertStringStartsWith('%PDF-', $content);
        $this->assertSame(1, preg_match_all('/\/Type\s*\/Page[^s]/', $content));

        unlink($outputPath);
    }
}
