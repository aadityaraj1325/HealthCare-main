<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;letter-spacing:-0.02em;">Patient Registry</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">{{ $patients->count() }} patients under care</p>
            </div>
            <div style="position:relative;">
                <svg style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#94a3b8;" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                <input type="text" id="patientSearch" placeholder="Search patients..." class="hc-input" style="padding-left:36px;width:240px;" oninput="filterPatients()">
            </div>
        </div>
    </x-slot>

    <div style="max-width:1280px;margin:0 auto;padding:28px 20px;">

        @if($patients->isEmpty())
            <div class="hc-card" style="padding:64px;text-align:center;">
                <div style="font-size:3rem;margin-bottom:12px;">👥</div>
                <div style="font-size:1rem;font-weight:600;color:#374151;margin-bottom:6px;">No patients found</div>
                <div style="font-size:0.875rem;color:#94a3b8;">Patients will appear here when they register</div>
            </div>
        @else
            <div id="patientGrid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;">
                @foreach($patients as $patient)
                    <div class="hc-card patient-card" data-name="{{ strtolower($patient->user->name ?? '') }}" style="padding:20px;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">

                        <!-- Header -->
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
                            <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#ec4899);display:flex;align-items:center;justify-content:center;font-size:1.1rem;font-weight:800;color:#fff;flex-shrink:0;">
                                {{ strtoupper(substr($patient->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-weight:700;color:#1e293b;font-size:0.95rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $patient->user->name ?? 'Unknown' }}</div>
                                <div style="font-size:0.72rem;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $patient->user->email ?? '' }}</div>
                            </div>
                            @if($patient->blood_group)
                                <span class="hc-badge badge-danger" style="flex-shrink:0;">🩸 {{ $patient->blood_group }}</span>
                            @endif
                        </div>

                        <!-- Info Grid -->
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:16px;">
                            <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;">
                                <div style="font-size:0.65rem;color:#94a3b8;text-transform:uppercase;font-weight:600;margin-bottom:2px;">Gender</div>
                                <div style="font-size:0.8rem;font-weight:600;color:#374151;">{{ ucfirst($patient->gender ?? 'N/A') }}</div>
                            </div>
                            <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;">
                                <div style="font-size:0.65rem;color:#94a3b8;text-transform:uppercase;font-weight:600;margin-bottom:2px;">Age</div>
                                <div style="font-size:0.8rem;font-weight:600;color:#374151;">
                                    {{ $patient->dob ? \Carbon\Carbon::parse($patient->dob)->age . ' yrs' : 'N/A' }}
                                </div>
                            </div>
                            <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;">
                                <div style="font-size:0.65rem;color:#94a3b8;text-transform:uppercase;font-weight:600;margin-bottom:2px;">Contact</div>
                                <div style="font-size:0.8rem;font-weight:600;color:#374151;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $patient->contact_number ?? 'N/A' }}</div>
                            </div>
                            <div style="padding:8px 10px;background:#f8fafc;border-radius:8px;">
                                <div style="font-size:0.65rem;color:#94a3b8;text-transform:uppercase;font-weight:600;margin-bottom:2px;">Appointments</div>
                                <div style="font-size:0.8rem;font-weight:600;color:#374151;">{{ $patient->appointments->count() }}</div>
                            </div>
                        </div>

                        @if($patient->medical_history)
                            <div style="padding:8px 12px;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;margin-bottom:12px;">
                                <div style="font-size:0.65rem;font-weight:700;color:#92400e;text-transform:uppercase;margin-bottom:2px;">⚠️ Medical History</div>
                                <div style="font-size:0.75rem;color:#78350f;overflow:hidden;text-overflow:ellipsis;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">{{ $patient->medical_history }}</div>
                            </div>
                        @endif

                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('doctor.patients') }}" class="hc-btn" style="flex:1;justify-content:center;font-size:0.78rem;padding:8px 12px;background:#f1f5f9;color:#374151;border-radius:8px;">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                View History
                            </a>
                            <a href="{{ route('doctor.appointments') }}" class="hc-btn hc-btn-primary" style="flex:1;justify-content:center;font-size:0.78rem;padding:8px 12px;">
                                <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                Appointments
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script>
    function filterPatients() {
        const q = document.getElementById('patientSearch').value.toLowerCase();
        document.querySelectorAll('.patient-card').forEach(card => {
            card.style.display = card.dataset.name.includes(q) ? '' : 'none';
        });
    }
    </script>
</x-app-layout>
