<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hospital;
use App\Models\User;
use App\Models\Patient;
use App\Models\Alert;
use App\Models\DeviceDataLog;
use Illuminate\Support\Str;

/**
 * Super Admin Hospital Controller
 *
 * Manages all hospitals in the multi-tenant SaaS system.
 * Accessible only to users with role = 'admin'.
 */
class HospitalController extends Controller
{
    public function index()
    {
        $hospitals = Hospital::withCount('users')->orderBy('created_at', 'desc')->get();

        $stats = [
            'total_hospitals' => $hospitals->count(),
            'active'          => $hospitals->where('status', 'active')->count(),
            'total_users'     => User::count(),
            'total_patients'  => Patient::count(),
            'total_vitals'    => DeviceDataLog::count(),
            'total_alerts'    => Alert::count(),
        ];

        return view('admin.hospitals.index', compact('hospitals', 'stats'));
    }

    public function create()
    {
        return view('admin.hospitals.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'nullable|string',
            'city'           => 'nullable|string',
            'phone'          => 'nullable|string',
            'email'          => 'nullable|email',
            'bed_capacity'   => 'nullable|integer',
            'plan'           => 'required|in:basic,pro,enterprise',
            'plan_expires_at'=> 'nullable|date',
        ]);

        Hospital::create([
            'name'           => $request->name,
            'slug'           => Str::slug($request->name) . '-' . Str::random(4),
            'address'        => $request->address,
            'city'           => $request->city,
            'phone'          => $request->phone,
            'email'          => $request->email,
            'bed_capacity'   => $request->bed_capacity ?? 0,
            'plan'           => $request->plan,
            'plan_expires_at'=> $request->plan_expires_at,
            'status'         => 'active',
        ]);

        return redirect()->route('admin.hospitals.index')->with('success', 'Hospital registered successfully!');
    }

    public function show(Hospital $hospital)
    {
        $hospital->load('users');
        $doctorCount  = $hospital->users->where('role', 'doctor')->count();
        $patientCount = $hospital->users->where('role', 'patient')->count();

        return view('admin.hospitals.show', compact('hospital', 'doctorCount', 'patientCount'));
    }

    public function updateStatus(Request $request, Hospital $hospital)
    {
        $request->validate(['status' => 'required|in:active,suspended,trial']);
        $hospital->update(['status' => $request->status]);

        return redirect()->back()->with('success', "Hospital status updated to {$request->status}.");
    }

    public function updatePlan(Request $request, Hospital $hospital)
    {
        $request->validate([
            'plan'           => 'required|in:basic,pro,enterprise',
            'plan_expires_at'=> 'nullable|date',
        ]);

        $hospital->update([
            'plan'           => $request->plan,
            'plan_expires_at'=> $request->plan_expires_at,
        ]);

        return redirect()->back()->with('success', "Hospital upgraded to {$request->plan} plan.");
    }

    /**
     * Global SaaS analytics across ALL hospitals
     */
    public function saasAnalytics()
    {
        $data = [
            'hospitals_by_plan'   => Hospital::selectRaw('plan, count(*) as count')->groupBy('plan')->pluck('count', 'plan'),
            'hospitals_by_status' => Hospital::selectRaw('status, count(*) as count')->groupBy('status')->pluck('count', 'status'),
            'users_per_hospital'  => Hospital::withCount('users')->get()->map(fn($h) => ['name' => $h->name, 'count' => $h->users_count]),
            'total_revenue_estimate' => [
                'basic'      => Hospital::where('plan', 'basic')->count() * 999,
                'pro'        => Hospital::where('plan', 'pro')->count() * 2999,
                'enterprise' => Hospital::where('plan', 'enterprise')->count() * 9999,
            ],
        ];

        return response()->json($data);
    }
}
