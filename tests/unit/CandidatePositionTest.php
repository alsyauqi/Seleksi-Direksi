<?php

use App\Libraries\CandidatePosition;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CandidatePositionTest extends CIUnitTestCase
{
    public function testAvailablePositionsAndNipRequirements(): void
    {
        $this->assertSame([
            'Direktur Utama',
            'Direktur Keuangan',
            'Direktur Sumber Daya Manusia dan Umum',
            'Direktur Layanan dan Pengembangan Usaha',
            'Direktur Teknologi dan Media Baru',
            'Direktur Program dan Produksi',
        ], CandidatePosition::all());

        $this->assertTrue(CandidatePosition::isValid('Direktur Utama'));
        $this->assertFalse(CandidatePosition::isValid('Direktur Administrasi'));
        $this->assertTrue(CandidatePosition::requiresNip('Direktur Keuangan'));
        $this->assertTrue(CandidatePosition::requiresNip('Direktur Sumber Daya Manusia dan Umum'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur Utama'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur Layanan dan Pengembangan Usaha'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur Teknologi dan Media Baru'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur Program dan Produksi'));
    }
}
