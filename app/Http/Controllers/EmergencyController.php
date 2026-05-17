<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmergencyLocation;
use App\Events\EmergencyAlertBroadcast;

class EmergencyController extends Controller
{
    /**
     * Patient triggers SOS emergency
     */
    public function sos(Request $request)
    {
        $request->validate([
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'address'   => 'nullable|string',
            'notes'     => 'nullable|string',
        ]);

        $patient = auth()->user()->patient;
        if (!$patient) return response()->json(['error' => 'No patient profile'], 400);

        // Store location
        $emergency = EmergencyLocation::create([
            'patient_id' => $patient->id,
            'latitude'   => $request->latitude,
            'longitude'  => $request->longitude,
            'address'    => $request->address ?? 'Location acquired via GPS',
            'notes'      => $request->notes ?? 'Patient triggered emergency SOS',
            'status'     => 'active',
            'severity'   => 'critical',
        ]);

        // Broadcast to all doctors
        broadcast(new EmergencyAlertBroadcast([
            'id'           => $emergency->id,
            'patient_id'   => $patient->id,
            'patient_name' => auth()->user()->name,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'address'      => $request->address ?? 'GPS location attached',
            'notes'        => $emergency->notes,
            'severity'     => 'critical',
            'maps_url'     => "https://maps.google.com/?q={$request->latitude},{$request->longitude}",
            'created_at'   => $emergency->created_at->toDateTimeString(),
        ]));

        return response()->json([
            'success'   => true,
            'emergency' => $emergency,
            'message'   => 'Emergency SOS sent to all doctors. Help is on the way.'
        ]);
    }

    /**
     * Doctor resolves an emergency
     */
    public function resolve(EmergencyLocation $emergency)
    {
        $emergency->update(['status' => 'resolved']);
        return response()->json(['success' => true]);
    }

    /**
     * Get active emergencies (for doctor dashboard)
     */
    public function active()
    {
        $emergencies = EmergencyLocation::with('patient.user')
            ->where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json(['emergencies' => $emergencies]);
    }
}
