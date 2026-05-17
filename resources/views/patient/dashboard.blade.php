<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;letter-spacing:-0.02em;">Patient Dashboard</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">Welcome back, <strong>{{ auth()->user()->name }}</strong> · Real-time health monitoring active</p>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <div id="wsStatusBadge" style="display:flex;align-items:center;gap:7px;padding:6px 14px;border-radius:999px;background:#fef3c7;border:1px solid #fcd34d;font-size:0.75rem;font-weight:700;color:#92400e;transition:all 0.5s;">
                    <span id="wsStatusDot" class="pulse-dot yellow" style="width:8px;height:8px;flex-shrink:0;"></span>
                    <span id="wsStatusText">Connecting...</span>
                </div>
                <a href="{{ route('patient.appointments') }}" class="hc-btn hc-btn-primary" id="book-appointment-btn" style="font-size:0.8rem;padding:8px 16px;">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Book Appointment
                </a>
            </div>
        </div>
    </x-slot>

    <div style="max-width:1280px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:24px;">

        <!-- STAT CARDS ROW -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">

            <div class="stat-card" style="background:linear-gradient(135deg,#6366f1,#818cf8);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">My Appointments</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;">{{ $appointmentsCount }}</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">Total booked</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">📅</div>
            </div>

            <div class="stat-card" style="background:linear-gradient(135deg,#ec4899,#f472b6);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Heart Rate</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;" id="stat-hr">--</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">bpm · Live</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">💓</div>
            </div>

            <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#34d399);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Blood Glucose</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;" id="stat-glucose">--</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">mg/dL · Live</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">🩸</div>
            </div>

            <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#60a5fa);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Blood Pressure</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;" id="stat-bp">--</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">mmHg · Live</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">🫀</div>
            </div>

            <div class="stat-card" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">SpO2</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;" id="stat-spo2">--</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">% · Live</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">🫁</div>
            </div>

        </div>

        <!-- LIVE VITALS SECTION -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#fff0f6;">💓</div>
                    <h3>Live Vitals Monitoring <span style="font-size:0.7rem;font-weight:500;color:#9ca3af;margin-left:4px;">(Real-Time WebSocket)</span></h3>
                </div>
                <div style="font-size:0.72rem;color:#9ca3af;font-family:'JetBrains Mono',monospace;" id="lastUpdateTime">Waiting...</div>
            </div>

            <div id="patientVitalsContainer" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;padding:20px 24px;">
                <div style="grid-column:1/-1;padding:48px 0;text-align:center;border:2px dashed #e2e8f0;border-radius:12px;">
                    <div style="font-size:2rem;margin-bottom:8px;">📡</div>
                    <div style="color:#94a3b8;font-weight:500;font-size:0.9rem;">Waiting for device connection...</div>
                    <div style="color:#cbd5e1;font-size:0.75rem;margin-top:4px;">Your monitoring devices will appear here automatically</div>
                </div>
            </div>
        </div>

        <!-- VITALS HISTORY TABLE -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:20px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#eff6ff;">📈</div>
                    <h3>Vitals History <span style="font-size:0.7rem;font-weight:500;color:#9ca3af;margin-left:4px;">(Live Feed)</span></h3>
                </div>
                <div id="historyCount" style="font-size:0.72rem;color:#9ca3af;">0 readings</div>
            </div>
            <div style="overflow-x:auto;">
                <table class="vitals-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Vital</th>
                            <th>Reading</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="vitalsHistoryBody">
                        <tr>
                            <td colspan="4" style="text-align:center;color:#94a3b8;padding:32px;font-style:italic;">No vitals recorded yet — data will appear in real-time</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- BOTTOM ROW: Profile + Simulate -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;flex-wrap:wrap;">

            <!-- Patient Info -->
            <div class="hc-card" style="padding:24px;">
                <div class="section-header">
                    <div class="section-icon" style="background:#f0fdf4;">👤</div>
                    <h3>My Health Profile</h3>
                </div>
                @if($patient)
                <div style="display:flex;flex-direction:column;gap:12px;">
                    @foreach([
                        ['label'=>'Blood Group','value'=>$patient->blood_group ?? 'Not set','icon'=>'🩸'],
                        ['label'=>'Gender','value'=>ucfirst($patient->gender ?? 'Not set'),'icon'=>'⚥'],
                        ['label'=>'Date of Birth','value'=>$patient->dob ? \Carbon\Carbon::parse($patient->dob)->format('M d, Y') : 'Not set','icon'=>'🎂'],
                        ['label'=>'Contact','value'=>$patient->contact_number ?? 'Not set','icon'=>'📞'],
                    ] as $info)
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 14px;background:#f8fafc;border-radius:10px;">
                        <span style="font-size:0.8rem;color:#64748b;display:flex;align-items:center;gap:6px;">{{ $info['icon'] }} {{ $info['label'] }}</span>
                        <span style="font-size:0.875rem;font-weight:600;color:#1e293b;">{{ $info['value'] }}</span>
                    </div>
                    @endforeach
                    @if($patient->medical_history)
                    <div style="padding:12px 14px;background:#fef3c7;border-radius:10px;border:1px solid #fcd34d;">
                        <div style="font-size:0.7rem;font-weight:700;color:#92400e;text-transform:uppercase;letter-spacing:0.04em;margin-bottom:4px;">⚠️ Medical History</div>
                        <div style="font-size:0.8rem;color:#78350f;">{{ $patient->medical_history }}</div>
                    </div>
                    @endif
                </div>
                @else
                <div style="text-align:center;padding:24px;color:#94a3b8;">
                    <div style="font-size:2rem;margin-bottom:8px;">👤</div>
                    <div>No profile data yet</div>
                    <a href="{{ route('profile.edit') }}" class="hc-btn hc-btn-outline" style="margin-top:12px;font-size:0.8rem;padding:7px 14px;">Complete Profile</a>
                </div>
                @endif
            </div>

            <!-- Simulate Vitals Panel -->
            <div class="hc-card" style="padding:24px;">
                <div class="section-header">
                    <div class="section-icon" style="background:#fdf4ff;">🧪</div>
                    <h3>Simulate Device Data</h3>
                </div>
                <p style="font-size:0.8rem;color:#94a3b8;margin-bottom:16px;">Push test vitals to see live monitoring in action.</p>

                <div style="display:flex;flex-direction:column;gap:10px;">
                    <div>
                        <label style="font-size:0.75rem;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">Device Type</label>
                        <select id="simDevice" class="hc-input">
                            <option value="heart_rate">💓 Heart Rate</option>
                            <option value="blood_pressure">🫀 Blood Pressure</option>
                            <option value="glucose">🩸 Glucose</option>
                            <option value="spo2">🫁 SpO2</option>
                            <option value="temperature">🌡️ Temperature</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-size:0.75rem;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">Value</label>
                        <input type="text" id="simValue" class="hc-input" placeholder="e.g. 75, 120/80, 98.6">
                    </div>
                    <button onclick="simulateVital()" class="hc-btn hc-btn-primary" id="simBtn">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Send Vital Reading
                    </button>
                    <button onclick="simulateRandom()" class="hc-btn hc-btn-outline" style="font-size:0.8rem;">
                        🎲 Random Auto-Simulate
                    </button>
                </div>
                <div id="simResult" style="display:none;margin-top:12px;padding:10px 14px;border-radius:10px;font-size:0.8rem;"></div>
            </div>
        </div>

    </div>

    <!-- WebSocket Real-Time Script -->
    <script type="module">
        const patientId = {{ $patient ? $patient->id : 'null' }};
        const patientName = "{{ auth()->user()->name }}";

        // Vitals state
        let latestVitals = {};
        let vitalsHistory = [];
        const MAX_HISTORY = 20;

        // History per device for sparklines
        let vitalsHistoryByDevice = {};

        // DOM refs
        const wsStatusDot  = document.getElementById('wsStatusDot');
        const wsStatusText = document.getElementById('wsStatusText');
        const wsStatusBadge = document.getElementById('wsStatusBadge');
        const navWsText     = document.getElementById('nav-ws-text');

        // Vital config
        const vitalConfig = {
            heart_rate:      { label: 'Heart Rate',      icon: '💓', unit: 'bpm',   color: 'heart_rate',     statId: 'stat-hr',     low: 50,  high: 100, critHigh: 120, critLow: 40 },
            blood_pressure:  { label: 'Blood Pressure',  icon: '🫀', unit: 'mmHg',  color: 'blood_pressure', statId: 'stat-bp',     low: null,high: null, critHigh: null,critLow: null },
            glucose:         { label: 'Blood Glucose',   icon: '🩸', unit: 'mg/dL', color: 'glucose',        statId: 'stat-glucose',low: 70,  high: 140, critHigh: 180, critLow: 55  },
            spo2:            { label: 'SpO₂',            icon: '🫁', unit: '%',     color: 'spo2',           statId: 'stat-spo2',   low: 95,  high: 100, critHigh: null,critLow: 90  },
            temperature:     { label: 'Temperature',     icon: '🌡️', unit: '°C',   color: 'temperature',    statId: null,          low: 36.1,high: 37.2,critHigh: 38.5,critLow: 35  },
        };

        function setWsConnected() {
            wsStatusDot.className = 'pulse-dot green';
            wsStatusDot.style.cssText = 'width:8px;height:8px;flex-shrink:0;';
            wsStatusText.textContent = 'Live — Receiving';
            wsStatusBadge.style.cssText = 'display:flex;align-items:center;gap:7px;padding:6px 14px;border-radius:999px;background:#f0fdf4;border:1px solid #bbf7d0;font-size:0.75rem;font-weight:700;color:#15803d;transition:all 0.5s;';
            if(navWsText) navWsText.textContent = 'Live';
            document.getElementById('nav-ws-status').style.cssText = 'display:flex;align-items:center;gap:6px;padding:5px 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:999px;font-size:0.72rem;font-weight:600;color:#15803d;transition:all 0.3s;';
        }

        function setWsWaiting() {
            wsStatusDot.className = 'pulse-dot green';
            wsStatusDot.style.cssText = 'width:8px;height:8px;flex-shrink:0;';
            wsStatusText.textContent = 'Connected — Waiting';
            wsStatusBadge.style.cssText = 'display:flex;align-items:center;gap:7px;padding:6px 14px;border-radius:999px;background:#f0fdf4;border:1px solid #bbf7d0;font-size:0.75rem;font-weight:700;color:#15803d;transition:all 0.5s;';
        }

        // Listen on vitals channel
        window.Echo.channel('vitals')
            .listen('VitalRecorded', (e) => {
                if (patientId && e.patient_id != patientId) return;

                setWsConnected();

                // Update state
                latestVitals[e.device_type] = {
                    device_name: e.device_name,
                    value: e.value,
                    recorded_at: e.recorded_at
                };

                // Update sparkline history
                if (!vitalsHistoryByDevice[e.device_type]) vitalsHistoryByDevice[e.device_type] = [];
                const numVal = parseFloat(e.value) || 0;
                vitalsHistoryByDevice[e.device_type].push(numVal);
                if (vitalsHistoryByDevice[e.device_type].length > 10) vitalsHistoryByDevice[e.device_type].shift();

                // Update history table
                vitalsHistory.unshift(e);
                if (vitalsHistory.length > MAX_HISTORY) vitalsHistory.pop();

                // Update top stat cards
                const cfg = vitalConfig[e.device_type];
                if (cfg && cfg.statId) {
                    const el = document.getElementById(cfg.statId);
                    if (el) {
                        el.textContent = e.value;
                        el.classList.add('value-flash');
                        setTimeout(() => el.classList.remove('value-flash'), 400);
                    }
                }

                // Update last update time
                document.getElementById('lastUpdateTime').textContent = 'Last: ' + new Date().toLocaleTimeString();

                renderVitalCards();
                renderHistory();
            });

        function getStatus(type, value) {
            const cfg = vitalConfig[type];
            if (!cfg || type === 'blood_pressure') return { label: 'Recorded', cls: 'badge-neutral' };
            const v = parseFloat(value);
            if (cfg.critHigh && v > cfg.critHigh) return { label: '⚠️ Critical High', cls: 'badge-danger' };
            if (cfg.critLow  && v < cfg.critLow)  return { label: '⚠️ Critical Low',  cls: 'badge-danger' };
            if (cfg.high && v > cfg.high)          return { label: 'High', cls: 'badge-warning' };
            if (cfg.low  && v < cfg.low)           return { label: 'Low',  cls: 'badge-warning' };
            return { label: '✓ Normal', cls: 'badge-success' };
        }

        function renderSparkline(history, colorClass) {
            if (!history || history.length < 2) return '';
            const max = Math.max(...history);
            const min = Math.min(...history);
            const range = max - min || 1;
            const bars = history.map(v => {
                const pct = ((v - min) / range) * 100;
                const h = Math.max(4, Math.round(pct * 0.36));
                return `<div class="mini-chart-bar" style="height:${h}px;background:currentColor;opacity:0.4;"></div>`;
            }).join('');
            return `<div class="mini-chart" style="margin-top:10px;">${bars}</div>`;
        }

        function renderVitalCards() {
            const container = document.getElementById('patientVitalsContainer');
            if (Object.keys(latestVitals).length === 0) return;

            let html = '';
            for (const [type, vital] of Object.entries(latestVitals)) {
                const cfg = vitalConfig[type] || { label: type, icon: '📊', unit: '', color: 'spo2' };
                const status = getStatus(type, vital.value);
                const history = vitalsHistoryByDevice[type] || [];
                html += `
                <div class="vital-card ${cfg.color}" id="vcard-${type}">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                        <div>
                            <div class="vital-label">${cfg.icon} ${cfg.label}</div>
                            <div class="vital-value">${vital.value}<span class="vital-unit">${cfg.unit}</span></div>
                        </div>
                        <span class="hc-badge ${status.cls}" style="font-size:0.65rem;">${status.label}</span>
                    </div>
                    ${renderSparkline(history, cfg.color)}
                    <div class="vital-time">⏱ ${new Date(vital.recorded_at).toLocaleTimeString()}</div>
                </div>`;
            }
            container.innerHTML = html;
        }

        function renderHistory() {
            const body = document.getElementById('vitalsHistoryBody');
            document.getElementById('historyCount').textContent = vitalsHistory.length + ' readings';
            if (vitalsHistory.length === 0) return;
            let html = '';
            vitalsHistory.forEach((v, i) => {
                const cfg = vitalConfig[v.device_type] || { label: v.device_type, icon: '📊', unit: '' };
                const status = getStatus(v.device_type, v.value);
                html += `<tr class="${i === 0 ? 'new-row' : ''}">
                    <td style="font-family:'JetBrains Mono',monospace;font-size:0.75rem;color:#64748b;">${new Date(v.recorded_at).toLocaleTimeString()}</td>
                    <td><span style="font-size:0.9rem;">${cfg.icon}</span> <span style="font-weight:600;color:#1e293b;">${cfg.label}</span></td>
                    <td style="font-weight:700;font-family:'JetBrains Mono',monospace;font-size:1rem;color:#1e293b;">${v.value} <span style="font-size:0.7rem;font-weight:400;color:#94a3b8;">${cfg.unit}</span></td>
                    <td><span class="hc-badge ${status.cls}">${status.label}</span></td>
                </tr>`;
            });
            body.innerHTML = html;
        }

        // Mark WS as ready
        setTimeout(() => {
            if (wsStatusText.textContent === 'Connecting...') setWsWaiting();
        }, 3000);

        // ===== SIMULATE VITALS =====
        const defaults = {
            heart_rate: () => Math.floor(Math.random() * 50 + 60) + '',
            blood_pressure: () => `${Math.floor(Math.random()*40+100)}/${Math.floor(Math.random()*20+65)}`,
            glucose: () => (Math.random() * 80 + 80).toFixed(1),
            spo2: () => (Math.random() * 5 + 95).toFixed(1),
            temperature: () => (Math.random() * 2 + 36).toFixed(1),
        };

        window.simulateVital = async function() {
            const device = document.getElementById('simDevice').value;
            const value  = document.getElementById('simValue').value.trim() || defaults[device]();
            const btn    = document.getElementById('simBtn');
            const result = document.getElementById('simResult');

            btn.disabled = true;
            btn.textContent = 'Sending...';

            try {
                const res = await fetch('/api/device-data', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ patient_id: patientId, device, value, time: new Date().toISOString() })
                });
                const data = await res.json();
                result.style.display = 'block';
                result.style.cssText = 'display:block;margin-top:12px;padding:10px 14px;border-radius:10px;font-size:0.8rem;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;';
                result.innerHTML = `✅ <strong>${device.replace('_',' ')}</strong>: ${value} sent successfully`;
            } catch(e) {
                result.style.cssText = 'display:block;margin-top:12px;padding:10px 14px;border-radius:10px;font-size:0.8rem;background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;';
                result.innerHTML = '❌ Failed to send. Check console.';
            }

            btn.disabled = false;
            btn.innerHTML = '<svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Send Vital Reading';
            document.getElementById('simValue').value = '';
        };

        window.simulateRandom = async function() {
            const devices = Object.keys(defaults);
            for (const device of devices) {
                const value = defaults[device]();
                await fetch('/api/device-data', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ patient_id: patientId, device, value, time: new Date().toISOString() })
                });
                await new Promise(r => setTimeout(r, 400));
            }
        };

        // Set device default value on change
        document.getElementById('simDevice').addEventListener('change', (e) => {
            document.getElementById('simValue').placeholder = e.target.value === 'blood_pressure' ? 'e.g. 120/80' : 'e.g. 75';
        });
    </script>
</x-app-layout>
