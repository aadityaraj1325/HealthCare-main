<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlertThreshold extends Model
{
    protected $fillable = [
        'device_type', 'unit', 'normal_min', 'normal_max',
        'warning_min', 'warning_max', 'critical_min', 'critical_max',
        'severity', 'combination_rule', 'description', 'is_active'
    ];

    public static function defaults(): array
    {
        return [
            ['device_type' => 'heart_rate',     'unit' => 'bpm',   'normal_min' => 60,   'normal_max' => 100,  'warning_min' => 50,   'warning_max' => 120,  'critical_min' => 40,  'critical_max' => 150, 'description' => 'Heart rate thresholds'],
            ['device_type' => 'glucose',         'unit' => 'mg/dL', 'normal_min' => 70,   'normal_max' => 140,  'warning_min' => 55,   'warning_max' => 180,  'critical_min' => 40,  'critical_max' => 250, 'description' => 'Blood glucose thresholds'],
            ['device_type' => 'spo2',            'unit' => '%',     'normal_min' => 95,   'normal_max' => 100,  'warning_min' => 90,   'warning_max' => null, 'critical_min' => 85,  'critical_max' => null,'description' => 'SpO2 thresholds'],
            ['device_type' => 'temperature',     'unit' => '°C',   'normal_min' => 36.1, 'normal_max' => 37.2, 'warning_min' => 35,   'warning_max' => 38.5, 'critical_min' => 34,  'critical_max' => 40,  'description' => 'Body temperature thresholds'],
        ];
    }
}
