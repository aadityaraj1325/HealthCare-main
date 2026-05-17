<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;gap:12px;">
            <a href="{{ route('admin.hospitals.index') }}" class="hc-btn" style="background:#f1f5f9;color:#374151;padding:8px 14px;">← Back</a>
            <div>
                <h1 style="font-size:1.3rem;font-weight:800;color:#1e293b;margin:0;">{{ $hospital->name }}</h1>
                <p style="color:#64748b;font-size:0.8rem;margin:2px 0 0;">Tenant Detail · <code style="color:#6366f1;">{{ $hospital->slug }}</code></p>
            </div>
        </div>
    </x-slot>

    <div style="max-width:1100px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:20px;">

        @if(session('success'))
        <div style="padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;color:#15803d;font-weight:600;font-size:0.875rem;">✅ {{ session('success') }}</div>
        @endif

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

            <!-- Hospital Info -->
            <div class="hc-card" style="padding:24px;">
                <div class="section-header"><div class="section-icon" style="background:#eff6ff;">ℹ️</div><h3>Hospital Info</h3></div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    @foreach([['Address', $hospital->address], ['City', $hospital->city], ['Phone', $hospital->phone], ['Email', $hospital->email], ['Beds', $hospital->bed_capacity], ['License', $hospital->license_number]] as [$k, $v])
                    <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f8fafc;">
                        <span style="font-size:0.78rem;color:#64748b;">{{ $k }}</span>
                        <span style="font-size:0.8rem;font-weight:600;color:#1e293b;">{{ $v ?: '—' }}</span>
                    </div>
                    @endforeach
                    <div style="display:flex;justify-content:space-between;padding:8px 0;">
                        <span style="font-size:0.78rem;color:#64748b;">Doctors</span>
                        <span style="font-size:0.8rem;font-weight:700;color:#3b82f6;">{{ $doctorCount }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:8px 0;">
                        <span style="font-size:0.78rem;color:#64748b;">Patients</span>
                        <span style="font-size:0.8rem;font-weight:700;color:#10b981;">{{ $patientCount }}</span>
                    </div>
                </div>
            </div>

            <!-- Plan & Status Management -->
            <div class="hc-card" style="padding:24px;">
                <div class="section-header"><div class="section-icon" style="background:#fef3c7;">⚙️</div><h3>Plan Management</h3></div>

                <form method="POST" action="{{ route('admin.hospitals.plan', $hospital) }}">
                    @csrf @method('PATCH')
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;">SUBSCRIPTION PLAN</label>
                            <select name="plan" class="hc-input">
                                <option value="basic"      {{ $hospital->plan === 'basic'      ? 'selected' : '' }}>🔵 Basic — ₹999/mo</option>
                                <option value="pro"        {{ $hospital->plan === 'pro'        ? 'selected' : '' }}>⭐ Pro — ₹2,999/mo</option>
                                <option value="enterprise" {{ $hospital->plan === 'enterprise' ? 'selected' : '' }}>🏆 Enterprise — ₹9,999/mo</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;">PLAN EXPIRY</label>
                            <input type="date" name="plan_expires_at" class="hc-input" value="{{ $hospital->plan_expires_at?->format('Y-m-d') }}">
                        </div>
                        <button type="submit" class="hc-btn hc-btn-primary" style="justify-content:center;">Update Plan</button>
                    </div>
                </form>

                <div style="margin-top:20px;padding-top:20px;border-top:1px solid #f1f5f9;">
                    <div style="font-size:0.72rem;font-weight:700;color:#374151;margin-bottom:10px;">ACCOUNT STATUS</div>
                    <div style="display:flex;gap:8px;">
                        <form method="POST" action="{{ route('admin.hospitals.status', $hospital) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="active">
                            <button type="submit" class="hc-btn" style="background:#f0fdf4;color:#15803d;font-size:0.8rem;">▶ Activate</button>
                        </form>
                        <form method="POST" action="{{ route('admin.hospitals.status', $hospital) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="suspended">
                            <button type="submit" class="hc-btn" style="background:#fef2f2;color:#991b1b;font-size:0.8rem;">⏸ Suspend</button>
                        </form>
                        <form method="POST" action="{{ route('admin.hospitals.status', $hospital) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="trial">
                            <button type="submit" class="hc-btn" style="background:#fffbeb;color:#92400e;font-size:0.8rem;">⏳ Trial</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Users in this hospital -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;">
                <div class="section-header" style="margin-bottom:0;"><div class="section-icon" style="background:#eff6ff;">👥</div><h3>Users ({{ $hospital->users->count() }})</h3></div>
            </div>
            @if($hospital->users->isEmpty())
            <div style="padding:32px;text-align:center;color:#94a3b8;">No users assigned to this hospital</div>
            @else
            <table class="vitals-table" style="width:100%;">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
                <tbody>
                @foreach($hospital->users as $user)
                <tr>
                    <td style="font-weight:600;color:#1e293b;">{{ $user->name }}</td>
                    <td style="color:#64748b;font-size:0.8rem;">{{ $user->email }}</td>
                    <td><span class="hc-badge {{ $user->role === 'doctor' ? 'badge-info' : 'badge-success' }}">{{ ucfirst($user->role) }}</span></td>
                    <td style="color:#94a3b8;font-size:0.75rem;">{{ $user->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</x-app-layout>
