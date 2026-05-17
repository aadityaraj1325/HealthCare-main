<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;letter-spacing:-0.02em;">My Appointments</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">Book and manage your medical appointments</p>
            </div>
        </div>
    </x-slot>

    <div style="max-width:1280px;margin:0 auto;padding:28px 20px;">
        <div style="display:grid;grid-template-columns:360px 1fr;gap:24px;align-items:start;">

            <!-- BOOK APPOINTMENT FORM -->
            <div class="hc-card" style="padding:0;overflow:hidden;position:sticky;top:80px;">
                <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;background:linear-gradient(135deg,#6366f1,#818cf8);">
                    <h2 style="font-size:1rem;font-weight:700;color:#fff;margin:0;display:flex;align-items:center;gap:8px;">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        Book New Appointment
                    </h2>
                    <p style="color:rgba(255,255,255,0.75);font-size:0.78rem;margin:4px 0 0;">Fill in the details to schedule a visit</p>
                </div>

                <div style="padding:24px;">
                    @if(session('success'))
                        <div style="padding:12px 14px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;color:#15803d;font-size:0.8rem;font-weight:600;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div style="padding:12px 14px;background:#fef2f2;border:1px solid #fca5a5;border-radius:10px;color:#991b1b;font-size:0.8rem;margin-bottom:20px;">
                            @foreach($errors->all() as $error)
                                <div>• {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('patient.appointments.store') }}" method="POST">
                        @csrf
                        <div style="display:flex;flex-direction:column;gap:18px;">

                            <div>
                                <label style="font-size:0.75rem;font-weight:700;color:#374151;display:block;margin-bottom:6px;letter-spacing:0.03em;">SELECT DOCTOR</label>
                                <select name="doctor_id" id="doctor_id" class="hc-input" required style="cursor:pointer;">
                                    <option value="">— Choose a Doctor —</option>
                                    @foreach($doctors as $doc)
                                        <option value="{{ $doc->id }}" {{ old('doctor_id') == $doc->id ? 'selected' : '' }}>
                                            Dr. {{ $doc->user->name ?? 'Unknown' }}
                                            @if($doc->specialization) ({{ $doc->specialization }}) @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label style="font-size:0.75rem;font-weight:700;color:#374151;display:block;margin-bottom:6px;letter-spacing:0.03em;">DATE & TIME</label>
                                <input type="datetime-local" name="appointment_date" id="appointment_date" class="hc-input" required value="{{ old('appointment_date') }}">
                            </div>

                            <div>
                                <label style="font-size:0.75rem;font-weight:700;color:#374151;display:block;margin-bottom:6px;letter-spacing:0.03em;">REASON <span style="font-weight:400;color:#9ca3af;">(optional)</span></label>
                                <textarea name="reason" id="reason" rows="3" class="hc-input" placeholder="Describe your symptoms or reason for visit..." style="resize:vertical;">{{ old('reason') }}</textarea>
                            </div>

                            <button type="submit" class="hc-btn hc-btn-primary" style="width:100%;justify-content:center;padding:12px;">
                                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Confirm Appointment
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- APPOINTMENTS LIST -->
            <div class="hc-card" style="padding:0;overflow:hidden;">
                <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                    <div class="section-header" style="margin-bottom:0;">
                        <div class="section-icon" style="background:#eff6ff;">📋</div>
                        <h3>Your Appointments <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">({{ $appointments->count() }} total)</span></h3>
                    </div>
                </div>

                @if($appointments->isEmpty())
                    <div style="padding:64px;text-align:center;">
                        <div style="font-size:3rem;margin-bottom:12px;">📅</div>
                        <div style="font-size:1rem;font-weight:600;color:#374151;margin-bottom:6px;">No appointments yet</div>
                        <div style="font-size:0.875rem;color:#94a3b8;">Book your first appointment using the form on the left</div>
                    </div>
                @else
                    <div style="display:flex;flex-direction:column;gap:0;">
                        @foreach($appointments as $appointment)
                            @php
                                $isPending = $appointment->status === 'pending';
                                $isConfirmed = $appointment->status === 'confirmed';
                                $isCancelled = $appointment->status === 'cancelled';
                                $isUpcoming  = \Carbon\Carbon::parse($appointment->appointment_date)->isFuture();
                            @endphp
                            <div style="padding:18px 24px;border-bottom:1px solid #f8fafc;display:flex;align-items:center;gap:16px;transition:background 0.15s;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background='transparent'">

                                <!-- Date bubble -->
                                <div style="text-align:center;min-width:52px;padding:8px;border-radius:12px;background:{{ $isUpcoming ? '#eef2ff' : '#f8fafc' }};border:1px solid {{ $isUpcoming ? '#c7d2fe' : '#e2e8f0' }};">
                                    <div style="font-size:1.1rem;font-weight:800;color:{{ $isUpcoming ? '#4338ca' : '#64748b' }};line-height:1;font-family:'JetBrains Mono',monospace;">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d') }}</div>
                                    <div style="font-size:0.6rem;font-weight:700;color:{{ $isUpcoming ? '#6366f1' : '#94a3b8' }};text-transform:uppercase;letter-spacing:0.04em;">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M') }}</div>
                                </div>

                                <!-- Doctor & time info -->
                                <div style="flex:1;min-width:0;">
                                    <div style="font-weight:700;color:#1e293b;font-size:0.9rem;">Dr. {{ optional($appointment->doctor->user)->name ?? 'Unknown Doctor' }}</div>
                                    @if($appointment->doctor->specialization ?? null)
                                        <div style="font-size:0.75rem;color:#6366f1;font-weight:600;margin-top:1px;">{{ $appointment->doctor->specialization }}</div>
                                    @endif
                                    <div style="font-size:0.75rem;color:#64748b;margin-top:4px;display:flex;align-items:center;gap:6px;">
                                        <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('l, M d, Y · g:i A') }}
                                    </div>
                                    @if($appointment->reason)
                                        <div style="font-size:0.75rem;color:#94a3b8;margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:300px;">
                                            📝 {{ $appointment->reason }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Status + time badge -->
                                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0;">
                                    @if($isPending)
                                        <span class="hc-badge badge-warning">⏳ Pending</span>
                                    @elseif($isConfirmed)
                                        <span class="hc-badge badge-success">✓ Confirmed</span>
                                    @elseif($isCancelled)
                                        <span class="hc-badge badge-danger">✗ Cancelled</span>
                                    @else
                                        <span class="hc-badge badge-neutral">{{ ucfirst($appointment->status) }}</span>
                                    @endif

                                    @if($isUpcoming)
                                        <span style="font-size:0.65rem;color:#6366f1;font-weight:600;">
                                            In {{ \Carbon\Carbon::parse($appointment->appointment_date)->diffForHumans() }}
                                        </span>
                                    @else
                                        <span style="font-size:0.65rem;color:#94a3b8;">
                                            {{ \Carbon\Carbon::parse($appointment->appointment_date)->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
