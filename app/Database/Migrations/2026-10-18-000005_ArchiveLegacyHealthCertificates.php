<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ArchiveLegacyHealthCertificates extends Migration
{
    public function up()
    {
        $legacyDocumentKeys = [
            4 => 21,
            21 => 22,
            22 => 23,
            23 => 24,
            24 => 25,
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
            21 => 4,
            22 => 21,
            23 => 22,
            24 => 23,
            25 => 24,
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
