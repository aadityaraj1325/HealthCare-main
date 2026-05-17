<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;
use App\Services\BlockchainService;

/**
 * Blockchain Medical Records Controller
 *
 * Handles tamper-proof medical record management with SHA-256 hash chain verification.
 */
class MedicalRecordController extends Controller
{
    public function __construct(private BlockchainService $blockchain) {}

    /**
     * List patient's medical records (patient view)
     */
    public function patientIndex()
    {
        $patient = auth()->user()->patient;
        if (!$patient) return redirect()->route('patient.dashboard');

        $records = MedicalRecord::with('doctor.user')
            ->where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('patient.medical_records', compact('records', 'patient'));
    }

    /**
     * Doctor: list all records they created
     */
    public function doctorIndex()
    {
        $doctor  = auth()->user()->doctor;
        $records = MedicalRecord::with('patient.user')
            ->where('doctor_id', $doctor?->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('doctor.medical_records', compact('records'));
    }

    /**
     * Doctor: add a new medical record
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id'   => 'required|exists:patients,id',
            'diagnosis'    => 'required|string|max:500',
            'prescription' => 'nullable|string|max:1000',
            'notes'        => 'nullable|string|max:2000',
        ]);

        $doctor = auth()->user()->doctor;

        // Creating record auto-triggers blockchain seal via model boot hook
        MedicalRecord::create([
            'patient_id'   => $request->patient_id,
            'doctor_id'    => $doctor?->id,
            'diagnosis'    => $request->diagnosis,
            'prescription' => $request->prescription,
            'notes'        => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Medical record created and sealed on blockchain ✓');
    }

    /**
     * API: verify blockchain integrity for a patient's chain
     */
    public function verifyChain(int $patientId)
    {
        $patient = \App\Models\Patient::find($patientId);
        if (!$patient) return response()->json(['error' => 'Patient not found'], 404);

        $result = $this->blockchain->verifyChain($patientId);

        return response()->json([
            'success' => true,
            'patient' => [
                'id'   => $patient->id,
                'name' => $patient->user?->name,
            ],
            'verification' => $result,
        ]);
    }

    /**
     * API: verify a patient's own blockchain (patient self-verify)
     */
    public function verifyMyChain()
    {
        $patient = auth()->user()->patient;
        if (!$patient) return response()->json(['error' => 'No patient profile'], 404);

        $result = $this->blockchain->verifyChain($patient->id);
        $chain  = $this->blockchain->getChain($patient->id);

        return response()->json([
            'success'      => true,
            'verification' => $result,
            'chain'        => $chain,
        ]);
    }

    /**
     * Re-seal an unsealed record (admin/doctor action)
     */
    public function seal(MedicalRecord $record)
    {
        $sealed = $this->blockchain->sealRecord($record);

        return response()->json([
            'success'    => true,
            'block_hash' => $sealed->short_hash,
            'message'    => 'Record sealed on blockchain',
        ]);
    }
}
