<?php

namespace App\Jobs;

use App\Models\Device;
use App\Models\DeviceDataLog;
use App\Models\Alert;
use App\Models\Patient;
use App\Events\VitalRecorded;
use App\Events\AlertTriggered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Queue Job: Process Device Data
 *
 * Offloads IoT device data processing to a queue for scalability.
 * Handles: data logging, vital broadcasting, intelligent alert checks.
 */
class ProcessDeviceData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;

    private int    $patientId;
    private string $deviceType;
    private string $value;
    private string $time;

    public function __construct(int $patientId, string $deviceType, string $value, string $time)
    {
        $this->patientId  = $patientId;
        $this->deviceType = $deviceType;
        $this->value      = $value;
        $this->time       = $time;
    }

    public function handle(): void
    {
        // Find or create device
        $device = Device::firstOrCreate(
            ['type' => $this->deviceType],
            [
                'name'   => ucfirst(str_replace('_', ' ', $this->deviceType)),
                'status' => 'active'
            ]
        );

        // Store in DB
        $log = DeviceDataLog::create([
            'patient_id'  => $this->patientId,
            'device_id'   => $device->id,
            'value'       => $this->value,
            'recorded_at' => \Carbon\Carbon::parse($this->time)->toDateTimeString(),
        ]);

        $log->load('patient.user', 'device');
        $patient = Patient::with('user')->find($this->patientId);

        // Broadcast vital via WebSocket
        broadcast(new VitalRecorded([
            'id'           => $log->id,
            'patient_id'   => $this->patientId,
            'patient_name' => $patient?->user?->name ?? 'Unknown',
            'device_name'  => $device->name,
            'device_type'  => $device->type,
            'value'        => $this->value,
            'recorded_at'  => $this->time,
        ]));

        // Intelligent alert check
        $this->runIntelligentAlerts($patient);
    }

    private function runIntelligentAlerts(Patient $patient): void
    {
        // Get recent vitals (last 5 per device)
        $recentVitals = DeviceDataLog::with('device')
            ->where('patient_id', $this->patientId)
            ->orderBy('recorded_at', 'desc')
            ->take(20)
            ->get()
            ->groupBy(fn($l) => $l->device->type);

        $alerts = [];

        // Rule 1: High BP + High HR = Cardiac Emergency
        if (isset($recentVitals['blood_pressure']) && isset($recentVitals['heart_rate'])) {
            $bp  = $recentVitals['blood_pressure']->first()?->value ?? '';
            $hr  = (int)($recentVitals['heart_rate']->first()?->value ?? 0);
            $sys = (int)explode('/', $bp)[0];

            if ($sys > 140 && $hr > 100) {
                $alerts[] = [
                    'type'    => 'combination',
                    'message' => "🚨 CARDIAC EMERGENCY: High BP ({$bp} mmHg) + Elevated HR ({$hr} bpm) detected simultaneously.",
                    'severity'=> 'critical',
                ];
            }
        }

        // Rule 2: Low SpO2 + High Temp = Respiratory Emergency
        if (isset($recentVitals['spo2']) && isset($recentVitals['temperature'])) {
            $spo2 = (float)($recentVitals['spo2']->first()?->value ?? 100);
            $temp = (float)($recentVitals['temperature']->first()?->value ?? 37);

            if ($spo2 < 92 && $temp > 38.5) {
                $alerts[] = [
                    'type'    => 'combination',
                    'message' => "🚨 RESPIRATORY ALERT: Low SpO₂ ({$spo2}%) + Fever ({$temp}°C) — possible infection/pneumonia.",
                    'severity'=> 'critical',
                ];
            }
        }

        // Rule 3: High Glucose + High HR = Diabetic Emergency
        if (isset($recentVitals['glucose']) && isset($recentVitals['heart_rate'])) {
            $glucose = (float)($recentVitals['glucose']->first()?->value ?? 100);
            $hr      = (int)($recentVitals['heart_rate']->first()?->value ?? 70);

            if ($glucose > 200 && $hr > 100) {
                $alerts[] = [
                    'type'    => 'combination',
                    'message' => "🚨 DIABETIC ALERT: High glucose ({$glucose} mg/dL) + Elevated HR ({$hr} bpm) — possible DKA.",
                    'severity'=> 'critical',
                ];
            }
        }

        // Single vital threshold alerts
        $thresholds = [
            'heart_rate'     => ['field' => 'value', 'high' => 120, 'low' => 45, 'unit' => 'bpm'],
            'glucose'        => ['field' => 'value', 'high' => 250, 'low' => 55, 'unit' => 'mg/dL'],
            'spo2'           => ['field' => 'value', 'high' => null,'low' => 88, 'unit' => '%'],
            'temperature'    => ['field' => 'value', 'high' => 40,  'low' => 34, 'unit' => '°C'],
        ];

        foreach ($thresholds as $type => $cfg) {
            if (!isset($recentVitals[$type])) continue;
            $val = (float)($recentVitals[$type]->first()?->value ?? 0);
            if ($cfg['high'] && $val > $cfg['high']) {
                $alerts[] = [
                    'type'    => $type,
                    'message' => "High {$type} detected: {$val} {$cfg['unit']} (threshold: {$cfg['high']})",
                    'severity'=> 'warning',
                ];
            }
            if ($cfg['low'] && $val < $cfg['low']) {
                $alerts[] = [
                    'type'    => $type,
                    'message' => "Critical low {$type}: {$val} {$cfg['unit']} (threshold: {$cfg['low']})",
                    'severity'=> 'critical',
                ];
            }
        }

        // Broadcast and store each alert
        foreach ($alerts as $alertData) {
            $alert = Alert::create([
                'patient_id' => $this->patientId,
                'type'       => $alertData['type'],
                'message'    => $alertData['message'],
                'is_read'    => false,
            ]);

            broadcast(new AlertTriggered([
                'id'           => $alert->id,
                'patient_id'   => $this->patientId,
                'patient_name' => $patient?->user?->name ?? 'Unknown',
                'type'         => $alertData['type'],
                'severity'     => $alertData['severity'],
                'message'      => $alertData['message'],
                'created_at'   => $alert->created_at->toDateTimeString(),
            ]));
        }
    }
}
