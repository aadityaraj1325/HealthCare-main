<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\BlockchainService;

class MedicalRecord extends Model
{
    protected $fillable = [
        'patient_id', 'doctor_id', 'diagnosis', 'prescription', 'notes',
        'block_hash', 'previous_hash', 'block_nonce', 'is_verified'
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Auto-seal record on blockchain after creation
     */
    protected static function booted(): void
    {
        static::created(function (MedicalRecord $record) {
            app(BlockchainService::class)->sealRecord($record);
        });
    }

    public function getBlockStatusAttribute(): string
    {
        if (!$this->block_hash) return 'unsealed';
        if (!$this->is_verified) return 'pending';
        return 'verified';
    }

    public function getShortHashAttribute(): string
    {
        return $this->block_hash ? substr($this->block_hash, 0, 16).'...' : 'N/A';
    }
}
