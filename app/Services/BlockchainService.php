<?php

namespace App\Services;

use App\Models\MedicalRecord;

/**
 * Blockchain Medical Records Service
 *
 * Implements a SHA-256 based hash chain for tamper-proof medical records.
 * Each record includes a hash of its content + the previous record's hash,
 * creating an immutable chain. Verification detects any tampering.
 */
class BlockchainService
{
    /**
     * Seal a medical record with blockchain hash
     */
    public function sealRecord(MedicalRecord $record): MedicalRecord
    {
        // Get the previous record hash in chain
        $previousRecord = MedicalRecord::where('patient_id', $record->patient_id)
            ->where('id', '<', $record->id)
            ->orderBy('id', 'desc')
            ->first();

        $previousHash = $previousRecord?->block_hash ?? str_repeat('0', 64); // genesis block

        // Create nonce (timestamp-based)
        $nonce = hash('sha256', $record->id . time() . rand(1000, 9999));

        // Hash the content + previous hash (Merkle-like structure)
        $content = json_encode([
            'id'           => $record->id,
            'patient_id'   => $record->patient_id,
            'doctor_id'    => $record->doctor_id,
            'diagnosis'    => $record->diagnosis,
            'prescription' => $record->prescription,
            'notes'        => $record->notes,
            'created_at'   => $record->created_at,
            'previous_hash'=> $previousHash,
            'nonce'        => $nonce,
        ]);

        $blockHash = hash('sha256', $content);

        $record->update([
            'block_hash'    => $blockHash,
            'previous_hash' => $previousHash,
            'block_nonce'   => $nonce,
            'is_verified'   => true,
        ]);

        return $record->fresh();
    }

    /**
     * Verify entire blockchain chain integrity for a patient
     */
    public function verifyChain(int $patientId): array
    {
        $records = MedicalRecord::where('patient_id', $patientId)
            ->orderBy('id', 'asc')
            ->get();

        $verified   = true;
        $tampered   = [];
        $previousHash = str_repeat('0', 64);

        foreach ($records as $record) {
            if (!$record->block_hash) {
                $tampered[] = ['id' => $record->id, 'issue' => 'Not sealed on blockchain'];
                $verified = false;
                continue;
            }

            // Recompute hash
            $content = json_encode([
                'id'           => $record->id,
                'patient_id'   => $record->patient_id,
                'doctor_id'    => $record->doctor_id,
                'diagnosis'    => $record->diagnosis,
                'prescription' => $record->prescription,
                'notes'        => $record->notes,
                'created_at'   => $record->created_at,
                'previous_hash'=> $previousHash,
                'nonce'        => $record->block_nonce,
            ]);

            $expectedHash = hash('sha256', $content);

            if ($expectedHash !== $record->block_hash) {
                $tampered[] = ['id' => $record->id, 'issue' => 'Hash mismatch — record may be tampered'];
                $verified = false;
            }

            // Check chain linkage
            if ($record->previous_hash !== $previousHash && $record->previous_hash !== null) {
                $tampered[] = ['id' => $record->id, 'issue' => 'Chain broken — previous hash mismatch'];
                $verified = false;
            }

            $previousHash = $record->block_hash;
        }

        return [
            'verified'      => $verified,
            'total_records' => $records->count(),
            'sealed_records'=> $records->whereNotNull('block_hash')->count(),
            'tampered'      => $tampered,
            'chain_length'  => $records->count(),
            'genesis_hash'  => $records->first()?->block_hash ?? 'No records',
            'latest_hash'   => $records->last()?->block_hash ?? 'No records',
        ];
    }

    /**
     * Get a mini block explorer view of the chain
     */
    public function getChain(int $patientId): array
    {
        return MedicalRecord::where('patient_id', $patientId)
            ->orderBy('id', 'asc')
            ->get()
            ->map(fn($r) => [
                'block'         => $r->id,
                'hash'          => $r->block_hash ? substr($r->block_hash, 0, 20).'...' : 'UNSEALED',
                'previous_hash' => $r->previous_hash ? substr($r->previous_hash, 0, 20).'...' : 'GENESIS',
                'diagnosis'     => $r->diagnosis,
                'timestamp'     => $r->created_at,
                'is_valid'      => (bool)$r->is_verified,
            ])
            ->toArray();
    }
}
