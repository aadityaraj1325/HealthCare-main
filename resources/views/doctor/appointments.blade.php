<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;letter-spacing:-0.02em;">Appointments</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">{{ $appointments->count() }} total · manage patient schedules</p>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                @php
                    $pending   = $appointments->where('status', 'pending')->count();
                    $confirmed = $appointments->where('status', 'confirmed')->count();
                @endphp
                @if($pending)
                    <span class="hc-badge badge-warning">⏳ {{ $pending }} Pending</span>
                @endif
                @if($confirmed)
                    <span class="hc-badge badge-success">✓ {{ $confirmed }} Confirmed</span>
                @endif
            </div>
        </div>
    </x-slot>

    <div style="max-width:1280px;margin:0 auto;padding:28px 20px;">

        @if(session('success'))
            <div style="padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;color:#15803d;font-size:0.875rem;font-weight:600;margin-bottom:20px;display:flex;align-items:center;gap:8px;">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="hc-card" style="padding:0;overflow:hidden;">
            @if($appointments->isEmpty())
                <div style="padding:64px;text-align:center;">
                    <div style="font-size:3rem;margin-bottom:12px;">📅</div>
                    <div style="font-size:1rem;font-weight:600;color:#374151;margin-bottom:6px;">No appointments yet</div>
                    <div style="font-size:0.875rem;color:#94a3b8;">Patient appointments will appear here when booked</div>
                </div>
            @else
                <div style="overflow-x:auto;">
                    <table class="vitals-table" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Patient</th>
                                <th>Date & Time</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $appointment)
                                <tr>
                                    <!-- Patient -->
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div style="width:34px;height:34px;border-radius:8px;background:linear-gradient(135deg,#6366f1,#ec4899);display:flex;align-items:center;justify-content:center;font-weight:800;color:#fff;font-size:0.8rem;flex-shrink:0;">
                                                {{ strtoupper(substr(optional($appointment->patient->user)->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div style="font-weight:700;color:#1e293b;font-size:0.875rem;">{{ optional($appointment->patient->user)->name ?? 'Unknown' }}</div>
                                                <div style="font-size:0.7rem;color:#94a3b8;">{{ optional($appointment->patient->user)->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Date -->
                                    <td>
                                        <div style="font-weight:600;color:#1e293b;font-size:0.875rem;">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</div>
                                        <div style="font-size:0.72rem;color:#64748b;">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('g:i A') }} · {{ \Carbon\Carbon::parse($appointment->appointment_date)->diffForHumans() }}</div>
                                    </td>

                                    <!-- Reason -->
                                    <td style="max-width:200px;">
                                        <div style="font-size:0.8rem;color:#374151;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                            {{ $appointment->reason ?: '—' }}
                                        </div>
                                    </td>

                                    <!-- Status -->
                                    <td>
                                        @if($appointment->status === 'pending')
                                            <span class="hc-badge badge-warning">⏳ Pending</span>
                                        @elseif($appointment->status === 'confirmed')
                                            <span class="hc-badge badge-success">✓ Confirmed</span>
                                        @elseif($appointment->status === 'cancelled')
                                            <span class="hc-badge badge-danger">✗ Cancelled</span>
                                        @elseif($appointment->status === 'completed')
                                            <span class="hc-badge badge-info">✔ Completed</span>
                                        @else
                                            <span class="hc-badge badge-neutral">{{ ucfirst($appointment->status) }}</span>
                                        @endif
                                    </td>

                                    <!-- Actions -->
                                    <td>
                                        <div style="display:flex;gap:6px;flex-wrap:nowrap;">
                                            @if($appointment->status === 'pending')
                                                <form method="POST" action="{{ route('doctor.appointments.update', $appointment->id) }}" style="display:inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="confirmed">
                                                    <button type="submit" class="hc-btn hc-btn-success" style="font-size:0.72rem;padding:6px 12px;">
                                                        ✓ Confirm
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('doctor.appointments.update', $appointment->id) }}" style="display:inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="cancelled">
                                                    <button type="submit" class="hc-btn hc-btn-danger" style="font-size:0.72rem;padding:6px 12px;">
                                                        ✗ Cancel
                                                    </button>
                                                </form>
                                            @elseif($appointment->status === 'confirmed')
                                                <form method="POST" action="{{ route('doctor.appointments.update', $appointment->id) }}" style="display:inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit" class="hc-btn" style="font-size:0.72rem;padding:6px 12px;background:#dbeafe;color:#1d4ed8;">
                                                        ✔ Mark Done
                                                    </button>
                                                </form>
                                            @else
                                                <span style="font-size:0.75rem;color:#94a3b8;font-style:italic;">No actions</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
