<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AdminReviewDisplayTest extends CIUnitTestCase
{
    public function testSavedReviewShowsTheNoteAndCollapsesTheReviewForm(): void
    {
        $html = view('admin/dashboard', [
            'candidates' => [[
                'id' => 1,
                'position' => 'Direktur',
                'fullname' => 'Kandidat Uji',
                'email' => 'kandidat@example.test',
                'nik' => '1234567890123456',
                'revision_count' => 1,
                'is_complete' => true,
                'is_complete_unverified' => false,
                'is_complete_suitable' => false,
                'is_complete_unsuitable' => true,
                'progress' => 100,
                'uploaded_count' => 1,
                'document_total' => 1,
                'created_at' => '2026-12-12 10:00:00',
            ], [
                'id' => 2,
                'position' => 'Direktur',
                'fullname' => 'Kandidat Belum Diverifikasi',
                'email' => 'belum@example.test',
                'nik' => '1234567890123457',
                'revision_count' => 0,
                'is_complete' => true,
                'is_complete_unverified' => true,
                'is_complete_suitable' => false,
                'is_complete_unsuitable' => false,
                'progress' => 100,
                'uploaded_count' => 1,
                'document_total' => 1,
                'created_at' => '2026-12-12 11:00:00',
            ]],
            'selected' => [
                'id' => 1,
                'position' => 'Direktur',
                'fullname' => 'Kandidat Uji',
                'email' => 'kandidat@example.test',
                'uploaded_count' => 1,
            ],
            'selectedDocuments' => [[
                'id' => 6,
                'display_number' => 1,
                'name' => 'Surat Keterangan',
                'group' => 'personal',
                'uploaded' => true,
                'filename' => 'surat.pdf',
                'uploaded_at' => '2026-12-12 10:00:00',
                'review_status' => 'revision',
                'review_note' => 'Dokumen yang dilampirkan belum sesuai.',
                'view_url' => '/admin/view-upload/1/6',
            ]],
            'drhData' => [],
            'documentTotal' => 1,
            'filters' => [
                'status' => 'complete_revision',
                'search' => 'Kandidat',
                'position' => 'Direktur',
            ],
            'totals' => [
                'candidates' => 1,
                'complete_candidates' => 0,
                'complete_unverified_candidates' => 0,
            ],
        ]);

        $this->assertStringContainsString('id="review-document-6"', $html);
        $this->assertMatchesRegularExpression('/<form[^>]*class="admin-review-form" hidden>/', $html);
        $this->assertStringContainsString('Ubah hasil review', $html);
        $this->assertStringContainsString('Dokumen yang dilampirkan belum sesuai.', $html);
        $this->assertStringContainsString('Terdaftar 12/12/2026 10:00', $html);
        $this->assertStringContainsString('filter_status" value="complete_revision"', $html);
        $this->assertStringContainsString('value="complete_unverified"', $html);
        $this->assertStringContainsString('data-candidate-status="complete complete_unverified"', $html);
        $this->assertStringContainsString('Lengkap sesuai', $html);
    }
}
