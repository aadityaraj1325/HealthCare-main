<?php

namespace App\Services;

use App\Models\Patient;
use App\Models\DeviceDataLog;
use App\Models\RiskPrediction;

/**
 * AI Health Risk Prediction Engine
 *
 * Analyzes patient vitals history using a rule-based scoring system
 * to predict risk for heart disease, diabetes, hypertension, and respiratory issues.
 * Mimics a simplified Logistic Regression output without external ML dependency.
 */
class HealthRiskEngine
{
    private array $vitals = [];

    public function analyze(Patient $patient): array
    {
        // Load last 30 vitals per device type
        $logs = DeviceDataLog::with('device')
            ->where('patient_id', $patient->id)
            ->orderBy('recorded_at', 'desc')
            ->take(60)
            ->get();

        // Group by device type
        $this->vitals = $logs->groupBy(fn($l) => $l->device->type ?? 'unknown')->toArray();

        $predictions = [];

        $heartRisk       = $this->predictHeartDisease();
        $diabetesRisk    = $this->predictDiabetes();
        $hypertensionRisk = $this->predictHypertension();
        $respiratoryRisk  = $this->predictRespiratory();

        // Save predictions to DB
        foreach (compact('heartRisk', 'diabetesRisk', 'hypertensionRisk', 'respiratoryRisk') as $name => $result) {
            $types = [
                'heartRisk'       => 'heart_disease',
                'diabetesRisk'    => 'diabetes',
                'hypertensionRisk'=> 'hypertension',
                'respiratoryRisk' => 'respiratory',
            ];

            RiskPrediction::updateOrCreate(
                ['patient_id' => $patient->id, 'risk_type' => $types[$name]],
                [
                    'risk_level'           => $result['level'],
                    'risk_score'           => $result['score'],
                    'contributing_factors' => $result['factors'],
                    'vital_snapshot'       => $result['snapshot'],
                    'recommendation'       => $result['recommendation'],
                    'is_acknowledged'      => false,
                ]
            );

            $predictions[] = array_merge(['type' => $types[$name], 'name' => ucwords(str_replace('_', ' ', $types[$name]))], $result);
        }

        return $predictions;
    }

    private function getVitalValues(string $type): array
    {
        if (!isset($this->vitals[$type])) return [];
        return array_column($this->vitals[$type], 'value');
    }

    private function predictHeartDisease(): array
    {
        $score   = 0;
        $factors = [];
        $snapshot = [];

        $hrValues = $this->getVitalValues('heart_rate');
        if (!empty($hrValues)) {
            $nums    = array_map('intval', $hrValues);
            $avg     = array_sum($nums) / count($nums);
            $max     = max($nums);
            $min     = min($nums);
            $snapshot['heart_rate'] = ['avg' => round($avg,1), 'max' => $max, 'min' => $min, 'count' => count($nums)];

            if ($avg > 100) { $score += 25; $factors[] = "Persistently elevated HR (avg {$avg} bpm)"; }
            if ($max > 130) { $score += 20; $factors[] = "Extreme HR spike detected ({$max} bpm)"; }
            if ($min < 45)  { $score += 15; $factors[] = "Bradycardia episodes (min {$min} bpm)"; }

            // Heart rate variability (high variance = risk)
            $mean = $avg;
            $variance = array_sum(array_map(fn($v) => pow($v - $mean, 2), $nums)) / count($nums);
            if ($variance > 500) { $score += 10; $factors[] = "High HR variability (σ² = ".round($variance,1).")"; }

            // Trend analysis
            $recent = array_slice($nums, 0, min(5, count($nums)));
            $older  = array_slice($nums, 5, 5);
            if (!empty($older) && array_sum($recent)/count($recent) > array_sum($older)/count($older) + 10) {
                $score += 10; $factors[] = "Upward HR trend over recent readings";
            }
        }

        $bpValues = $this->getVitalValues('blood_pressure');
        if (!empty($bpValues)) {
            foreach ($bpValues as $bp) {
                $p = explode('/', (string)$bp);
                if (count($p) === 2) {
                    $sys = (int)$p[0]; $dia = (int)$p[1];
                    $snapshot['blood_pressure'] = ['systolic' => $sys, 'diastolic' => $dia];
                    if ($sys > 140) { $score += 20; $factors[] = "Stage 2 hypertension ({$sys}/{$dia} mmHg)"; break; }
                    if ($sys > 130) { $score += 10; $factors[] = "Elevated BP ({$sys}/{$dia} mmHg)"; break; }
                }
            }
        }

        return $this->buildResult($score, $factors, $snapshot, 'heart_disease');
    }

    private function predictDiabetes(): array
    {
        $score   = 0;
        $factors = [];
        $snapshot = [];

        $glValues = $this->getVitalValues('glucose');
        if (!empty($glValues)) {
            $nums = array_map('floatval', $glValues);
            $avg  = array_sum($nums) / count($nums);
            $max  = max($nums);
            $min  = min($nums);
            $snapshot['glucose'] = ['avg' => round($avg,1), 'max' => $max, 'min' => $min, 'readings' => count($nums)];

            if ($avg > 180)  { $score += 35; $factors[] = "Chronically high glucose (avg {$avg} mg/dL)"; }
            elseif ($avg > 140) { $score += 20; $factors[] = "Pre-diabetic glucose range (avg {$avg} mg/dL)"; }
            if ($max > 250)  { $score += 25; $factors[] = "Dangerous glucose spike ({$max} mg/dL)"; }
            if ($min < 60)   { $score += 20; $factors[] = "Hypoglycemia episodes (min {$min} mg/dL)"; }

            // Glucose variability
            $variance = array_sum(array_map(fn($v) => pow($v - $avg, 2), $nums)) / count($nums);
            if ($variance > 1000) { $score += 10; $factors[] = "High glucose variability (glycemic instability)"; }
        } else {
            $score += 5; // No data = slight unknown risk
        }

        $hrValues = $this->getVitalValues('heart_rate');
        if (!empty($glValues) && !empty($hrValues)) {
            $avgHr = array_sum(array_map('intval', $hrValues)) / count($hrValues);
            $avgGl = array_sum(array_map('floatval', $glValues)) / count($glValues);
            if ($avgGl > 150 && $avgHr > 90) {
                $score += 15; $factors[] = "Combined high glucose + elevated HR (metabolic stress pattern)";
            }
        }

        return $this->buildResult($score, $factors, $snapshot, 'diabetes');
    }

    private function predictHypertension(): array
    {
        $score   = 0;
        $factors = [];
        $snapshot = [];

        $bpValues = $this->getVitalValues('blood_pressure');
        if (!empty($bpValues)) {
            $systolicReadings  = [];
            $diastolicReadings = [];
            foreach ($bpValues as $bp) {
                $p = explode('/', (string)$bp);
                if (count($p) === 2) {
                    $systolicReadings[]  = (int)$p[0];
                    $diastolicReadings[] = (int)$p[1];
                }
            }
            if (!empty($systolicReadings)) {
                $avgSys = round(array_sum($systolicReadings) / count($systolicReadings), 1);
                $avgDia = round(array_sum($diastolicReadings) / count($diastolicReadings), 1);
                $snapshot['blood_pressure'] = ['avg_systolic' => $avgSys, 'avg_diastolic' => $avgDia, 'readings' => count($systolicReadings)];

                if ($avgSys >= 180) { $score += 50; $factors[] = "Hypertensive crisis (avg systolic {$avgSys})"; }
                elseif ($avgSys >= 140) { $score += 35; $factors[] = "Stage 2 hypertension (avg systolic {$avgSys})"; }
                elseif ($avgSys >= 130) { $score += 20; $factors[] = "Stage 1 hypertension (avg systolic {$avgSys})"; }
                elseif ($avgSys >= 120) { $score += 10; $factors[] = "Elevated BP (avg systolic {$avgSys})"; }

                if ($avgDia >= 120) { $score += 20; $factors[] = "Isolated diastolic hypertension ({$avgDia})"; }
                elseif ($avgDia >= 90) { $score += 15; $factors[] = "Elevated diastolic pressure ({$avgDia})"; }

                // Pulse pressure
                $pp = $avgSys - $avgDia;
                if ($pp > 60) { $score += 10; $factors[] = "Wide pulse pressure ({$pp} mmHg — arterial stiffness risk)"; }
            }
        }

        return $this->buildResult($score, $factors, $snapshot, 'hypertension');
    }

    private function predictRespiratory(): array
    {
        $score   = 0;
        $factors = [];
        $snapshot = [];

        $spo2Values = $this->getVitalValues('spo2');
        if (!empty($spo2Values)) {
            $nums = array_map('floatval', $spo2Values);
            $avg  = round(array_sum($nums) / count($nums), 1);
            $min  = min($nums);
            $snapshot['spo2'] = ['avg' => $avg, 'min' => $min, 'readings' => count($nums)];

            if ($avg < 90)  { $score += 50; $factors[] = "Severe hypoxemia (avg SpO₂ {$avg}%)"; }
            elseif ($avg < 94) { $score += 30; $factors[] = "Moderate hypoxemia (avg SpO₂ {$avg}%)"; }
            elseif ($avg < 95) { $score += 15; $factors[] = "Borderline SpO₂ (avg {$avg}%)"; }
            if ($min < 88)  { $score += 20; $factors[] = "Critical SpO₂ dip (min {$min}%)"; }
        }

        $tempValues = $this->getVitalValues('temperature');
        if (!empty($tempValues)) {
            $nums = array_map('floatval', $tempValues);
            $avg  = round(array_sum($nums) / count($nums), 1);
            $max  = max($nums);
            $snapshot['temperature'] = ['avg' => $avg, 'max' => $max];

            if ($max >= 39.5) { $score += 20; $factors[] = "High fever detected ({$max}°C — possible infection)"; }
            elseif ($max >= 38.5) { $score += 10; $factors[] = "Fever detected ({$max}°C)"; }
        }

        // Combined spo2 low + fever = respiratory infection risk
        if (!empty($spo2Values) && !empty($tempValues)) {
            $avgSpo2 = array_sum(array_map('floatval', $spo2Values)) / count($spo2Values);
            $maxTemp = max(array_map('floatval', $tempValues));
            if ($avgSpo2 < 94 && $maxTemp > 38) {
                $score += 15; $factors[] = "⚠️ Low SpO₂ + Fever combination (possible respiratory infection)";
            }
        }

        return $this->buildResult($score, $factors, $snapshot, 'respiratory');
    }

    private function buildResult(int $score, array $factors, array $snapshot, string $type): array
    {
        $cappedScore = min(100, $score);
        $level = match(true) {
            $cappedScore >= 65 => 'critical',
            $cappedScore >= 40 => 'high',
            $cappedScore >= 20 => 'medium',
            default            => 'low',
        };

        $recommendations = [
            'heart_disease' => [
                'low'      => 'Maintain healthy lifestyle. Regular cardio exercise 30min/day.',
                'medium'   => 'Schedule ECG. Reduce sodium intake. Monitor BP daily.',
                'high'     => 'Consult cardiologist immediately. Consider stress test.',
                'critical' => '🚨 URGENT: Immediate cardiac evaluation required. Call emergency if chest pain.',
            ],
            'diabetes' => [
                'low'      => 'Maintain balanced diet. Annual HbA1c check recommended.',
                'medium'   => 'Reduce sugar intake. Glucose tolerance test recommended.',
                'high'     => 'Consult endocrinologist. HbA1c test urgent. Consider medication.',
                'critical' => '🚨 URGENT: Immediate diabetic management needed. Risk of DKA.',
            ],
            'hypertension' => [
                'low'      => 'Low-sodium diet. Regular exercise. Annual BP check.',
                'medium'   => 'Reduce salt/caffeine. Daily BP monitoring. Consider medication.',
                'high'     => 'Antihypertensive medication likely needed. Consult doctor.',
                'critical' => '🚨 URGENT: Hypertensive emergency. Immediate medical care required.',
            ],
            'respiratory' => [
                'low'      => 'Good respiratory health. Avoid smoking and air pollutants.',
                'medium'   => 'Monitor SpO₂ regularly. Breathing exercises recommended.',
                'high'     => 'Pulmonary function test needed. SpO₂ continuous monitoring.',
                'critical' => '🚨 URGENT: Severe respiratory distress. Emergency oxygen therapy may be needed.',
            ],
        ];

        return [
            'level'          => $level,
            'score'          => $cappedScore,
            'factors'        => empty($factors) ? ['Insufficient data — send vitals to improve prediction accuracy'] : $factors,
            'snapshot'       => $snapshot,
            'recommendation' => $recommendations[$type][$level] ?? 'Consult your doctor.',
            'has_data'       => !empty($snapshot),
        ];
    }
}
