<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;letter-spacing:-0.02em;">ICU Command Center</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">Dr. <strong>{{ auth()->user()->name }}</strong> · Real-time patient monitoring active</p>
            </div>
            <div style="display:flex;align-items:center;gap:10px;">
                <div id="wsStatusBadge" style="display:flex;align-items:center;gap:7px;padding:6px 14px;border-radius:999px;background:#fef3c7;border:1px solid #fcd34d;font-size:0.75rem;font-weight:700;color:#92400e;transition:all 0.5s;">
                    <span id="wsStatusDot" class="pulse-dot yellow" style="width:8px;height:8px;flex-shrink:0;"></span>
                    <span id="wsStatusText">Connecting...</span>
                </div>
                <div id="alertCountBubble" style="display:none;padding:5px 12px;border-radius:999px;background:#fef2f2;border:1px solid #fca5a5;font-size:0.75rem;font-weight:700;color:#991b1b;">
                    🚨 <span id="alertCountNum">0</span> Alert(s)
                </div>
            </div>
        </div>
    </x-slot>

    <div style="max-width:1280px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:24px;">

        <!-- STAT CARDS -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;">

            <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#60a5fa);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Total Appointments</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;">{{ $appointmentsCount }}</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">All time</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">📅</div>
            </div>

            <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#34d399);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Total Patients</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;">{{ $patientsCount }}</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">Under care</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">👥</div>
            </div>

            <div class="stat-card" style="background:linear-gradient(135deg,#ef4444,#f87171);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Critical Alerts</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;" id="alertCount">0</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">Live · This session</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">🚨</div>
            </div>

            <div class="stat-card" style="background:linear-gradient(135deg,#8b5cf6,#a78bfa);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;opacity:0.8;margin-bottom:8px;">Vitals Received</div>
                <div style="font-size:2.2rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace;" id="vitalsCount">0</div>
                <div style="font-size:0.72rem;opacity:0.7;margin-top:6px;">Live · This session</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:5rem;">📡</div>
            </div>

        </div>

        <!-- MAIN GRID: Alerts + Live Feed -->
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:20px;">

            <!-- ALERTS PANEL -->
            <div class="hc-card" style="padding:0;overflow:hidden;max-height:520px;display:flex;flex-direction:column;">
                <div style="padding:18px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
                    <div class="section-header" style="margin-bottom:0;">
                        <div class="section-icon" style="background:#fef2f2;">🚨</div>
                        <h3>Smart Alerts <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">Live</span></h3>
                    </div>
                    <button onclick="clearAlerts()" style="font-size:0.7rem;color:#94a3b8;background:none;border:none;cursor:pointer;padding:4px 8px;border-radius:6px;transition:background 0.15s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='none'">Clear</button>
                </div>
                <div id="alertsContainer" style="flex:1;overflow-y:auto;padding:12px;">
                    <div style="text-align:center;padding:32px 16px;color:#94a3b8;">
                        <div style="font-size:2rem;margin-bottom:8px;">🛡️</div>
                        <div style="font-size:0.85rem;">No active alerts</div>
                        <div style="font-size:0.7rem;margin-top:4px;">Monitoring all patients...</div>
                    </div>
                </div>
            </div>

            <!-- LIVE VITALS FEED TABLE -->
            <div class="hc-card" style="padding:0;overflow:hidden;max-height:520px;display:flex;flex-direction:column;">
                <div style="padding:18px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
                    <div class="section-header" style="margin-bottom:0;">
                        <div class="section-icon" style="background:#f0fdf4;">📡</div>
                        <h3>Live Patient Vitals <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">WebSocket Feed</span></h3>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;">
                        <div style="font-size:0.72rem;color:#94a3b8;font-family:'JetBrains Mono',monospace;" id="lastVitalTime">--</div>
                        <button onclick="clearVitals()" style="font-size:0.7rem;color:#94a3b8;background:none;border:none;cursor:pointer;padding:4px 8px;border-radius:6px;transition:background 0.15s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='none'">Clear</button>
                    </div>
                </div>
                <div style="flex:1;overflow-y:auto;">
                    <table class="vitals-table" style="width:100%;">
                        <thead style="position:sticky;top:0;z-index:1;">
                            <tr>
                                <th>Time</th>
                                <th>Patient</th>
                                <th>Vital</th>
                                <th>Reading</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="vitalsContainer">
                            <tr>
                                <td colspan="5" style="text-align:center;color:#94a3b8;padding:48px;font-style:italic;">
                                    <div style="font-size:1.5rem;margin-bottom:8px;">📡</div>
                                    Waiting for live data from patient devices...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- PATIENT VITALS OVERVIEW GRID -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 20px;border-bottom:1px solid #f1f5f9;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#eff6ff;">🏥</div>
                    <h3>Per-Patient Vitals Overview <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">Live</span></h3>
                </div>
            </div>
            <div id="patientVitalsGrid" style="padding:16px 20px;display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;">
                <div style="grid-column:1/-1;padding:40px;text-align:center;border:2px dashed #e2e8f0;border-radius:12px;color:#94a3b8;">
                    <div style="font-size:2rem;margin-bottom:8px;">👁️</div>
                    <div style="font-size:0.9rem;">Patient vitals will appear here as data arrives</div>
                </div>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;">
            <a href="{{ route('doctor.patients') }}" class="hc-card" style="padding:20px;text-decoration:none;display:flex;align-items:center;gap:14px;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#3b82f6,#60a5fa);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">👥</div>
                <div>
                    <div style="font-weight:700;color:#1e293b;font-size:0.9rem;">View Patients</div>
                    <div style="color:#64748b;font-size:0.75rem;">All {{ $patientsCount }} patients</div>
                </div>
                <svg style="margin-left:auto;color:#cbd5e1;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('doctor.appointments') }}" class="hc-card" style="padding:20px;text-decoration:none;display:flex;align-items:center;gap:14px;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#10b981,#34d399);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">📅</div>
                <div>
                    <div style="font-weight:700;color:#1e293b;font-size:0.9rem;">Appointments</div>
                    <div style="color:#64748b;font-size:0.75rem;">{{ $appointmentsCount }} scheduled</div>
                </div>
                <svg style="margin-left:auto;color:#cbd5e1;" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
            <div class="hc-card" style="padding:20px;display:flex;align-items:center;gap:14px;">
                <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#8b5cf6,#a78bfa);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">📡</div>
                <div>
                    <div style="font-weight:700;color:#1e293b;font-size:0.9rem;">WebSocket Status</div>
                    <div id="wsTextSmall" style="color:#64748b;font-size:0.75rem;">Connecting...</div>
                </div>
            </div>
        </div>

    </div>

    <!-- WebSocket Real-Time Script -->
    <script type="module">
        let vitalsLog = [];
        let alertsLog = [];
        let perPatientVitals = {};
        let totalVitalsCount = 0;
        const MAX_ENTRIES = 50;

        const wsStatusDot   = document.getElementById('wsStatusDot');
        const wsStatusText  = document.getElementById('wsStatusText');
        const wsStatusBadge = document.getElementById('wsStatusBadge');
        const navWsText     = document.getElementById('nav-ws-text');
        const wsTextSmall   = document.getElementById('wsTextSmall');

        const vitalConfig = {
            heart_rate:     { label: 'Heart Rate',     icon: '💓', unit: 'bpm',   low: 50,  high: 100, critHigh: 120, critLow: 40  },
            blood_pressure: { label: 'Blood Pressure', icon: '🫀', unit: 'mmHg',  low: null,high: null, critHigh: null,critLow: null },
            glucose:        { label: 'Glucose',        icon: '🩸', unit: 'mg/dL', low: 70,  high: 140, critHigh: 180, critLow: 55  },
            spo2:           { label: 'SpO₂',           icon: '🫁', unit: '%',     low: 95,  high: 100, critHigh: null,critLow: 90  },
            temperature:    { label: 'Temperature',    icon: '🌡️', unit: '°C',   low: 36.1,high: 37.2,critHigh: 38.5,critLow: 35  },
        };

        function setConnected(receiving = true) {
            wsStatusDot.className = 'pulse-dot green';
            wsStatusDot.style.cssText = 'width:8px;height:8px;flex-shrink:0;';
            wsStatusText.textContent = receiving ? 'Live — Receiving' : 'Connected — Waiting';
            wsStatusBadge.style.cssText = 'display:flex;align-items:center;gap:7px;padding:6px 14px;border-radius:999px;background:#f0fdf4;border:1px solid #bbf7d0;font-size:0.75rem;font-weight:700;color:#15803d;transition:all 0.5s;';
            if(navWsText) navWsText.textContent = receiving ? 'Live' : 'Connected';
            if(wsTextSmall) wsTextSmall.textContent = receiving ? '🟢 Live — receiving vitals' : '🟢 Connected — waiting for data';
            document.getElementById('nav-ws-status').style.cssText = 'display:flex;align-items:center;gap:6px;padding:5px 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:999px;font-size:0.72rem;font-weight:600;color:#15803d;transition:all 0.3s;';
        }

        function getStatus(type, value) {
            const cfg = vitalConfig[type];
            if (!cfg || type === 'blood_pressure') return { label: 'Recorded', cls: 'badge-neutral' };
            const v = parseFloat(value);
            if (cfg.critHigh && v > cfg.critHigh) return { label: '⚠️ Crit Hi', cls: 'badge-danger' };
            if (cfg.critLow  && v < cfg.critLow)  return { label: '⚠️ Crit Lo', cls: 'badge-danger' };
            if (cfg.high && v > cfg.high)          return { label: '↑ High', cls: 'badge-warning' };
            if (cfg.low  && v < cfg.low)           return { label: '↓ Low',  cls: 'badge-warning' };
            return { label: '✓ Normal', cls: 'badge-success' };
        }

        // Listen for vitals
        window.Echo.channel('vitals')
            .listen('VitalRecorded', (e) => {
                setConnected(true);
                totalVitalsCount++;
                document.getElementById('vitalsCount').textContent = totalVitalsCount;
                document.getElementById('vitalsCount').classList.add('value-flash');
                setTimeout(() => document.getElementById('vitalsCount').classList.remove('value-flash'), 400);
                document.getElementById('lastVitalTime').textContent = new Date().toLocaleTimeString();

                vitalsLog.unshift(e);
                if (vitalsLog.length > MAX_ENTRIES) vitalsLog.pop();

                // Per-patient tracking
                if (!perPatientVitals[e.patient_id]) {
                    perPatientVitals[e.patient_id] = { name: e.patient_name, vitals: {} };
                }
                perPatientVitals[e.patient_id].vitals[e.device_type] = {
                    value: e.value, recorded_at: e.recorded_at
                };

                renderVitals();
                renderPatientGrid();
            });

        // Listen for alerts
        window.Echo.channel('alerts')
            .listen('AlertTriggered', (e) => {
                alertsLog.unshift(e);
                if (alertsLog.length > MAX_ENTRIES) alertsLog.pop();

                const count = alertsLog.length;
                document.getElementById('alertCount').textContent = count;
                document.getElementById('alertCount').classList.add('value-flash');
                setTimeout(() => document.getElementById('alertCount').classList.remove('value-flash'), 400);

                document.getElementById('alertCountBubble').style.display = 'flex';
                document.getElementById('alertCountNum').textContent = count;

                // Sound-like visual flash
                document.body.style.outline = '4px solid #ef4444';
                setTimeout(() => document.body.style.outline = 'none', 300);

                renderAlerts();
            });

        function renderVitals() {
            const container = document.getElementById('vitalsContainer');
            let html = '';
            vitalsLog.forEach((v, i) => {
                const isNew = i === 0;
                const cfg = vitalConfig[v.device_type] || { label: v.device_type, icon: '📊', unit: '' };
                const status = getStatus(v.device_type, v.value);
                html += `<tr class="${isNew ? 'new-row' : ''}">
                    <td style="font-family:'JetBrains Mono',monospace;font-size:0.72rem;color:#64748b;">${new Date(v.recorded_at).toLocaleTimeString()}</td>
                    <td style="font-weight:600;color:#1e293b;font-size:0.85rem;">${v.patient_name}</td>
                    <td><span style="font-size:0.9rem;">${cfg.icon}</span> <span style="font-size:0.8rem;color:#475569;">${cfg.label}</span></td>
                    <td style="font-weight:800;font-family:'JetBrains Mono',monospace;color:#1e293b;">${v.value} <span style="font-size:0.7rem;font-weight:400;color:#94a3b8;">${cfg.unit}</span></td>
                    <td><span class="hc-badge ${status.cls}" style="font-size:0.65rem;">${status.label}</span></td>
                </tr>`;
            });
            container.innerHTML = html;
        }

        function renderAlerts() {
            const container = document.getElementById('alertsContainer');
            if (alertsLog.length === 0) {
                container.innerHTML = `<div style="text-align:center;padding:32px 16px;color:#94a3b8;"><div style="font-size:2rem;margin-bottom:8px;">🛡️</div><div style="font-size:0.85rem;">No active alerts</div></div>`;
                return;
            }
            let html = '';
            alertsLog.forEach((a, i) => {
                const isNew = i === 0;
                html += `<div class="alert-badge critical" style="margin-bottom:8px;${isNew ? 'animation:slideInRight 0.4s ease;' : ''}">
                    <div style="font-size:1.2rem;flex-shrink:0;">🚨</div>
                    <div style="flex:1;">
                        <div style="font-weight:700;font-size:0.8rem;color:#991b1b;">${a.patient_name}</div>
                        <div style="font-size:0.75rem;color:#b91c1c;margin-top:2px;">${a.message}</div>
                        <div style="font-size:0.65rem;color:#f87171;margin-top:4px;font-family:'JetBrains Mono',monospace;">${new Date(a.created_at).toLocaleTimeString()}</div>
                    </div>
                </div>`;
            });
            container.innerHTML = html;
        }

        function renderPatientGrid() {
            const grid = document.getElementById('patientVitalsGrid');
            if (Object.keys(perPatientVitals).length === 0) return;
            let html = '';
            for (const [pid, pData] of Object.entries(perPatientVitals)) {
                html += `<div class="hc-card" style="padding:16px;border:1px solid #e2e8f0;">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
                        <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6366f1,#ec4899);display:flex;align-items:center;justify-content:center;font-size:1rem;color:#fff;font-weight:800;">${pData.name.charAt(0).toUpperCase()}</div>
                        <div>
                            <div style="font-weight:700;color:#1e293b;font-size:0.875rem;">${pData.name}</div>
                            <div style="font-size:0.7rem;color:#94a3b8;">Patient #${pid}</div>
                        </div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:6px;">`;
                for (const [dtype, vdata] of Object.entries(pData.vitals)) {
                    const cfg = vitalConfig[dtype] || { label: dtype, icon: '📊', unit: '' };
                    const status = getStatus(dtype, vdata.value);
                    html += `<div style="display:flex;align-items:center;justify-content:space-between;padding:7px 10px;background:#f8fafc;border-radius:8px;">
                        <span style="font-size:0.8rem;color:#475569;">${cfg.icon} ${cfg.label}</span>
                        <div style="display:flex;align-items:center;gap:6px;">
                            <span style="font-weight:700;font-family:'JetBrains Mono',monospace;font-size:0.85rem;color:#1e293b;">${vdata.value}</span>
                            <span class="hc-badge ${status.cls}" style="font-size:0.6rem;">${status.label}</span>
                        </div>
                    </div>`;
                }
                html += `</div></div>`;
            }
            grid.innerHTML = html;
        }

        window.clearAlerts = function() {
            alertsLog = [];
            renderAlerts();
            document.getElementById('alertCount').textContent = '0';
            document.getElementById('alertCountBubble').style.display = 'none';
        };

        window.clearVitals = function() {
            vitalsLog = [];
            renderVitals();
        };

        setTimeout(() => {
            if (wsStatusText.textContent === 'Connecting...') setConnected(false);
        }, 3000);
    </script>
</x-app-layout>
