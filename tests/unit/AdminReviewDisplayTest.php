<?php

use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AdminReviewDisplayTest extends CIUnitTestCase
{
    public function testSavedReviewShowsTheNoteAndCollapsesTheReviewForm(): void
    {
        session()->setFlashdata('saved_review_target', '1:6');

        $html = view('admin/dashboard', [
            'candidates' => [[
                'id' => 1,
                'position' => 'Direktur',
                'fullname' => 'Kandidat Uji',
                'email' => 'kandidat@example.test',
                'nik' => '1234567890123456',
                'revision_count' => 1,
                'is_complete' => false,
                'progress' => 100,
                'uploaded_count' => 1,
                'document_total' => 1,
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
            'totals' => [
                'candidates' => 1,
                'uploaded' => 1,
                'complete_candidates' => 0,
            ],
        ]);

        $this->assertStringContainsString('id="review-document-6"', $html);
        $this->assertMatchesRegularExpression('/<form[^>]*class="admin-review-form" hidden>/', $html);
        $this->assertStringContainsString('Ubah hasil review', $html);
        $this->assertStringContainsString('Dokumen yang dilampirkan belum sesuai.', $html);
    }
}
