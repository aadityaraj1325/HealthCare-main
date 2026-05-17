<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    protected $fillable = [
        'patient_id', 'type', 'message', 'is_read'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
