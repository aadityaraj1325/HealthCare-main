<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiskPrediction extends Model
{
    protected $fillable = [
        'patient_id', 'risk_type', 'risk_level', 'risk_score',
        'contributing_factors', 'vital_snapshot', 'recommendation', 'is_acknowledged'
    ];

    protected $casts = [
        'contributing_factors' => 'array',
        'vital_snapshot'       => 'array',
        'is_acknowledged'      => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
