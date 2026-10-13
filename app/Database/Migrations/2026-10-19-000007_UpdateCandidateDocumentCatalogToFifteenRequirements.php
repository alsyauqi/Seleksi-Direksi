<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateCandidateDocumentCatalogToFifteenRequirements extends Migration
{
    public function up()
    {
        $legacyDocumentKeys = [
            0 => 0,
            1 => 2,
            2 => 3,
            3 => 4,
            4 => 5,
            5 => 6,
            8 => 9,
            9 => 12,
            10 => 13,
            11 => 14,
            12 => 8,
        ];

        foreach (array_keys($legacyDocumentKeys) as $legacyKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $legacyKey)
                ->update(['document_key' => $legacyKey + 100]);
        }

        foreach ([6 => 66, 7 => 67] as $oldKey => $archivedKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $oldKey)
                ->update(['document_key' => $archivedKey]);
        }

        foreach ($legacyDocumentKeys as $legacyKey => $newKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $legacyKey + 100)
                ->update(['document_key' => $newKey]);
        }
    }

    public function down()
    {
        $reverseDocumentKeys = [
            0 => 0,
            2 => 1,
            3 => 2,
            4 => 3,
            5 => 4,
            6 => 5,
            8 => 12,
            9 => 8,
            12 => 9,
            13 => 10,
            14 => 11,
        ];

        foreach (array_keys($reverseDocumentKeys) as $newKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $newKey)
                ->update(['document_key' => $newKey + 100]);
        }

        foreach ($reverseDocumentKeys as $newKey => $oldKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $newKey + 100)
                ->update(['document_key' => $oldKey]);
        }

        foreach ([66 => 6, 67 => 7] as $archivedKey => $oldKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $archivedKey)
                ->update(['document_key' => $oldKey]);
        }
    }
}
