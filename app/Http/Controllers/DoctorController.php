<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;

class DoctorController extends Controller
{
    public function dashboard()
    {
        // Get the doctor profile
        $doctor = auth()->user()->doctor;
        
        // Let's pass some basic stats to the dashboard
        $appointmentsCount = $doctor ? $doctor->appointments()->count() : 0;
        $patientsCount = Patient::count(); // All patients for now

        return view('doctor.dashboard', compact('doctor', 'appointmentsCount', 'patientsCount'));
    }

    public function patients()
    {
        $patients = Patient::with('user', 'appointments')->get();
        return view('doctor.patients', compact('patients'));
    }

    public function liveData()
    {
        $alerts = \App\Models\Alert::with('patient.user')->where('is_read', false)->latest()->take(5)->get();
        $vitals = \App\Models\DeviceDataLog::with('patient.user', 'device')->latest()->take(10)->get();

        return response()->json([
            'alerts' => $alerts,
            'vitals' => $vitals
        ]);
    }
}
