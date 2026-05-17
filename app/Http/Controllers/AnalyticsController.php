<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeviceDataLog;
use App\Models\Patient;
use App\Models\Alert;
use App\Models\Appointment;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Patient analytics page
     */
    public function patientView()
    {
        $patient = auth()->user()->patient;
        if (!$patient) return redirect()->route('patient.dashboard');

        return view('patient.analytics', compact('patient'));
    }

    /**
     * Doctor analytics page
     */
    public function doctorView()
    {
        $doctor = auth()->user()->doctor;
        return view('doctor.analytics', compact('doctor'));
    }

    /**
     * Get vitals chart data for a patient (JSON API)
     */
    public function vitalsData(Request $request)
    {
        $patient  = auth()->user()->patient;
        $period   = $request->get('period', '24h');
        $device   = $request->get('device', 'heart_rate');

        $since = match($period) {
            '24h'  => now()->subHours(24),
            '7d'   => now()->subDays(7),
            '30d'  => now()->subDays(30),
            default => now()->subHours(24),
        };

        $logs = DeviceDataLog::with('device')
            ->where('patient_id', $patient->id)
            ->whereHas('device', fn($q) => $q->where('type', $device))
            ->where('recorded_at', '>=', $since)
            ->orderBy('recorded_at', 'asc')
            ->get();

        $labels = $logs->map(fn($l) => Carbon::parse($l->recorded_at)->format('H:i'));
        $values = $logs->map(fn($l) => is_numeric($l->value) ? (float)$l->value : null);

        // Trend: compare first half vs second half
        $allVals = $values->filter()->values();
        $trend = 'stable';
        if ($allVals->count() >= 4) {
            $mid  = intdiv($allVals->count(), 2);
            $firstHalfAvg  = $allVals->slice(0, $mid)->avg();
            $secondHalfAvg = $allVals->slice($mid)->avg();
            if ($secondHalfAvg > $firstHalfAvg * 1.05) $trend = 'rising';
            if ($secondHalfAvg < $firstHalfAvg * 0.95) $trend = 'falling';
        }

        return response()->json([
            'labels'  => $labels,
            'values'  => $values,
            'avg'     => round($allVals->avg() ?? 0, 1),
            'max'     => round($allVals->max() ?? 0, 1),
            'min'     => round($allVals->min() ?? 0, 1),
            'count'   => $allVals->count(),
            'trend'   => $trend,
            'device'  => $device,
            'period'  => $period,
        ]);
    }

    /**
     * Doctor analytics: patient count, alerts, appointments trends
     */
    public function doctorStats()
    {
        $doctor = auth()->user()->doctor;

        // Appointments by status
        $appointmentsByStatus = Appointment::where('doctor_id', $doctor?->id)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Vitals per day (last 7 days)
        $vitalsPerDay = DeviceDataLog::selectRaw('DATE(recorded_at) as date, count(*) as count')
            ->where('recorded_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Alerts by type (last 30 days)
        $alertsByType = Alert::selectRaw('type, count(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('type')
            ->pluck('count', 'type');

        // Alerts per day (last 7 days)
        $alertsPerDay = Alert::selectRaw('DATE(created_at) as date, count(*) as count')
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Patient vitals by device type
        $vitalsByDevice = DeviceDataLog::with('device')
            ->selectRaw('device_id, count(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('device_id')
            ->get()
            ->map(fn($l) => ['device' => $l->device?->name ?? 'Unknown', 'count' => $l->count]);

        return response()->json([
            'appointmentsByStatus' => $appointmentsByStatus,
            'vitalsPerDay'         => $vitalsPerDay,
            'alertsByType'         => $alertsByType,
            'alertsPerDay'         => $alertsPerDay,
            'vitalsByDevice'       => $vitalsByDevice,
            'totalPatients'        => Patient::count(),
            'totalAlerts'          => Alert::count(),
            'totalVitals'          => DeviceDataLog::count(),
        ]);
    }
}
