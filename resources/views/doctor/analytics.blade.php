<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;letter-spacing:-0.02em;">📈 Analytics & Insights</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">System-wide health analytics, patient performance & AI risk overview</p>
            </div>
            <button onclick="loadAllCharts()" class="hc-btn hc-btn-primary">🔄 Refresh Data</button>
        </div>
    </x-slot>

    <div style="max-width:1280px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:24px;">

        <!-- SUMMARY STATS -->
        <div id="summaryStats" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;">
            <div class="stat-card" style="background:linear-gradient(135deg,#3b82f6,#60a5fa);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;opacity:0.8;text-transform:uppercase;margin-bottom:6px;">Total Patients</div>
                <div style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;" id="summaryPatients">--</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:4rem;">👥</div>
            </div>
            <div class="stat-card" style="background:linear-gradient(135deg,#ef4444,#f87171);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;opacity:0.8;text-transform:uppercase;margin-bottom:6px;">Total Alerts</div>
                <div style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;" id="summaryAlerts">--</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:4rem;">🚨</div>
            </div>
            <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#34d399);color:#fff;">
                <div style="font-size:0.7rem;font-weight:700;opacity:0.8;text-transform:uppercase;margin-bottom:6px;">Vitals Recorded</div>
                <div style="font-size:2rem;font-weight:800;font-family:'JetBrains Mono',monospace;" id="summaryVitals">--</div>
                <div style="position:absolute;right:-10px;bottom:-10px;opacity:0.15;font-size:4rem;">📡</div>
            </div>
        </div>

        <!-- CHARTS GRID -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

            <!-- Vitals Per Day -->
            <div class="hc-card" style="padding:20px;">
                <div class="section-header">
                    <div class="section-icon" style="background:#f0fdf4;">📡</div>
                    <h3>Vitals Recorded Per Day <span style="font-size:0.7rem;color:#9ca3af;">(Last 7 Days)</span></h3>
                </div>
                <div style="position:relative;height:220px;"><canvas id="vitalsPerDayChart"></canvas></div>
            </div>

            <!-- Alerts Per Day -->
            <div class="hc-card" style="padding:20px;">
                <div class="section-header">
                    <div class="section-icon" style="background:#fef2f2;">🚨</div>
                    <h3>Alerts Triggered Per Day <span style="font-size:0.7rem;color:#9ca3af;">(Last 7 Days)</span></h3>
                </div>
                <div style="position:relative;height:220px;"><canvas id="alertsPerDayChart"></canvas></div>
            </div>

            <!-- Appointments by Status -->
            <div class="hc-card" style="padding:20px;">
                <div class="section-header">
                    <div class="section-icon" style="background:#eff6ff;">📅</div>
                    <h3>Appointments by Status</h3>
                </div>
                <div style="position:relative;height:220px;"><canvas id="appointmentsChart"></canvas></div>
            </div>

            <!-- Vitals by Device -->
            <div class="hc-card" style="padding:20px;">
                <div class="section-header">
                    <div class="section-icon" style="background:#fdf4ff;">📊</div>
                    <h3>Vitals by Device Type <span style="font-size:0.7rem;color:#9ca3af;">(30 Days)</span></h3>
                </div>
                <div style="position:relative;height:220px;"><canvas id="deviceChart"></canvas></div>
            </div>
        </div>

        <!-- AI RISK OVERVIEW (ALL PATIENTS) -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#fdf4ff;">🧠</div>
                    <h3>AI Risk Predictions — All Patients</h3>
                </div>
                <button onclick="loadRiskPredictions()" class="hc-btn" style="font-size:0.75rem;padding:6px 14px;background:#f1f5f9;color:#374151;">Refresh</button>
            </div>
            <div id="riskGrid" style="padding:16px 24px;display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;">
                <div style="grid-column:1/-1;padding:40px;text-align:center;border:2px dashed #e2e8f0;border-radius:12px;color:#94a3b8;">
                    Loading risk predictions...
                </div>
            </div>
        </div>

        <!-- EMERGENCY SOS PANEL -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#fef2f2;">🆘</div>
                    <h3>Active Emergency Alerts</h3>
                </div>
            </div>
            <div id="emergencyList" style="padding:16px 24px;">
                <div style="padding:24px;text-align:center;color:#94a3b8;font-size:0.875rem;">
                    <div style="font-size:2rem;margin-bottom:6px;">🛡️</div>
                    No active emergencies
                </div>
            </div>
        </div>

        <!-- IoT SIMULATOR -->
        <div class="hc-card" style="padding:24px;">
            <div class="section-header">
                <div class="section-icon" style="background:#f0fdf4;">⌚</div>
                <h3>Wearable IoT Device Simulator</h3>
            </div>
            <p style="font-size:0.8rem;color:#94a3b8;margin-bottom:16px;">
                Simulates smartwatch, fitness band & medical sensor data streams. In production, use:<br>
                <code style="background:#f8fafc;padding:2px 6px;border-radius:4px;font-size:0.75rem;color:#6366f1;">php artisan iot:simulate --interval=5 --continuous</code>
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;margin-bottom:16px;">
                <div style="padding:12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;text-align:center;">
                    <div style="font-size:1.2rem;">⌚</div>
                    <div style="font-size:0.75rem;font-weight:600;color:#15803d;margin-top:4px;">Smartwatch</div>
                    <div style="font-size:0.65rem;color:#6b7280;">HR + SpO₂</div>
                </div>
                <div style="padding:12px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;text-align:center;">
                    <div style="font-size:1.2rem;">📟</div>
                    <div style="font-size:0.75rem;font-weight:600;color:#1d4ed8;margin-top:4px;">Fitness Band</div>
                    <div style="font-size:0.65rem;color:#6b7280;">Steps + Temp</div>
                </div>
                <div style="padding:12px;background:#fdf4ff;border:1px solid #e9d5ff;border-radius:10px;text-align:center;">
                    <div style="font-size:1.2rem;">🩺</div>
                    <div style="font-size:0.75rem;font-weight:600;color:#7c3aed;margin-top:4px;">Medical Sensor</div>
                    <div style="font-size:0.65rem;color:#6b7280;">BP + Glucose</div>
                </div>
            </div>
            <div style="background:#1e293b;border-radius:10px;padding:16px;font-family:'JetBrains Mono',monospace;font-size:0.75rem;color:#94a3b8;overflow-x:auto;">
                <span style="color:#10b981;">$</span> php artisan iot:simulate <span style="color:#f59e0b;">--rounds=3 --interval=2</span><br>
                <span style="color:#6366f1;">⠦</span> Simulating vitals for: <span style="color:#60a5fa;">sunny tyagi</span> (ID: 1)<br>
                &nbsp;&nbsp;&nbsp;💓 Heart Rate Monitor: <span style="color:#f472b6;">82</span> ✓ SENT<br>
                &nbsp;&nbsp;&nbsp;🩺 Smart BP Cuff: <span style="color:#60a5fa;">118/76</span> ✓ SENT<br>
                &nbsp;&nbsp;&nbsp;🩸 CGM Sensor: <span style="color:#34d399;">95.3</span> ✓ SENT<br>
                <span style="color:#10b981;">✅ Simulation complete!</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
    let charts = {};

    async function loadAllCharts() {
        try {
            const res  = await fetch('/doctor/analytics/stats');
            const data = await res.json();

            // Update summary
            document.getElementById('summaryPatients').textContent = data.totalPatients;
            document.getElementById('summaryAlerts').textContent   = data.totalAlerts;
            document.getElementById('summaryVitals').textContent   = data.totalVitals;

            // Vitals Per Day
            renderLineChart('vitalsPerDayChart', {
                labels: data.vitalsPerDay.map(d => d.date),
                datasets: [{ label: 'Vitals', data: data.vitalsPerDay.map(d => d.count),
                    borderColor:'#10b981', backgroundColor:'rgba(16,185,129,0.1)', tension:0.4, fill:true, borderWidth:2 }]
            });

            // Alerts Per Day
            renderLineChart('alertsPerDayChart', {
                labels: data.alertsPerDay.map(d => d.date),
                datasets: [{ label: 'Alerts', data: data.alertsPerDay.map(d => d.count),
                    borderColor:'#ef4444', backgroundColor:'rgba(239,68,68,0.1)', tension:0.4, fill:true, borderWidth:2 }]
            });

            // Appointments by Status
            const apptLabels = Object.keys(data.appointmentsByStatus);
            const apptColors = { pending:'#f59e0b', confirmed:'#10b981', cancelled:'#ef4444', completed:'#6366f1' };
            renderDoughnutChart('appointmentsChart', {
                labels: apptLabels.map(l => l.charAt(0).toUpperCase()+l.slice(1)),
                datasets: [{
                    data: Object.values(data.appointmentsByStatus),
                    backgroundColor: apptLabels.map(l => apptColors[l] || '#94a3b8'),
                    borderWidth: 0, hoverOffset: 8,
                }]
            });

            // Device chart
            const devLabels = data.vitalsByDevice.map(d => d.device);
            const devColors = ['#ec4899','#3b82f6','#10b981','#f59e0b','#8b5cf6'];
            renderBarChart('deviceChart', {
                labels: devLabels,
                datasets: [{ label: 'Readings', data: data.vitalsByDevice.map(d => d.count),
                    backgroundColor: devColors, borderRadius: 8, }]
            });

        } catch(e) { console.error('Analytics load failed:', e); }
    }

    function renderLineChart(id, chartData) {
        if (charts[id]) charts[id].destroy();
        charts[id] = new Chart(document.getElementById(id).getContext('2d'), {
            type: 'line', data: chartData,
            options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{display:false} },
                scales:{ x:{grid:{color:'#f1f5f9'},ticks:{color:'#94a3b8',font:{size:10}}}, y:{grid:{color:'#f1f5f9'},ticks:{color:'#94a3b8'}} } }
        });
    }

    function renderDoughnutChart(id, chartData) {
        if (charts[id]) charts[id].destroy();
        charts[id] = new Chart(document.getElementById(id).getContext('2d'), {
            type: 'doughnut', data: chartData,
            options: { responsive:true, maintainAspectRatio:false, cutout:'60%',
                plugins:{ legend:{ position:'right', labels:{font:{size:11},color:'#374151',boxWidth:12 } } } }
        });
    }

    function renderBarChart(id, chartData) {
        if (charts[id]) charts[id].destroy();
        charts[id] = new Chart(document.getElementById(id).getContext('2d'), {
            type: 'bar', data: chartData,
            options: { responsive:true, maintainAspectRatio:false, plugins:{ legend:{display:false} },
                scales:{ x:{grid:{display:false},ticks:{color:'#94a3b8',font:{size:10}}}, y:{grid:{color:'#f1f5f9'},ticks:{color:'#94a3b8'}} } }
        });
    }

    async function loadRiskPredictions() {
        const grid = document.getElementById('riskGrid');
        try {
            const res  = await fetch('/doctor/risk-predictions');
            const data = await res.json();
            if (!data.predictions.length) {
                grid.innerHTML = '<div style="grid-column:1/-1;padding:32px;text-align:center;color:#94a3b8;">No high-risk predictions found. Patients appear healthy.</div>';
                return;
            }
            const colors  = { medium:'#f59e0b', high:'#ef4444', critical:'#7f1d1d' };
            const bgColors= { medium:'#fffbeb', high:'#fef2f2', critical:'#fef2f2' };
            const icons   = { heart_disease:'❤️', diabetes:'🩸', hypertension:'🫀', respiratory:'🫁' };

            grid.innerHTML = data.predictions.map(p => `
            <div style="border-radius:14px;padding:16px;background:${bgColors[p.risk_level]||'#f8fafc'};border:1.5px solid ${colors[p.risk_level]||'#e2e8f0'}22;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;">
                    <span style="font-size:1rem;">${icons[p.risk_type]||'📊'}</span>
                    <div>
                        <div style="font-weight:700;font-size:0.8rem;color:#1e293b;">${p.patient?.user?.name||'Unknown'}</div>
                        <div style="font-size:0.65rem;color:#94a3b8;">${p.risk_type.replace('_',' ')}</div>
                    </div>
                    <span style="margin-left:auto;padding:3px 10px;border-radius:999px;background:${colors[p.risk_level]||'#94a3b8'};color:#fff;font-size:0.65rem;font-weight:800;text-transform:uppercase;">${p.risk_level}</span>
                </div>
                <div style="height:5px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin-bottom:8px;">
                    <div style="height:100%;width:${Math.min(100,p.risk_score)}%;background:${colors[p.risk_level]||'#94a3b8'};border-radius:999px;"></div>
                </div>
                <div style="font-size:0.72rem;color:#374151;border-left:3px solid ${colors[p.risk_level]||'#94a3b8'};padding-left:8px;">${p.recommendation}</div>
            </div>`).join('');
        } catch(e) {
            grid.innerHTML = '<div style="grid-column:1/-1;padding:24px;color:#ef4444;text-align:center;">Failed to load predictions.</div>';
        }
    }

    async function loadEmergencies() {
        try {
            const res  = await fetch('/doctor/emergencies');
            const data = await res.json();
            const list = document.getElementById('emergencyList');

            if (!data.emergencies.length) {
                list.innerHTML = '<div style="padding:24px;text-align:center;color:#94a3b8;font-size:0.875rem;"><div style="font-size:2rem;margin-bottom:6px;">🛡️</div>No active emergencies</div>';
                return;
            }

            list.innerHTML = data.emergencies.map(e => `
            <div style="padding:16px;background:#fef2f2;border:1px solid #fca5a5;border-radius:12px;margin-bottom:10px;display:flex;align-items:center;gap:12px;">
                <div style="font-size:2rem;">🆘</div>
                <div style="flex:1;">
                    <div style="font-weight:700;color:#991b1b;">${e.patient?.user?.name||'Unknown Patient'}</div>
                    <div style="font-size:0.8rem;color:#b91c1c;">${e.address}</div>
                    <div style="font-size:0.72rem;color:#f87171;margin-top:4px;">📍 ${e.latitude}, ${e.longitude}</div>
                </div>
                <div style="display:flex;gap:8px;">
                    <a href="https://maps.google.com/?q=${e.latitude},${e.longitude}" target="_blank" class="hc-btn" style="font-size:0.75rem;padding:6px 12px;background:#3b82f6;color:#fff;">🗺️ Map</a>
                    <button onclick="resolveEmergency(${e.id})" class="hc-btn" style="font-size:0.75rem;padding:6px 12px;background:#10b981;color:#fff;">✓ Resolve</button>
                </div>
            </div>`).join('');
        } catch(e) {}
    }

    async function resolveEmergency(id) {
        await fetch(`/doctor/emergencies/${id}/resolve`, {
            method: 'PATCH',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
        });
        loadEmergencies();
    }

    // Listen for new SOS
    window.Echo.channel('emergency').listen('EmergencyAlertBroadcast', (e) => {
        document.body.style.outline = '4px solid #ef4444';
        setTimeout(() => document.body.style.outline = 'none', 500);
        alert(`🆘 EMERGENCY!\n${e.patient_name} needs help!\nLocation: ${e.address}\nView on Maps: ${e.maps_url}`);
        loadEmergencies();
    });

    loadAllCharts();
    loadRiskPredictions();
    loadEmergencies();
    </script>
</x-app-layout>
