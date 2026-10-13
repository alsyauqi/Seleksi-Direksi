<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RefreshCandidateRequiredDocuments extends Migration
{
    public function up()
    {
        $legacyDocumentKeys = [
            0 => 0,
            1 => 20,
            2 => 5,
            3 => 4,
            4 => 21,
            5 => 2,
            6 => 3,
            7 => 12,
            8 => 22,
            9 => 23,
            10 => 24,
            11 => 9,
            12 => 8,
        ];

        foreach (array_keys($legacyDocumentKeys) as $legacyKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $legacyKey)
                ->update(['document_key' => $legacyKey + 100]);
        }

        foreach ($legacyDocumentKeys as $legacyKey => $newKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $legacyKey + 100)
                ->update(['document_key' => $newKey]);
        }
    }

    public function down()
    {
        $documentKeys = [
            0 => 0,
            20 => 1,
            5 => 2,
            4 => 3,
            21 => 4,
            2 => 5,
            3 => 6,
            12 => 7,
            22 => 8,
            23 => 9,
            24 => 10,
            9 => 11,
            8 => 12,
        ];

        foreach (array_keys($documentKeys) as $currentKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $currentKey)
                ->update(['document_key' => $currentKey + 100]);
        }

        foreach ($documentKeys as $currentKey => $legacyKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $currentKey + 100)
                ->update(['document_key' => $legacyKey]);
        }
    }
}
