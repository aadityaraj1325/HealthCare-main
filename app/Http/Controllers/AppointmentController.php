<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;

class AppointmentController extends Controller
{
    public function doctorAppointments()
    {
        $doctor = auth()->user()->doctor;
        $appointments = $doctor ? $doctor->appointments()->with('patient.user')->orderBy('appointment_date', 'asc')->get() : collect();
        
        return view('doctor.appointments', compact('appointments'));
    }

    public function patientAppointments()
    {
        $patient = auth()->user()->patient;
        $appointments = $patient ? $patient->appointments()->with('doctor.user')->orderBy('appointment_date', 'desc')->get() : collect();
        $doctors = Doctor::with('user')->get();

        return view('patient.appointments', compact('appointments', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:today',
            'reason' => 'nullable|string|max:255',
        ]);

        $patient = auth()->user()->patient;

        if (!$patient) {
            // Create patient profile if it doesn't exist
            $patient = auth()->user()->patient()->create([]);
        }

        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $request->doctor_id,
            'appointment_date' => $request->appointment_date,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully! The doctor will confirm shortly.');
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
        ]);

        $appointment->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Appointment status updated to ' . ucfirst($request->status) . '.');
    }
}
