<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeviceDataLog extends Model
{
    protected $fillable = [
        'patient_id', 'device_id', 'value', 'recorded_at'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }
}
