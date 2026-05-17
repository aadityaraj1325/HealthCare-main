<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\ProcessDeviceData;
use App\Models\Device;
use App\Models\DeviceDataLog;
use App\Models\Alert;
use App\Models\Patient;
use App\Events\VitalRecorded;
use App\Events\AlertTriggered;

class DeviceDataController extends Controller
{
    /**
     * Handle IoT device data submission.
     * Dispatches to queue for scalable processing (Feature #10: Queue System).
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'device'     => 'required|string',
            'value'      => 'required|string',
            'time'       => 'required',
        ]);

        // Dispatch to queue (Laravel Queues for scalability)
        // In sync mode (default), this runs immediately.
        // Switch QUEUE_CONNECTION=database + php artisan queue:work for async.
        ProcessDeviceData::dispatch(
            (int) $request->patient_id,
            $request->device,
            $request->value,
            $request->time
        );

        return response()->json([
            'success' => true,
            'message' => 'Device data queued for processing.',
            'queued_at' => now()->toISOString(),
        ], 201);
    }

    /**
     * Get recent vitals for a patient (REST API)
     */
    public function recent(Request $request)
    {
        $patientId = $request->get('patient_id');
        $vitals = DeviceDataLog::with('device')
            ->where('patient_id', $patientId)
            ->orderBy('recorded_at', 'desc')
            ->take(10)
            ->get();

        return response()->json(['vitals' => $vitals]);
    }
}
