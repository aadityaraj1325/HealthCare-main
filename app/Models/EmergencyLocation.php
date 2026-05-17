<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmergencyLocation extends Model
{
    protected $fillable = [
        'patient_id', 'latitude', 'longitude', 'address', 'status', 'notes', 'severity'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
