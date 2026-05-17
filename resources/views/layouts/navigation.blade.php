<nav x-data="{ open: false }" class="hc-nav">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 shrink-0">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#6366f1,#ec4899);display:flex;align-items:center;justify-content:center;">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <span style="font-weight:800;font-size:1.05rem;color:#1e293b;letter-spacing:-0.02em;">Health<span style="color:#6366f1;">Care</span></span>
                </a>

                <!-- Navigation Links -->
                <div class="hidden sm:flex items-center gap-0.5">
                    @if(Auth::user()->role === 'doctor')
                        <a href="{{ route('doctor.dashboard') }}"   class="nav-link {{ request()->routeIs('doctor.dashboard')    ? 'nav-link-active' : '' }}">📊 Dashboard</a>
                        <a href="{{ route('doctor.patients') }}"    class="nav-link {{ request()->routeIs('doctor.patients')     ? 'nav-link-active' : '' }}">👥 Patients</a>
                        <a href="{{ route('doctor.appointments') }}" class="nav-link {{ request()->routeIs('doctor.appointments')? 'nav-link-active' : '' }}">📅 Appointments</a>
                        <a href="{{ route('doctor.records.index') }}" class="nav-link {{ request()->routeIs('doctor.records*')  ? 'nav-link-active' : '' }}">⛓️ Records</a>
                        <a href="{{ route('doctor.analytics') }}"   class="nav-link {{ request()->routeIs('doctor.analytics*')  ? 'nav-link-active' : '' }}">📈 Analytics</a>
                        <a href="{{ route('doctor.chat') }}"        class="nav-link {{ request()->routeIs('doctor.chat*')       ? 'nav-link-active' : '' }}" style="position:relative;">
                            💬 Chat
                            <span id="navChatBadge" style="display:none;position:absolute;top:4px;right:4px;width:8px;height:8px;background:#ef4444;border-radius:50%;border:1.5px solid #fff;"></span>
                        </a>
                    @elseif(Auth::user()->role === 'patient')
                        <a href="{{ route('patient.dashboard') }}"   class="nav-link {{ request()->routeIs('patient.dashboard')   ? 'nav-link-active' : '' }}">📊 Dashboard</a>
                        <a href="{{ route('patient.appointments') }}" class="nav-link {{ request()->routeIs('patient.appointments')? 'nav-link-active' : '' }}">📅 Appointments</a>
                        <a href="{{ route('patient.medical.records') }}" class="nav-link {{ request()->routeIs('patient.medical*') ? 'nav-link-active' : '' }}">⛓️ Records</a>
                        <a href="{{ route('patient.analytics') }}"   class="nav-link {{ request()->routeIs('patient.analytics*') ? 'nav-link-active' : '' }}">📈 Analytics</a>
                        <a href="{{ route('patient.chat') }}"        class="nav-link {{ request()->routeIs('patient.chat*')      ? 'nav-link-active' : '' }}" style="position:relative;">
                            💬 Chat
                            <span id="navChatBadge" style="display:none;position:absolute;top:4px;right:4px;width:8px;height:8px;background:#ef4444;border-radius:50%;border:1.5px solid #fff;"></span>
                        </a>
                    @elseif(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.hospitals.index') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : '' }}">🏥 Hospital Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                    @endif
                </div>
            </div>

            <!-- Right side -->
            <div class="hidden sm:flex items-center gap-3">
                <!-- WS Live Status -->
                <div id="nav-ws-status" style="display:flex;align-items:center;gap:6px;padding:5px 12px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:999px;font-size:0.72rem;font-weight:600;color:#15803d;transition:all 0.3s;">
                    <span class="pulse-dot green" style="width:7px;height:7px;flex-shrink:0;"></span>
                    <span id="nav-ws-text">Connected</span>
                </div>

                <!-- Emergency SOS (patient only) -->
                @if(Auth::user()->role === 'patient')
                <button id="navSosBtn" onclick="triggerEmergencySOS()" style="padding:5px 14px;border-radius:999px;background:#fef2f2;border:1.5px solid #fca5a5;font-size:0.75rem;font-weight:700;color:#991b1b;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:6px;" onmouseover="this.style.background='#ef4444';this.style.color='#fff'" onmouseout="this.style.background='#fef2f2';this.style.color='#991b1b'">
                    🆘 SOS
                </button>
                @endif

                <!-- Role badge -->
                <div style="padding:4px 12px;border-radius:999px;background:{{ Auth::user()->role === 'doctor' ? '#eff6ff' : '#fdf4ff' }};color:{{ Auth::user()->role === 'doctor' ? '#1d4ed8' : '#7c3aed' }};font-size:0.72rem;font-weight:700;letter-spacing:0.04em;text-transform:uppercase;border:1px solid {{ Auth::user()->role === 'doctor' ? '#bfdbfe' : '#e9d5ff' }};">
                    {{ ucfirst(Auth::user()->role ?? 'user') }}
                </div>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button style="display:flex;align-items:center;gap:8px;padding:6px 12px;border:1.5px solid #e5e7eb;border-radius:10px;background:#fff;cursor:pointer;transition:all 0.2s;font-size:0.875rem;font-weight:600;color:#374151;">
                            <div style="width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,#6366f1,#ec4899);display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:800;color:#fff;">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            {{ Auth::user()->name }}
                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <div style="display:flex;align-items:center;gap:8px;">⚙️ Profile Settings</div>
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                <div style="display:flex;align-items:center;gap:8px;color:#ef4444;">🔓 Log Out</div>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" style="padding:8px;border-radius:8px;background:transparent;border:none;cursor:pointer;">
                    <svg class="h-6 w-6" stroke="#374151" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" style="border-top:1px solid #e5e7eb;padding:12px 16px;">
        @if(Auth::user()->role === 'doctor')
            <a href="{{ route('doctor.dashboard') }}"    class="mobile-nav-link">📊 Dashboard</a>
            <a href="{{ route('doctor.patients') }}"     class="mobile-nav-link">👥 Patients</a>
            <a href="{{ route('doctor.appointments') }}" class="mobile-nav-link">📅 Appointments</a>
            <a href="{{ route('doctor.analytics') }}"    class="mobile-nav-link">📈 Analytics</a>
            <a href="{{ route('doctor.chat') }}"         class="mobile-nav-link">💬 Chat</a>
        @elseif(Auth::user()->role === 'patient')
            <a href="{{ route('patient.dashboard') }}"    class="mobile-nav-link">📊 Dashboard</a>
            <a href="{{ route('patient.appointments') }}" class="mobile-nav-link">📅 Appointments</a>
            <a href="{{ route('patient.analytics') }}"   class="mobile-nav-link">📈 Analytics</a>
            <a href="{{ route('patient.chat') }}"         class="mobile-nav-link">💬 Chat</a>
        @endif
        <div style="padding-top:12px;border-top:1px solid #e5e7eb;margin-top:8px;">
            <div style="font-weight:600;font-size:0.875rem;">{{ Auth::user()->name }}</div>
            <a href="{{ route('profile.edit') }}" class="mobile-nav-link">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mobile-nav-link" style="width:100%;text-align:left;background:none;border:none;cursor:pointer;color:#ef4444;">Log Out</button>
            </form>
        </div>
    </div>
</nav>

<!-- SOS Modal -->
<div id="sosModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:9999;display:none;align-items:center;justify-content:center;">
    <div style="background:#fff;border-radius:20px;padding:32px;max-width:400px;width:90%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
        <div style="font-size:3rem;margin-bottom:12px;">🆘</div>
        <h2 style="font-size:1.3rem;font-weight:800;color:#991b1b;margin-bottom:8px;">Emergency SOS</h2>
        <p style="color:#64748b;font-size:0.875rem;margin-bottom:20px;">We will send your GPS location to all doctors immediately.</p>
        <div id="sosStatus" style="padding:12px;background:#fef2f2;border-radius:10px;font-size:0.8rem;color:#991b1b;margin-bottom:20px;">📍 Acquiring GPS location...</div>
        <div style="display:flex;gap:10px;">
            <button onclick="confirmSOS()" id="confirmSosBtn" class="hc-btn hc-btn-danger" style="flex:1;justify-content:center;">Send SOS Now</button>
            <button onclick="closeSosModal()" class="hc-btn" style="flex:1;justify-content:center;background:#f1f5f9;color:#374151;">Cancel</button>
        </div>
    </div>
</div>

<style>
.nav-link {
    display: flex; align-items: center; gap: 5px;
    padding: 7px 12px; border-radius: 10px;
    font-size: 0.82rem; font-weight: 500; color: #64748b;
    text-decoration: none; transition: all 0.2s; white-space: nowrap;
}
.nav-link:hover { background: #f1f5f9; color: #1e293b; }
.nav-link-active { background: #eef2ff; color: #4f46e5 !important; font-weight: 600; }
.mobile-nav-link {
    display: block; padding: 10px 12px; border-radius: 8px;
    font-size: 0.875rem; font-weight: 500; color: #374151;
    text-decoration: none; transition: background 0.15s;
}
.mobile-nav-link:hover { background: #f1f5f9; }
</style>

<script>
// SOS Emergency
let sosLat = null, sosLng = null;

function triggerEmergencySOS() {
    document.getElementById('sosModal').style.display = 'flex';
    document.getElementById('sosStatus').textContent = '📍 Acquiring GPS location...';
    document.getElementById('confirmSosBtn').disabled = true;

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                sosLat = pos.coords.latitude;
                sosLng = pos.coords.longitude;
                document.getElementById('sosStatus').innerHTML = `✅ Location acquired: <strong>${sosLat.toFixed(4)}, ${sosLng.toFixed(4)}</strong>`;
                document.getElementById('confirmSosBtn').disabled = false;
            },
            () => {
                sosLat = 28.6139; sosLng = 77.2090; // fallback Delhi
                document.getElementById('sosStatus').innerHTML = '⚠️ GPS unavailable — using fallback location. Click Send to proceed.';
                document.getElementById('confirmSosBtn').disabled = false;
            }
        );
    } else {
        sosLat = 28.6139; sosLng = 77.2090;
        document.getElementById('confirmSosBtn').disabled = false;
    }
}

async function confirmSOS() {
    const btn = document.getElementById('confirmSosBtn');
    btn.textContent = 'Sending...'; btn.disabled = true;

    try {
        const res = await fetch('/patient/emergency/sos', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ latitude: sosLat, longitude: sosLng })
        });
        const data = await res.json();
        document.getElementById('sosStatus').innerHTML = '🚨 <strong>SOS SENT!</strong> Doctors have been alerted. Stay calm, help is coming.';
        document.getElementById('sosStatus').style.background = '#f0fdf4';
        document.getElementById('sosStatus').style.color = '#15803d';
        btn.textContent = 'Sent ✓';
        setTimeout(closeSosModal, 3000);
    } catch(e) {
        document.getElementById('sosStatus').textContent = '❌ Failed to send. Please call 112 directly.';
    }
}

function closeSosModal() {
    document.getElementById('sosModal').style.display = 'none';
}

// Check unread chat messages every 30s
async function checkUnreadChat() {
    try {
        @if(Auth::user()->role === 'doctor')
        const res = await fetch('/doctor/chat/unread');
        @elseif(Auth::user()->role === 'patient')
        const res = await fetch('/patient/chat/unread');
        @endif
        const data = await res.json();
        const badge = document.getElementById('navChatBadge');
        if (badge) badge.style.display = data.count > 0 ? 'block' : 'none';
    } catch(e) {}
}
checkUnreadChat();
setInterval(checkUnreadChat, 30000);
</script>
