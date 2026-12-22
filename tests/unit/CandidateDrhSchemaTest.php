<?php

use App\Controllers\Candidate;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CandidateDrhSchemaTest extends CIUnitTestCase
{
    public function testSpouseFieldsAreOptionalForUnmarriedOrWidowedCandidates(): void
    {
        $candidate = new class extends Candidate {
            public function spouseSection(string $maritalStatus): array
            {
                return $this->drhSchema(
                    false,
                    $this->isSpouseOptionalStatus($maritalStatus)
                )['spouse'];
            }
        };

        $this->assertTrue($candidate->spouseSection('Belum Kawin')['optional']);
        $this->assertTrue($candidate->spouseSection('Janda')['optional']);
        $this->assertTrue($candidate->spouseSection('Duda')['optional']);
        $this->assertTrue($candidate->spouseSection(' jAnDa ')['optional']);
        $this->assertFalse($candidate->spouseSection('Kawin')['optional']);
    }
}
