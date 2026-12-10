<?php

use App\Controllers\Admin;
use App\Controllers\Candidate;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\Mock\MockEmail;
use Config\Email as EmailConfig;
use Config\Services;

/**
 * @internal
 */
final class EmailNotificationTest extends CIUnitTestCase
{
    protected function tearDown(): void
    {
        Services::reset(true);
        session()->destroy();
        parent::tearDown();
    }

    public function testEmailConfigDefaultsToRriSmtp(): void
    {
        $config = new EmailConfig();

        $this->assertSame('smtp', $config->protocol);
        $this->assertSame('mail.rri.go.id', $config->SMTPHost);
        $this->assertSame(587, $config->SMTPPort);
        $this->assertSame('tls', $config->SMTPCrypto);
    }

    public function testCandidateUploadThankYouEmailBuildsFullSubmittedSummary(): void
    {
        $mockEmail = new MockEmail(new EmailConfig());
        $mockEmail->returnValue = true;
        Services::injectMock('email', $mockEmail);

        session()->set([
            'user_id' => 1,
            'role' => 'candidate',
            'fullname' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]);

        $controller = new Candidate();
        $method = new ReflectionMethod(Candidate::class, 'sendUploadThankYouEmail');
        $method->setAccessible(true);

        $uploadedFiles = [
            ['name' => 'Kartu Tanda Penduduk (KTP)', 'original_name' => 'ktp_budi.pdf'],
        ];
        $allDocuments = [
            [
                'display_number' => 1,
                'name' => 'Kartu Tanda Penduduk (KTP)',
                'uploaded' => true,
                'original_name' => 'ktp_budi.pdf',
                'review_status' => 'revision',
                'review_note' => 'Scan buram, harap unggah ulang.',
            ],
            [
                'display_number' => 2,
                'name' => 'Nomor Pokok Wajib Pajak (NPWP)',
                'uploaded' => false,
                'original_name' => null,
                'review_status' => 'not_uploaded',
            ],
        ];

        $result = $method->invoke($controller, $uploadedFiles, $allDocuments);

        $this->assertTrue($result);
        $this->assertSame('budi@example.com', $mockEmail->archive['recipients'][0] ?? null);
        $this->assertStringContainsString('Konfirmasi Dokumen Seleksi LPP RRI', (string) ($mockEmail->archive['subject'] ?? ''));
        $body = (string) ($mockEmail->archive['body'] ?? '');
        $this->assertStringContainsString('Yth. Budi Santoso,', $body);
        $this->assertStringContainsString('ktp_budi.pdf', $body);
        $this->assertStringContainsString('1 dari 2 dokumen', $body);
        $this->assertStringContainsString('[Berkas telah diunggah]', $body);
        $this->assertStringNotContainsString('Tidak lengkap', $body);
        $this->assertStringNotContainsString('Menunggu review', $body);
        $this->assertStringNotContainsString('Scan buram', $body);
        $this->assertStringContainsString('2. Nomor Pokok Wajib Pajak (NPWP)', $body);
    }

    public function testAdminRevisionDoesNotEmailCandidate(): void
    {
        $mockEmail = new MockEmail(new EmailConfig());
        $mockEmail->returnValue = true;
        Services::injectMock('email', $mockEmail);

        $controller = new Admin();
        $method = new ReflectionMethod(Admin::class, 'sendReviewStatusEmail');
        $method->setAccessible(true);

        $result = $method->invoke(
            $controller,
            ['fullname' => 'Budi Santoso', 'email' => 'budi@example.com'],
            'Kartu Tanda Penduduk (KTP)',
            'revision'
        );

        $this->assertFalse($result);
        $this->assertNull($mockEmail->archive);
    }

    public function testAdminApprovedEmailNotifiesCandidate(): void
    {
        $mockEmail = new MockEmail(new EmailConfig());
        $mockEmail->returnValue = true;
        Services::injectMock('email', $mockEmail);

        $controller = new Admin();
        $method = new ReflectionMethod(Admin::class, 'sendReviewStatusEmail');
        $method->setAccessible(true);

        $result = $method->invoke(
            $controller,
            ['fullname' => 'Budi Santoso', 'email' => 'budi@example.com'],
            'Kartu Tanda Penduduk (KTP)',
            'approved'
        );

        $this->assertTrue($result);
        $this->assertSame('budi@example.com', $mockEmail->archive['recipients'][0] ?? null);
        $this->assertSame('Konfirmasi dokumen seleksi LPP RRI', $mockEmail->archive['subject'] ?? null);
        $body = (string) ($mockEmail->archive['body'] ?? '');
        $this->assertStringContainsString('Kartu Tanda Penduduk (KTP)', $body);
        $this->assertStringContainsString('telah tercatat dalam berkas pendaftaran', $body);
        $this->assertStringNotContainsString('Berkas telah dilengkapi', $body);
    }
}
