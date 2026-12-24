<?php

use App\Controllers\Admin;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AdminCandidateStatusTest extends CIUnitTestCase
{
    public function testCompleteCandidateWithRevisionIsNotUnverified(): void
    {
        $admin = new class extends Admin {
            public function isUnverified(bool $isComplete, int $pendingCount, int $revisionCount): bool
            {
                return $this->isCompleteUnverified($isComplete, $pendingCount, $revisionCount);
            }
        };

        $this->assertTrue($admin->isUnverified(true, 2, 0));
        $this->assertFalse($admin->isUnverified(true, 2, 1));
        $this->assertFalse($admin->isUnverified(true, 0, 0));
        $this->assertFalse($admin->isUnverified(false, 2, 0));
    }
}
