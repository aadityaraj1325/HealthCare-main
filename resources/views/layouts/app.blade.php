<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Smart Healthcare System - Real-time patient monitoring, appointments and ICU live vitals">

        <title>{{ config('app.name', 'HealthCare') }} — Smart Health Platform</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary: #6366f1;
                --primary-dark: #4f46e5;
                --secondary: #ec4899;
                --success: #10b981;
                --warning: #f59e0b;
                --danger: #ef4444;
                --info: #3b82f6;
                --bg-main: #f0f2f8;
                --card-bg: #ffffff;
                --text-primary: #111827;
                --text-muted: #6b7280;
                --border: #e5e7eb;
            }

            * { box-sizing: border-box; }

            body {
                font-family: 'Inter', sans-serif;
                background: var(--bg-main);
                color: var(--text-primary);
            }

            /* ===== NAVBAR ===== */
            .hc-nav {
                background: #ffffff;
                border-bottom: 1px solid #e5e7eb;
                box-shadow: 0 1px 3px rgba(0,0,0,0.06);
                position: sticky;
                top: 0;
                z-index: 100;
            }

            /* ===== CARDS ===== */
            .hc-card {
                background: #ffffff;
                border-radius: 16px;
                box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 4px 16px rgba(0,0,0,0.04);
                border: 1px solid rgba(0,0,0,0.04);
                transition: box-shadow 0.2s, transform 0.2s;
            }
            .hc-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.10); }

            /* ===== VITAL CARDS ===== */
            .vital-card {
                border-radius: 16px;
                padding: 20px;
                position: relative;
                overflow: hidden;
                transition: transform 0.2s, box-shadow 0.2s;
                cursor: default;
            }
            .vital-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,0.12); }
            .vital-card .vital-value {
                font-size: 2.5rem;
                font-weight: 800;
                font-family: 'JetBrains Mono', monospace;
                line-height: 1;
            }
            .vital-card .vital-label { font-size: 0.75rem; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase; opacity: 0.75; }
            .vital-card .vital-unit { font-size: 0.9rem; font-weight: 500; opacity: 0.65; margin-left: 4px; }
            .vital-card .vital-time { font-size: 0.7rem; opacity: 0.55; margin-top: 8px; font-family: 'JetBrains Mono', monospace; }

            .vital-card.heart_rate  { background: linear-gradient(135deg, #fff0f6, #ffe4ef); border: 1px solid #fbc2d4; }
            .vital-card.blood_pressure { background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 1px solid #bfdbfe; }
            .vital-card.glucose     { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 1px solid #bbf7d0; }
            .vital-card.spo2        { background: linear-gradient(135deg, #fff7ed, #ffedd5); border: 1px solid #fed7aa; }
            .vital-card.temperature { background: linear-gradient(135deg, #faf5ff, #ede9fe); border: 1px solid #ddd6fe; }

            .vital-card.heart_rate .vital-value  { color: #be185d; }
            .vital-card.blood_pressure .vital-value { color: #1d4ed8; }
            .vital-card.glucose .vital-value     { color: #15803d; }
            .vital-card.spo2 .vital-value        { color: #c2410c; }
            .vital-card.temperature .vital-value { color: #7c3aed; }

            /* ===== STAT CARDS ===== */
            .stat-card {
                border-radius: 16px;
                padding: 24px;
                position: relative;
                overflow: hidden;
                transition: transform 0.2s;
            }
            .stat-card:hover { transform: translateY(-2px); }

            /* ===== ALERT BADGES ===== */
            .alert-badge {
                padding: 12px 16px;
                border-radius: 12px;
                display: flex;
                align-items: flex-start;
                gap: 12px;
                animation: slideInRight 0.4s ease;
            }
            .alert-badge.critical { background: linear-gradient(135deg, #fef2f2, #fee2e2); border: 1px solid #fca5a5; }
            .alert-badge.warning  { background: linear-gradient(135deg, #fffbeb, #fef3c7); border: 1px solid #fcd34d; }

            /* ===== VITALS TABLE ===== */
            .vitals-table { width: 100%; border-collapse: separate; border-spacing: 0; }
            .vitals-table th { background: #f8fafc; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: #64748b; padding: 12px 16px; }
            .vitals-table td { padding: 14px 16px; border-bottom: 1px solid #f1f5f9; font-size: 0.875rem; }
            .vitals-table tr:last-child td { border-bottom: none; }
            .vitals-table tr.new-row td { background: linear-gradient(135deg, #f0fdf4, #dcfce7); animation: flashRow 1s ease; }

            /* ===== PULSE DOT ===== */
            .pulse-dot {
                width: 10px; height: 10px; border-radius: 50%;
                display: inline-block; position: relative;
            }
            .pulse-dot::after {
                content: '';
                position: absolute; top: -3px; left: -3px;
                width: 16px; height: 16px;
                border-radius: 50%;
                animation: pulsering 1.5s infinite;
            }
            .pulse-dot.green { background: #10b981; }
            .pulse-dot.green::after { background: rgba(16,185,129,0.3); }
            .pulse-dot.yellow { background: #f59e0b; }
            .pulse-dot.yellow::after { background: rgba(245,158,11,0.3); }
            .pulse-dot.red { background: #ef4444; }
            .pulse-dot.red::after { background: rgba(239,68,68,0.3); }

            /* ===== HEARTBEAT LINE ===== */
            .heartbeat-line {
                position: absolute;
                bottom: 0; left: 0; right: 0;
                height: 40px;
                opacity: 0.25;
            }

            /* ===== ANIMATIONS ===== */
            @keyframes pulsering {
                0% { transform: scale(0.8); opacity: 1; }
                80%, 100% { transform: scale(2.2); opacity: 0; }
            }
            @keyframes slideInRight {
                from { opacity: 0; transform: translateX(20px); }
                to   { opacity: 1; transform: translateX(0); }
            }
            @keyframes flashRow {
                0%   { background: #bbf7d0; }
                100% { background: transparent; }
            }
            @keyframes countUp {
                from { transform: scale(1.4); opacity: 0.4; }
                to   { transform: scale(1); opacity: 1; }
            }
            .value-flash { animation: countUp 0.4s ease; }

            /* ===== FORM INPUTS ===== */
            .hc-input {
                width: 100%;
                border: 1.5px solid #e5e7eb;
                border-radius: 10px;
                padding: 10px 14px;
                font-size: 0.875rem;
                font-family: 'Inter', sans-serif;
                transition: border-color 0.2s, box-shadow 0.2s;
                outline: none;
                background: #fafafa;
                color: var(--text-primary);
            }
            .hc-input:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
                background: #fff;
            }

            /* ===== BUTTONS ===== */
            .hc-btn {
                display: inline-flex; align-items: center; justify-content: center; gap: 8px;
                padding: 10px 20px;
                border-radius: 10px;
                font-size: 0.875rem;
                font-weight: 600;
                font-family: 'Inter', sans-serif;
                cursor: pointer;
                transition: all 0.2s;
                border: none;
            }
            .hc-btn-primary { background: var(--primary); color: #fff; }
            .hc-btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,0.3); }
            .hc-btn-success { background: var(--success); color: #fff; }
            .hc-btn-success:hover { background: #059669; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
            .hc-btn-danger { background: var(--danger); color: #fff; }
            .hc-btn-danger:hover { background: #dc2626; transform: translateY(-1px); }
            .hc-btn-outline { background: transparent; color: var(--primary); border: 1.5px solid var(--primary); }
            .hc-btn-outline:hover { background: var(--primary); color: #fff; }

            /* ===== SECTION HEADERS ===== */
            .section-header {
                display: flex; align-items: center; gap: 10px;
                margin-bottom: 20px;
            }
            .section-header h3 { font-size: 1rem; font-weight: 700; color: #1e293b; margin: 0; }
            .section-icon {
                width: 36px; height: 36px; border-radius: 10px;
                display: flex; align-items: center; justify-content: center;
                font-size: 1.1rem;
            }

            /* ===== BADGE ===== */
            .hc-badge {
                display: inline-flex; align-items: center;
                padding: 3px 10px; border-radius: 999px;
                font-size: 0.7rem; font-weight: 700; letter-spacing: 0.04em;
            }
            .badge-success { background: #dcfce7; color: #15803d; }
            .badge-warning { background: #fef3c7; color: #92400e; }
            .badge-danger  { background: #fee2e2; color: #991b1b; }
            .badge-info    { background: #dbeafe; color: #1e40af; }
            .badge-neutral { background: #f1f5f9; color: #475569; }

            /* ===== SCROLLBAR ===== */
            ::-webkit-scrollbar { width: 6px; height: 6px; }
            ::-webkit-scrollbar-track { background: #f1f5f9; }
            ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
            ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

            /* ===== CHART MINI ===== */
            .mini-chart { height: 40px; display: flex; align-items: flex-end; gap: 3px; }
            .mini-chart-bar {
                flex: 1; border-radius: 3px 3px 0 0;
                min-height: 4px; max-height: 100%;
                transition: height 0.5s ease;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen" style="background: var(--bg-main);">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header style="background: #fff; border-bottom: 1px solid #e5e7eb;">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
