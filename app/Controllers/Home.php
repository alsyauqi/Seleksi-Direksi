<?php

namespace App\Controllers;

use App\Libraries\CandidateDocumentCatalog;

class Home extends BaseController
{
    public function index(): string
    {
        $db = db_connect();
        $users = $db
            ->table('portal_users')
            ->where('role', 'candidate')
            ->get()->getResultArray();
        $occupations = $this->candidateOccupations(array_map(
            static fn (array $user): int => (int) $user['id'],
            $users
        ));
        $documents = $db->table('candidate_documents')->get()->getResultArray();
        $documentsByCandidate = [];
        foreach ($documents as $document) {
            $documentsByCandidate[(int) $document['candidate_id']][(int) $document['document_key']] = $document;
        }

        $completeCandidateCount = 0;
        foreach ($users as $user) {
            $catalog = CandidateDocumentCatalog::forPosition(
                (string) ($user['applied_position'] ?? ''),
                $occupations[(int) $user['id']] ?? ''
            );
            $applicableKeys = array_fill_keys(array_keys($catalog), true);
            $candidateDocuments = array_intersect_key(
                $documentsByCandidate[(int) $user['id']] ?? [],
                $applicableKeys
            );
            $revisions = count(array_filter(
                $candidateDocuments,
                static fn ($document) => $document['review_status'] === 'revision'
            ));

            if (count($candidateDocuments) === count($catalog) && $revisions === 0) {
                $completeCandidateCount++;
            }
        }

        return view('landing', [
            'totals' => [
                'candidates' => count($users),
                'complete_candidates' => $completeCandidateCount,
            ],
        ]);
    }
}
