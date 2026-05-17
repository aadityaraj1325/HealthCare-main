<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Hospital;

/**
 * Multi-Tenant Middleware
 *
 * Resolves the current hospital tenant from:
 * 1. Subdomain: hospital-slug.healthapp.com
 * 2. Session (after login)
 * 3. Authenticated user's hospital_id
 *
 * Usage: Add 'tenant' middleware to route groups.
 */
class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $hospital = null;

        // 1. Try subdomain detection
        $host = $request->getHost();
        $parts = explode('.', $host);
        if (count($parts) >= 3) {
            $slug = $parts[0]; // e.g. "apollo" from "apollo.healthapp.com"
            $hospital = Hospital::where('slug', $slug)->where('status', 'active')->first();
        }

        // 2. Fall back to logged-in user's hospital
        if (!$hospital && auth()->check() && auth()->user()->hospital_id) {
            $hospital = auth()->user()->hospital;
        }

        // 3. Share hospital with all views/requests
        if ($hospital) {
            app()->instance('currentHospital', $hospital);
            view()->share('currentHospital', $hospital);

            // Check plan expiry
            if (!$hospital->isPlanActive()) {
                if ($request->expectsJson()) {
                    return response()->json(['error' => 'Hospital subscription has expired.'], 403);
                }
                return redirect()->back()->withErrors(['subscription' => 'Your hospital plan has expired. Please renew.']);
            }
        }

        return $next($request);
    }
}
