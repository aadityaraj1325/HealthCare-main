<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;gap:12px;">
            <a href="{{ route('admin.hospitals.index') }}" class="hc-btn" style="background:#f1f5f9;color:#374151;padding:8px 14px;">← Back</a>
            <div>
                <h1 style="font-size:1.3rem;font-weight:800;color:#1e293b;margin:0;">Register New Hospital</h1>
                <p style="color:#64748b;font-size:0.8rem;margin:2px 0 0;">Add a new tenant to the multi-hospital SaaS platform</p>
            </div>
        </div>
    </x-slot>

    <div style="max-width:700px;margin:32px auto;padding:0 20px;">
        <div class="hc-card" style="padding:32px;">
            @if($errors->any())
            <div style="padding:12px 16px;background:#fef2f2;border:1px solid #fca5a5;border-radius:10px;color:#991b1b;margin-bottom:24px;">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form action="{{ route('admin.hospitals.store') }}" method="POST">
                @csrf
                <div style="display:flex;flex-direction:column;gap:18px;">

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Hospital Name *</label>
                            <input type="text" name="name" class="hc-input" placeholder="Apollo Hospital" value="{{ old('name') }}" required>
                        </div>
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">City</label>
                            <input type="text" name="city" class="hc-input" placeholder="Mumbai" value="{{ old('city') }}">
                        </div>
                    </div>

                    <div>
                        <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Address</label>
                        <input type="text" name="address" class="hc-input" placeholder="123 Medical Lane, Sector 5" value="{{ old('address') }}">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Phone</label>
                            <input type="tel" name="phone" class="hc-input" placeholder="+91 99999 00000" value="{{ old('phone') }}">
                        </div>
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Email</label>
                            <input type="email" name="email" class="hc-input" placeholder="admin@hospital.com" value="{{ old('email') }}">
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Bed Capacity</label>
                            <input type="number" name="bed_capacity" class="hc-input" placeholder="200" value="{{ old('bed_capacity') }}">
                        </div>
                        <div>
                            <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Subscription Plan *</label>
                            <select name="plan" class="hc-input" required>
                                <option value="basic" {{ old('plan') === 'basic' ? 'selected' : '' }}>🔵 Basic — ₹999/month</option>
                                <option value="pro"   {{ old('plan') === 'pro'   ? 'selected' : '' }}>⭐ Pro — ₹2,999/month</option>
                                <option value="enterprise" {{ old('plan') === 'enterprise' ? 'selected' : '' }}>🏆 Enterprise — ₹9,999/month</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size:0.72rem;font-weight:700;color:#374151;display:block;margin-bottom:5px;text-transform:uppercase;">Plan Expiry Date <span style="font-weight:400;color:#9ca3af;">(leave blank = never)</span></label>
                        <input type="date" name="plan_expires_at" class="hc-input" value="{{ old('plan_expires_at') }}">
                    </div>

                    <div style="display:flex;gap:10px;padding-top:8px;">
                        <button type="submit" class="hc-btn hc-btn-primary" style="flex:1;justify-content:center;padding:12px;">
                            🏥 Register Hospital
                        </button>
                        <a href="{{ route('admin.hospitals.index') }}" class="hc-btn" style="flex-shrink:0;padding:12px 20px;background:#f1f5f9;color:#374151;">
                            Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
