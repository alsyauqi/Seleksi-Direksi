<?php

use App\Controllers\Candidate;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CandidateDrhSchemaTest extends CIUnitTestCase
{
    public function testSpouseFieldsAreOptionalForUnmarriedCandidates(): void
    {
        $candidate = new class extends Candidate {
            public function spouseSection(string $maritalStatus): array
            {
                return $this->drhSchema(
                    false,
                    $this->isUnmarriedStatus($maritalStatus)
                )['spouse'];
            }
        };

        $this->assertTrue($candidate->spouseSection('Belum Kawin')['optional']);
        $this->assertFalse($candidate->spouseSection('Kawin')['optional']);
    }
}
