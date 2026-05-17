<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;">📋 Medical Records</h1>
            <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">Create & manage blockchain-sealed patient records</p>
        </div>
    </x-slot>

    <div style="max-width:1100px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:24px;">

        @if(session('success'))
        <div style="padding:12px 16px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;color:#15803d;font-weight:600;font-size:0.875rem;">
            ⛓️ {{ session('success') }}
        </div>
        @endif

        <!-- Create Record Form -->
        <div class="hc-card" style="padding:24px;">
            <div class="section-header">
                <div class="section-icon" style="background:#f0fdf4;">➕</div>
                <h3>Create Medical Record <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">(auto-sealed on blockchain)</span></h3>
            </div>

            <form action="{{ route('doctor.records.store') }}" method="POST">
                @csrf
                <div style="display:flex;flex-direction:column;gap:14px;">
                    <div>
                        <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Patient *</label>
                        <select name="patient_id" class="hc-input" required>
                            <option value="">Select Patient...</option>
                            @foreach(\App\Models\Patient::with('user')->get() as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->user?->name ?? 'Unknown' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Diagnosis *</label>
                        <input type="text" name="diagnosis" class="hc-input" placeholder="e.g. Type 2 Diabetes, Hypertension, etc." required>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Prescription</label>
                            <textarea name="prescription" class="hc-input" rows="3" placeholder="Medications, dosages, frequency..."></textarea>
                        </div>
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Notes</label>
                            <textarea name="notes" class="hc-input" rows="3" placeholder="Additional notes, follow-up instructions..."></textarea>
                        </div>
                    </div>
                    <div style="padding:10px 14px;background:#fef3c7;border-radius:10px;font-size:0.78rem;color:#92400e;display:flex;align-items:center;gap:8px;">
                        ⛓️ This record will be automatically sealed with a SHA-256 hash on the blockchain upon creation. Any future modification will be detectable.
                    </div>
                    <button type="submit" class="hc-btn hc-btn-primary" style="justify-content:center;padding:12px;">
                        ⛓️ Create & Seal Record
                    </button>
                </div>
            </form>
        </div>

        <!-- Records list -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#eff6ff;">📋</div>
                    <h3>Your Created Records <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">({{ $records->count() }} records)</span></h3>
                </div>
            </div>

            @if($records->isEmpty())
            <div style="padding:48px;text-align:center;color:#94a3b8;"><div style="font-size:2.5rem;margin-bottom:10px;">📋</div>No records yet</div>
            @else
            <div style="overflow-x:auto;">
                <table class="vitals-table" style="width:100%;">
                    <thead><tr><th>#Block</th><th>Patient</th><th>Diagnosis</th><th>Date</th><th>Blockchain</th><th>Verify</th></tr></thead>
                    <tbody>
                    @foreach($records as $record)
                    <tr>
                        <td><code style="font-size:0.75rem;color:#6366f1;">#{{ $record->id }}</code></td>
                        <td style="font-weight:600;">{{ optional($record->patient->user)->name ?? 'Unknown' }}</td>
                        <td>{{ $record->diagnosis }}</td>
                        <td style="font-size:0.78rem;color:#94a3b8;">{{ $record->created_at->format('M d, Y') }}</td>
                        <td>
                            @if($record->is_verified)
                                <span class="hc-badge badge-success">⛓️ Sealed</span>
                            @else
                                <span class="hc-badge badge-warning">⚠️ Unsealed</span>
                            @endif
                        </td>
                        <td>
                            <button onclick="verifyPatientChain({{ $record->patient_id }})" class="hc-btn" style="font-size:0.7rem;padding:4px 10px;background:#fef3c7;color:#92400e;">
                                🔍 Verify
                            </button>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <!-- Verify Result -->
        <div id="verifyResult" style="display:none;"></div>
    </div>

    <script>
    async function verifyPatientChain(patientId) {
        const div = document.getElementById('verifyResult');
        div.style.display = 'block';
        div.innerHTML = '<div style="padding:16px;background:#f8fafc;border-radius:12px;color:#64748b;">⏳ Verifying chain...</div>';

        const res  = await fetch(`/doctor/records/verify/${patientId}`);
        const data = await res.json();
        const v    = data.verification;

        div.innerHTML = `
        <div style="padding:16px 20px;border-radius:14px;background:${v.verified?'#f0fdf4':'#fef2f2'};border:1.5px solid ${v.verified?'#bbf7d0':'#fca5a5'};">
            <div style="font-weight:700;color:${v.verified?'#15803d':'#991b1b'};margin-bottom:8px;">
                ${v.verified?'✅ Chain VERIFIED for '+data.patient.name:'🚨 Tampering DETECTED for '+data.patient.name}
            </div>
            <div style="font-size:0.78rem;color:#64748b;">
                ${v.sealed_records}/${v.total_records} records sealed · ${v.tampered.length} issues found
            </div>
            ${v.tampered.map(t=>`<div style="font-size:0.75rem;color:#991b1b;margin-top:4px;">⚠️ Block #${t.id}: ${t.issue}</div>`).join('')}
        </div>`;
    }
    </script>
</x-app-layout>
