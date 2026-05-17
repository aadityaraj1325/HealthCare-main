<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;

class PatientController extends Controller
{
    public function dashboard()
    {
        $patient = auth()->user()->patient;
        
        // Auto-create patient profile if it doesn't exist (for patients who just registered)
        if (!$patient && auth()->user()->role === 'patient') {
            $patient = auth()->user()->patient()->create([]);
        }

        // Pass basic stats
        $appointmentsCount = $patient ? $patient->appointments()->count() : 0;

        return view('patient.dashboard', compact('patient', 'appointmentsCount'));
    }

    public function liveData()
    {
        $patient = auth()->user()->patient;
        
        if (!$patient) {
            return response()->json(['vitals' => []]);
        }
        
        $vitals = \App\Models\DeviceDataLog::with('device')
            ->where('patient_id', $patient->id)
            ->latest()
            ->take(5)
            ->get();
            
        return response()->json([
            'vitals' => $vitals
        ]);
    }
}
