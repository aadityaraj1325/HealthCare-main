<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Patient;

class SimulateIoTData extends Command
{
    protected $signature = 'iot:simulate {--interval=3 : Seconds between each data point}';
    protected $description = 'Simulate Biomedical IoT Device data streaming to the API (heart rate, BP, glucose)';

    public function handle()
    {
        $patient = Patient::first();

        if (!$patient) {
            $this->error("No patient found to simulate data for. Please run migrations and seeders.");
            return;
        }

        $this->info("🚑 Starting IoT Device Simulation for Patient ID: {$patient->id}");
        $this->info("📡 Data will be sent every {$this->option('interval')} seconds");
        $this->info("Press Ctrl+C to stop.\n");

        $interval = (int) $this->option('interval');
        $types = ['heart_rate', 'blood_pressure', 'glucose'];

        while (true) {
            $deviceType = $types[array_rand($types)];
            $value = $this->generateRandomValue($deviceType);

            // Send POST request
            $url = 'http://127.0.0.1:8000/api/device-data';
            
            try {
                $response = Http::post($url, [
                    'patient_id' => $patient->id,
                    'device' => $deviceType,
                    'value' => $value,
                    'time' => now()->toDateTimeString()
                ]);

                if ($response->successful()) {
                    $emoji = match($deviceType) {
                        'heart_rate' => '💓',
                        'blood_pressure' => '🫀',
                        'glucose' => '🩸',
                        default => '📊'
                    };
                    $this->info("{$emoji} [" . now()->toTimeString() . "] {$deviceType} = {$value}");
                } else {
                    $this->error("❌ Failed: " . $response->body());
                }
            } catch (\Exception $e) {
                $this->error("❌ Connection error. Make sure `php artisan serve` is running.");
                $this->error("   URL: {$url}");
            }

            sleep($interval);
        }
    }

    private function generateRandomValue($type)
    {
        // Generate values that occasionally cross thresholds to trigger smart alerts
        if ($type === 'heart_rate') {
            return rand(40, 135); // <50 or >120 triggers alert
        } elseif ($type === 'blood_pressure') {
            $systolic = rand(100, 155); // >140 triggers alert
            $diastolic = rand(60, 100); // >90 triggers alert
            return "{$systolic}/{$diastolic}";
        } elseif ($type === 'glucose') {
            return rand(55, 210); // <70 or >180 triggers alert
        }
        return 0;
    }
}
