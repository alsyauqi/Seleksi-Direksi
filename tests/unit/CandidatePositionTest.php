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
            'Direktur SDM dan Umum',
            'Direktur LPU',
            'Direktur TMB',
            'Direktur PP',
        ], CandidatePosition::all());

        $this->assertTrue(CandidatePosition::isValid('Direktur Utama'));
        $this->assertFalse(CandidatePosition::isValid('Direktur Administrasi'));
        $this->assertTrue(CandidatePosition::requiresNip('Direktur Keuangan'));
        $this->assertTrue(CandidatePosition::requiresNip('Direktur SDM dan Umum'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur Utama'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur LPU'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur TMB'));
        $this->assertFalse(CandidatePosition::requiresNip('Direktur PP'));
    }
}
