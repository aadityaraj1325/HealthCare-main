<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;letter-spacing:-0.02em;">🏥 Multi-Hospital Admin</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">SaaS Control Panel — Manage all hospital tenants</p>
            </div>
            <a href="{{ route('admin.hospitals.create') }}" class="hc-btn hc-btn-primary">
                <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Add Hospital
            </a>
        </div>
    </x-slot>

    <div style="max-width:1280px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:24px;">

        @if(session('success'))
        <div style="padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;color:#15803d;font-weight:600;font-size:0.875rem;display:flex;align-items:center;gap:8px;">
            ✅ {{ session('success') }}
        </div>
        @endif

        <!-- SAAS STATS -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;">
            <div class="stat-card" style="background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;opacity:0.8;text-transform:uppercase;margin-bottom:6px;">Hospitals</div>
                <div style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;">{{ $stats['total_hospitals'] }}</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:4rem;">🏥</div>
            </div>
            <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#34d399);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;opacity:0.8;text-transform:uppercase;margin-bottom:6px;">Active</div>
                <div style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;">{{ $stats['active'] }}</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:4rem;">✅</div>
            </div>
            <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#60a5fa);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;opacity:0.8;text-transform:uppercase;margin-bottom:6px;">Total Users</div>
                <div style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;">{{ $stats['total_users'] }}</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:4rem;">👥</div>
            </div>
            <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;opacity:0.8;text-transform:uppercase;margin-bottom:6px;">Total Vitals</div>
                <div style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;">{{ $stats['total_vitals'] }}</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:4rem;">📡</div>
            </div>
        </div>

        <!-- HOSPITALS TABLE -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#eff6ff;">🏥</div>
                    <h3>Registered Hospitals <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">({{ $hospitals->count() }} tenants)</span></h3>
                </div>
            </div>

            @if($hospitals->isEmpty())
            <div style="padding:64px;text-align:center;color:#94a3b8;">
                <div style="font-size:3rem;margin-bottom:12px;">🏥</div>
                <div>No hospitals registered yet. Add the first tenant.</div>
            </div>
            @else
            <div style="overflow-x:auto;">
                <table class="vitals-table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Hospital</th>
                            <th>Slug / Subdomain</th>
                            <th>Plan</th>
                            <th>Users</th>
                            <th>Status</th>
                            <th>Plan Expires</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hospitals as $hospital)
                        <tr>
                            <td>
                                <div style="font-weight:700;color:#1e293b;">{{ $hospital->name }}</div>
                                <div style="font-size:0.7rem;color:#94a3b8;">{{ $hospital->city }}</div>
                            </td>
                            <td>
                                <code style="font-size:0.75rem;background:#f1f5f9;padding:2px 8px;border-radius:6px;color:#6366f1;">{{ $hospital->slug }}</code>
                            </td>
                            <td>
                                @php $planColors = ['basic' => 'badge-neutral', 'pro' => 'badge-info', 'enterprise' => 'badge-warning']; @endphp
                                <span class="hc-badge {{ $planColors[$hospital->plan] ?? 'badge-neutral' }}">
                                    {{ $hospital->plan_badge }}
                                </span>
                            </td>
                            <td style="font-weight:700;font-family:'JetBrains Mono',monospace;">{{ $hospital->users_count }}</td>
                            <td>
                                @if($hospital->status === 'active')
                                    <span class="hc-badge badge-success">✓ Active</span>
                                @elseif($hospital->status === 'suspended')
                                    <span class="hc-badge badge-danger">✗ Suspended</span>
                                @else
                                    <span class="hc-badge badge-warning">⏳ Trial</span>
                                @endif
                            </td>
                            <td style="font-size:0.8rem;color:#64748b;">
                                {{ $hospital->plan_expires_at ? $hospital->plan_expires_at->format('M d, Y') : '∞ Never' }}
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;">
                                    <a href="{{ route('admin.hospitals.show', $hospital) }}" class="hc-btn" style="font-size:0.72rem;padding:5px 10px;background:#eff6ff;color:#1d4ed8;">
                                        👁️ View
                                    </a>
                                    <!-- Toggle Status -->
                                    <form method="POST" action="{{ route('admin.hospitals.status', $hospital) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $hospital->status === 'active' ? 'suspended' : 'active' }}">
                                        <button type="submit" class="hc-btn" style="font-size:0.72rem;padding:5px 10px;background:{{ $hospital->status === 'active' ? '#fef2f2' : '#f0fdf4' }};color:{{ $hospital->status === 'active' ? '#991b1b' : '#15803d' }};">
                                            {{ $hospital->status === 'active' ? '⏸ Suspend' : '▶ Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <!-- REVENUE ESTIMATE -->
        <div class="hc-card" style="padding:24px;">
            <div class="section-header">
                <div class="section-icon" style="background:#fef3c7;">💰</div>
                <h3>SaaS Revenue Estimate</h3>
            </div>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;" id="revenueGrid">
                <div style="padding:16px;background:#f8fafc;border-radius:12px;text-align:center;">
                    <div style="font-size:0.7rem;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:6px;">Basic (₹999/mo)</div>
                    <div style="font-size:1.5rem;font-weight:800;color:#1e293b;" id="basicRevenue">Loading...</div>
                </div>
                <div style="padding:16px;background:#eff6ff;border-radius:12px;text-align:center;">
                    <div style="font-size:0.7rem;font-weight:700;color:#1d4ed8;text-transform:uppercase;margin-bottom:6px;">Pro (₹2,999/mo)</div>
                    <div style="font-size:1.5rem;font-weight:800;color:#1e293b;" id="proRevenue">Loading...</div>
                </div>
                <div style="padding:16px;background:#fef3c7;border-radius:12px;text-align:center;">
                    <div style="font-size:0.7rem;font-weight:700;color:#92400e;text-transform:uppercase;margin-bottom:6px;">Enterprise (₹9,999/mo)</div>
                    <div style="font-size:1.5rem;font-weight:800;color:#1e293b;" id="enterpriseRevenue">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <script>
    fetch('/admin/hospitals/saas-analytics')
        .then(r => r.json())
        .then(data => {
            document.getElementById('basicRevenue').textContent = '₹' + (data.total_revenue_estimate.basic || 0).toLocaleString('en-IN');
            document.getElementById('proRevenue').textContent = '₹' + (data.total_revenue_estimate.pro || 0).toLocaleString('en-IN');
            document.getElementById('enterpriseRevenue').textContent = '₹' + (data.total_revenue_estimate.enterprise || 0).toLocaleString('en-IN');
        }).catch(() => {});
    </script>
</x-app-layout>
