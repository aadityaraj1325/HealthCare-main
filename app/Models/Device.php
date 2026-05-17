<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'name', 'type', 'status'
    ];

    public function deviceDataLogs()
    {
        return $this->hasMany(DeviceDataLog::class);
    }
}
