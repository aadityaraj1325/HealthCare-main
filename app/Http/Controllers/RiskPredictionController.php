<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\HealthRiskEngine;
use App\Models\RiskPrediction;

class RiskPredictionController extends Controller
{
    public function __construct(private HealthRiskEngine $engine) {}

    /**
     * Run AI prediction for the current patient
     */
    public function predict()
    {
        $patient = auth()->user()->patient;
        if (!$patient) return response()->json(['error' => 'No patient profile found'], 404);

        $predictions = $this->engine->analyze($patient);

        return response()->json([
            'success'     => true,
            'predictions' => $predictions,
            'analyzed_at' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Get stored predictions for the patient dashboard
     */
    public function index()
    {
        $patient = auth()->user()->patient;
        if (!$patient) return response()->json(['predictions' => []]);

        $predictions = RiskPrediction::where('patient_id', $patient->id)
            ->orderBy('updated_at', 'desc')
            ->get();

        return response()->json(['predictions' => $predictions]);
    }

    /**
     * Doctor view: get all risk predictions across patients
     */
    public function doctorView()
    {
        $predictions = RiskPrediction::with('patient.user')
            ->where('risk_level', '!=', 'low')
            ->orderByRaw("FIELD(risk_level, 'critical', 'high', 'medium')")
            ->orderBy('updated_at', 'desc')
            ->take(20)
            ->get();

        return response()->json(['predictions' => $predictions]);
    }

    /**
     * Acknowledge a risk prediction
     */
    public function acknowledge(RiskPrediction $prediction)
    {
        $prediction->update(['is_acknowledged' => true]);
        return response()->json(['success' => true]);
    }
}
