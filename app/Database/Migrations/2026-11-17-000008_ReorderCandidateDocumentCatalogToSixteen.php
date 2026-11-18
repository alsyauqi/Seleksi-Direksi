<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Reorders the candidate document catalog from 15 to 16 items,
 * reflecting the new official document requirements order:
 *
 *  0  KTP
 *  1  NPWP              (was 2)
 *  2  Kartu Keluarga    (was 1)
 *  3  Pas foto
 *  4  Ijazah
 *  5  Surat Sehat
 *  6  SKCK
 *  7  Surat CTLN PNS    (was 10)
 *  8  SK Pangkat Terakhir (new, position-specific)
 *  9  SK Jabatan Terakhir (new, position-specific)
 * 10  Surat Penuh Waktu  (was 9)
 * 11  Surat Media Massa
 * 12  Surat Parpol
 * 13  Pakta Integritas
 * 14  Surat Keabsahan Dokumen
 * 15  Form DRH           (was 8)
 *
 * Form Pendaftaran (was 7) is archived to key 66 — it is no longer
 * part of the active document catalog.
 */
class ReorderCandidateDocumentCatalogToSixteen extends Migration
{
    /**
     * Map: current document_key => new document_key.
     * Keys 0, 3, 4, 5, 6, 11, 12, 13, 14 are unchanged.
     */
    private const KEY_MAP = [
        1  => 2,   // Kartu Keluarga: slot 1 → 2
        2  => 1,   // NPWP:           slot 2 → 1
        7  => 66,  // Form Pendaftaran: archived (removed from active catalog)
        8  => 15,  // DRH:            slot 8  → 15
        9  => 10,  // Penuh Waktu:    slot 9  → 10
        10 => 7,   // CTLN PNS:       slot 10 → 7
    ];

    public function up(): void
    {
        // Phase 1: move every affected row out of the way (add 100) to avoid collisions.
        foreach (array_keys(self::KEY_MAP) as $currentKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $currentKey)
                ->update(['document_key' => $currentKey + 100]);
        }

        // Phase 2: land each row on its new key.
        foreach (self::KEY_MAP as $currentKey => $newKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $currentKey + 100)
                ->update(['document_key' => $newKey]);
        }
    }

    public function down(): void
    {
        $reverseMap = array_flip(self::KEY_MAP);
        // Unarchive Form Pendaftaran (66 → 7) so the reverse is complete.
        // $reverseMap already contains 66 => 7 from the flip.

        // Phase 1: move every affected row out of the way.
        foreach (array_keys($reverseMap) as $newKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $newKey)
                ->update(['document_key' => $newKey + 100]);
        }

        // Phase 2: restore original keys.
        foreach ($reverseMap as $newKey => $originalKey) {
            $this->db->table('candidate_documents')
                ->where('document_key', $newKey + 100)
                ->update(['document_key' => $originalKey]);
        }
    }
}
