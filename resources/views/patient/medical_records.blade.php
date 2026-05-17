<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
            <div>
                <h1 style="font-size:1.4rem;font-weight:800;color:#1e293b;margin:0;">⛓️ Medical Records</h1>
                <p style="color:#64748b;font-size:0.875rem;margin:4px 0 0;">Tamper-proof blockchain-secured health records</p>
            </div>
            <button onclick="verifyBlockchain()" id="verifyBtn" class="hc-btn" style="background:linear-gradient(135deg,#f59e0b,#fbbf24);color:#fff;">
                ⛓️ Verify Chain Integrity
            </button>
        </div>
    </x-slot>

    <div style="max-width:1100px;margin:0 auto;padding:28px 20px;display:flex;flex-direction:column;gap:24px;">

        <!-- Blockchain Verification Result -->
        <div id="verificationResult" style="display:none;"></div>

        <!-- Blockchain Explorer -->
        <div id="chainExplorer" style="display:none;" class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:16px 24px;border-bottom:1px solid #f1f5f9;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#fef3c7;">🔗</div>
                    <h3>Block Explorer</h3>
                </div>
            </div>
            <div id="chainBlocks" style="padding:16px 24px;display:flex;flex-direction:column;gap:8px;"></div>
        </div>

        <!-- Records List -->
        <div class="hc-card" style="padding:0;overflow:hidden;">
            <div style="padding:18px 24px;border-bottom:1px solid #f1f5f9;">
                <div class="section-header" style="margin-bottom:0;">
                    <div class="section-icon" style="background:#f0fdf4;">📋</div>
                    <h3>My Medical Records <span style="font-size:0.7rem;font-weight:400;color:#9ca3af;">({{ $records->count() }} total)</span></h3>
                </div>
            </div>

            @if($records->isEmpty())
            <div style="padding:64px;text-align:center;color:#94a3b8;">
                <div style="font-size:3rem;margin-bottom:12px;">📋</div>
                <div>No medical records yet</div>
                <div style="font-size:0.8rem;margin-top:4px;">Records will appear here after your doctor creates them</div>
            </div>
            @else
            <div style="display:flex;flex-direction:column;gap:0;">
                @foreach($records as $record)
                <div style="padding:20px 24px;border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background='transparent'">
                    <div style="display:flex;align-items:flex-start;gap:16px;">

                        <!-- Block Number -->
                        <div style="text-align:center;min-width:48px;padding:8px;border-radius:10px;background:#f8fafc;border:1px solid #e2e8f0;flex-shrink:0;">
                            <div style="font-size:0.6rem;font-weight:700;color:#94a3b8;text-transform:uppercase;">Block</div>
                            <div style="font-size:1rem;font-weight:800;color:#1e293b;font-family:'JetBrains Mono',monospace;">#{{ $record->id }}</div>
                        </div>

                        <div style="flex:1;">
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap;">
                                <span style="font-weight:700;color:#1e293b;font-size:0.95rem;">{{ $record->diagnosis }}</span>
                                @if($record->is_verified)
                                    <span class="hc-badge badge-success" style="font-size:0.65rem;">⛓️ Blockchain Verified</span>
                                @else
                                    <span class="hc-badge badge-warning" style="font-size:0.65rem;">⚠️ Unsealed</span>
                                @endif
                            </div>
                            <div style="font-size:0.78rem;color:#64748b;margin-bottom:6px;">
                                👨‍⚕️ Dr. {{ optional($record->doctor->user)->name ?? 'Unknown' }} ·
                                {{ $record->created_at->format('M d, Y \a\t g:i A') }}
                            </div>
                            @if($record->prescription)
                            <div style="padding:8px 12px;background:#f0fdf4;border-radius:8px;margin-bottom:6px;">
                                <div style="font-size:0.65rem;font-weight:700;color:#15803d;text-transform:uppercase;margin-bottom:2px;">💊 Prescription</div>
                                <div style="font-size:0.8rem;color:#166534;">{{ $record->prescription }}</div>
                            </div>
                            @endif
                            @if($record->notes)
                            <div style="font-size:0.78rem;color:#94a3b8;">📝 {{ $record->notes }}</div>
                            @endif

                            <!-- Blockchain hash -->
                            @if($record->block_hash)
                            <div style="margin-top:8px;padding:6px 10px;background:#1e293b;border-radius:8px;display:inline-flex;align-items:center;gap:8px;">
                                <span style="font-size:0.6rem;color:#64748b;text-transform:uppercase;">SHA-256</span>
                                <code style="font-size:0.65rem;color:#10b981;font-family:'JetBrains Mono',monospace;">{{ substr($record->block_hash, 0, 32) }}...</code>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <script>
    async function verifyBlockchain() {
        const btn = document.getElementById('verifyBtn');
        btn.textContent = '⏳ Verifying...'; btn.disabled = true;

        try {
            const res  = await fetch('/patient/medical-records/verify-chain');
            const data = await res.json();
            const v    = data.verification;
            const resultDiv = document.getElementById('verificationResult');

            const isClean = v.verified;
            resultDiv.style.display = 'block';
            resultDiv.innerHTML = `
            <div style="padding:20px 24px;border-radius:16px;background:${isClean?'#f0fdf4':'#fef2f2'};border:1.5px solid ${isClean?'#bbf7d0':'#fca5a5'};">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                    <div style="font-size:2rem;">${isClean?'✅':'🚨'}</div>
                    <div>
                        <div style="font-weight:800;font-size:1rem;color:${isClean?'#15803d':'#991b1b'};">
                            ${isClean ? 'Blockchain Integrity VERIFIED' : 'Integrity CHECK FAILED — Tampering Detected!'}
                        </div>
                        <div style="font-size:0.78rem;color:${isClean?'#16a34a':'#b91c1c'};">
                            ${v.sealed_records} / ${v.total_records} records sealed · Chain length: ${v.chain_length}
                        </div>
                    </div>
                </div>
                ${v.tampered.length ? `
                <div style="padding:12px;background:#fff;border-radius:10px;margin-top:8px;">
                    <div style="font-size:0.72rem;font-weight:700;color:#991b1b;margin-bottom:6px;">TAMPERING DETECTED:</div>
                    ${v.tampered.map(t => `<div style="font-size:0.78rem;color:#7f1d1d;">Block #${t.id}: ${t.issue}</div>`).join('')}
                </div>` : ''}
                <div style="margin-top:12px;display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:0.72rem;">
                    <div style="padding:8px;background:rgba(255,255,255,0.6);border-radius:8px;">
                        <div style="color:#94a3b8;margin-bottom:2px;">Genesis Hash</div>
                        <code style="font-size:0.65rem;color:#374151;word-break:break-all;">${v.genesis_hash?.substring(0,32) || 'N/A'}...</code>
                    </div>
                    <div style="padding:8px;background:rgba(255,255,255,0.6);border-radius:8px;">
                        <div style="color:#94a3b8;margin-bottom:2px;">Latest Hash</div>
                        <code style="font-size:0.65rem;color:#374151;word-break:break-all;">${v.latest_hash?.substring(0,32) || 'N/A'}...</code>
                    </div>
                </div>
            </div>`;

            // Render chain explorer
            if (data.chain && data.chain.length) {
                const explorer = document.getElementById('chainExplorer');
                explorer.style.display = 'block';
                document.getElementById('chainBlocks').innerHTML = data.chain.map((block, i) => `
                <div style="display:flex;align-items:center;gap:10px;">
                    <div style="flex:1;padding:10px 14px;background:${block.is_valid?'#f0fdf4':'#fef2f2'};border-radius:10px;border:1px solid ${block.is_valid?'#bbf7d0':'#fca5a5'};">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                            <span style="font-size:0.7rem;font-weight:700;color:#94a3b8;">BLOCK #${block.block}</span>
                            <span style="font-size:0.65rem;background:${block.is_valid?'#10b981':'#ef4444'};color:#fff;padding:1px 7px;border-radius:999px;">${block.is_valid?'VALID':'INVALID'}</span>
                        </div>
                        <div style="font-size:0.78rem;font-weight:600;color:#1e293b;margin-bottom:3px;">${block.diagnosis}</div>
                        <div style="font-size:0.65rem;color:#94a3b8;font-family:'JetBrains Mono',monospace;">
                            hash: ${block.hash}<br>
                            prev: ${block.previous_hash}
                        </div>
                    </div>
                    ${i < data.chain.length-1 ? '<div style="font-size:1.2rem;">⛓️</div>' : '<div style="font-size:1.2rem;">🔚</div>'}
                </div>`).join('');
            }
        } catch(e) {
            document.getElementById('verificationResult').style.display = 'block';
            document.getElementById('verificationResult').innerHTML = '<div style="padding:16px;background:#fef2f2;border-radius:12px;color:#991b1b;">No records found or verification failed.</div>';
        }

        btn.textContent = '⛓️ Verify Chain Integrity'; btn.disabled = false;
    }
    </script>
</x-app-layout>
