<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Patient;
use Illuminate\Support\Facades\Http;

/**
 * IoT Device Simulation Command
 *
 * Simulates wearable device data streams (smartwatches, fitness bands, medical sensors)
 * Sends data at configurable intervals to the device-data API endpoint.
 *
 * Usage:
 *   php artisan iot:simulate                    # simulate all patients, once
 *   php artisan iot:simulate --interval=5       # send every 5 seconds
 *   php artisan iot:simulate --patient=1        # specific patient
 *   php artisan iot:simulate --device=heart_rate # specific device
 *   php artisan iot:simulate --continuous       # run forever (Ctrl+C to stop)
 */
class SimulateIotDevices extends Command
{
    protected $signature = 'iot:simulate
                            {--patient=all : Patient ID or "all"}
                            {--device=all : Device type or "all"}
                            {--interval=0 : Seconds between readings (0 = send once)}
                            {--continuous : Run continuously until stopped}
                            {--rounds=1 : Number of simulation rounds}';

    protected $description = 'Simulate IoT wearable device data (smartwatch, fitness bands, medical sensors)';

    private array $devices = [
        'heart_rate'     => ['min' => 55, 'max' => 105, 'unit' => 'bpm',    'label' => '💓 Heart Rate Monitor'],
        'blood_pressure' => ['type' => 'bp', 'label' => '🩺 Smart BP Cuff'],
        'glucose'        => ['min' => 70, 'max' => 160, 'unit' => 'mg/dL',  'label' => '🩸 CGM Sensor'],
        'spo2'           => ['min' => 94, 'max' => 100, 'unit' => '%',       'label' => '🫁 Pulse Oximeter'],
        'temperature'    => ['min' => 36.0, 'max' => 37.5, 'unit' => '°C',  'label' => '🌡️  Smart Thermometer'],
    ];

    public function handle(): int
    {
        $this->info('');
        $this->info('  ╔══════════════════════════════════════════╗');
        $this->info('  ║  🏥  IoT Device Simulator v2.0           ║');
        $this->info('  ║  Smart Healthcare System — Laravel        ║');
        $this->info('  ╚══════════════════════════════════════════╝');
        $this->info('');

        $patients = $this->getPatients();
        if ($patients->isEmpty()) {
            $this->error('  No patients found. Register a patient first.');
            return Command::FAILURE;
        }

        $this->info("  Found {$patients->count()} patient(s) to simulate");
        $this->info('');

        $interval   = (int)$this->option('interval');
        $rounds     = (int)$this->option('rounds');
        $continuous = $this->option('continuous');
        $round      = 0;

        do {
            $round++;
            if ($continuous || $rounds > 1) {
                $this->info("  📡 Round {$round}" . ($continuous ? ' (continuous)' : " / {$rounds}"));
            }

            foreach ($patients as $patient) {
                $this->simulateForPatient($patient);
            }

            if ($interval > 0 && ($continuous || $round < $rounds)) {
                $this->line("  ⏱  Waiting {$interval}s before next round...");
                sleep($interval);
            }

        } while ($continuous || $round < $rounds);

        $this->info('');
        $this->info('  ✅ Simulation complete!');
        return Command::SUCCESS;
    }

    private function getPatients()
    {
        $patientOpt = $this->option('patient');
        return $patientOpt === 'all'
            ? Patient::with('user')->get()
            : Patient::with('user')->where('id', $patientOpt)->get();
    }

    private function simulateForPatient($patient): void
    {
        $name = $patient->user?->name ?? 'Unknown';
        $this->line("  👤 Simulating vitals for: <info>{$name}</info> (ID: {$patient->id})");

        $deviceOpt = $this->option('device');
        $devicesToSimulate = $deviceOpt === 'all' ? $this->devices : [$deviceOpt => $this->devices[$deviceOpt] ?? null];

        foreach ($devicesToSimulate as $type => $config) {
            if (!$config) continue;
            $value = $this->generateValue($type, $config);
            $this->sendReading($patient->id, $type, $value, $config['label'] ?? $type);
        }

        $this->line('');
    }

    private function generateValue(string $type, array $config): string
    {
        if (isset($config['type']) && $config['type'] === 'bp') {
            $sys = rand(100, 145);
            $dia = rand(65, 92);
            // Occasionally generate abnormal readings for testing alerts
            if (rand(1, 10) === 1) { $sys = rand(145, 165); $dia = rand(90, 100); }
            return "{$sys}/{$dia}";
        }

        $min = $config['min'];
        $max = $config['max'];

        // Occasionally generate abnormal readings (10% chance)
        if (rand(1, 10) === 1) {
            return match($type) {
                'heart_rate'  => (string)rand(121, 140),
                'glucose'     => (string)rand(180, 240),
                'spo2'        => (string)rand(88, 93),
                'temperature' => number_format(rand(385, 400) / 10, 1),
                default       => number_format(rand((int)($min*10), (int)($max*10)) / 10, 1),
            };
        }

        // Normal reading
        if ($min >= 90 && $max <= 100) {
            return number_format($min + (rand(0, ($max-$min)*10) / 10), 1);
        }
        if (is_float($min) || is_float($max)) {
            return number_format($min + (rand(0, (int)(($max - $min) * 10)) / 10), 1);
        }
        return (string)rand((int)$min, (int)$max);
    }

    private function sendReading(int $patientId, string $deviceType, string $value, string $label): void
    {
        try {
            $response = Http::timeout(5)->post(config('app.url') . '/api/device-data', [
                'patient_id' => $patientId,
                'device'     => $deviceType,
                'value'      => $value,
                'time'       => now()->toISOString(),
            ]);

            $status = $response->successful() ? '<fg=green>✓ SENT</>' : '<fg=red>✗ FAIL</>';
            $this->line("    {$label}: <comment>{$value}</comment>  {$status}");

        } catch (\Exception $e) {
            $this->line("    {$label}: <comment>{$value}</comment>  <fg=red>✗ ERROR: {$e->getMessage()}</>");
        }
    }
}
