<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#6366f1,#ec4899);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">💬</div>
            <div>
                <h1 style="font-size:1.2rem;font-weight:800;color:#1e293b;margin:0;">Chat with Doctor</h1>
                <p style="color:#64748b;font-size:0.8rem;margin:2px 0 0;">Real-time messaging via WebSocket</p>
            </div>
        </div>
    </x-slot>

    <div style="max-width:1100px;margin:0 auto;padding:24px 20px;">
        <div style="display:grid;grid-template-columns:280px 1fr;gap:16px;height:calc(100vh - 200px);min-height:500px;">

            <!-- DOCTOR LIST -->
            <div class="hc-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                <div style="padding:16px;border-bottom:1px solid #f1f5f9;">
                    <div style="font-size:0.7rem;font-weight:700;color:#94a3b8;text-transform:uppercase;margin-bottom:8px;">Select Doctor</div>
                    <input type="text" placeholder="Search doctors..." class="hc-input" style="font-size:0.8rem;" oninput="filterDoctors(this.value)">
                </div>
                <div id="doctorList" style="flex:1;overflow-y:auto;">
                    @forelse($doctors as $doc)
                    <div class="doctor-item" data-name="{{ strtolower($doc->user->name ?? '') }}" data-id="{{ $doc->user->id ?? '' }}"
                        onclick="openChat({{ $doc->user->id ?? 0 }}, '{{ $doc->user->name ?? 'Doctor' }}', '{{ $doc->specialization ?? '' }}')"
                        style="padding:14px 16px;cursor:pointer;border-bottom:1px solid #f8fafc;transition:background 0.15s;display:flex;align-items:center;gap:10px;"
                        onmouseover="this.style.background='#f8fafc'" onmouseout="if(!this.classList.contains('active'))this.style.background='transparent'">
                        <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#60a5fa);display:flex;align-items:center;justify-content:center;font-weight:800;color:#fff;flex-shrink:0;">
                            {{ strtoupper(substr($doc->user->name ?? 'D', 0, 1)) }}
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;color:#1e293b;font-size:0.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Dr. {{ $doc->user->name ?? 'Unknown' }}</div>
                            <div style="font-size:0.7rem;color:#94a3b8;">{{ $doc->specialization ?? 'General' }}</div>
                        </div>
                        @if(($unreadCounts[$doc->user->id ?? 0] ?? 0) > 0)
                        <span style="width:18px;height:18px;border-radius:50%;background:#ef4444;color:#fff;font-size:0.65rem;font-weight:700;display:flex;align-items:center;justify-content:center;">
                            {{ $unreadCounts[$doc->user->id ?? 0] }}
                        </span>
                        @endif
                    </div>
                    @empty
                    <div style="padding:32px;text-align:center;color:#94a3b8;font-size:0.875rem;">No doctors available</div>
                    @endforelse
                </div>
            </div>

            <!-- CHAT WINDOW -->
            <div class="hc-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                <!-- Chat Header -->
                <div id="chatHeader" style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:12px;">
                    <div style="width:40px;height:40px;border-radius:12px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:1.2rem;">💬</div>
                    <div>
                        <div style="font-weight:700;color:#1e293b;" id="chatWithName">Select a doctor to start chatting</div>
                        <div style="font-size:0.72rem;color:#94a3b8;" id="chatWithSpec">—</div>
                    </div>
                    <div id="chatWsIndicator" style="margin-left:auto;display:none;align-items:center;gap:5px;font-size:0.72rem;color:#15803d;">
                        <span class="pulse-dot green" style="width:6px;height:6px;"></span> Live
                    </div>
                </div>

                <!-- Messages Area -->
                <div id="messagesArea" style="flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:10px;background:#fafbff;">
                    <div style="text-align:center;padding:48px;color:#94a3b8;">
                        <div style="font-size:2rem;margin-bottom:8px;">💬</div>
                        <div>Select a doctor from the left to start chatting</div>
                    </div>
                </div>

                <!-- Input Area -->
                <div id="inputArea" style="padding:12px 16px;border-top:1px solid #f1f5f9;display:none;">
                    <div id="filePreview" style="display:none;padding:8px 10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;margin-bottom:8px;font-size:0.78rem;display:flex;align-items:center;gap:8px;justify-content:space-between;">
                        <span id="filePreviewName" style="color:#15803d;"></span>
                        <button onclick="clearFile()" style="background:none;border:none;cursor:pointer;color:#94a3b8;">✕</button>
                    </div>
                    <div style="display:flex;gap:8px;align-items:flex-end;">
                        <label for="fileInput" style="cursor:pointer;padding:10px;border-radius:10px;background:#f1f5f9;display:flex;align-items:center;flex-shrink:0;" title="Attach file">📎</label>
                        <input type="file" id="fileInput" style="display:none;" accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx,.txt" onchange="previewFile(this)">
                        <textarea id="chatInput" placeholder="Type a message... (Enter to send)" class="hc-input" rows="1"
                            style="flex:1;resize:none;font-size:0.875rem;"
                            onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendChatMessage();}"></textarea>
                        <button onclick="sendChatMessage()" class="hc-btn hc-btn-primary" style="flex-shrink:0;padding:10px 18px;">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="module">
        const myId       = {{ auth()->id() }};
        const myName     = "{{ auth()->user()->name }}";
        let currentUserId = null;

        window.openChat = async function(userId, name, spec) {
            currentUserId = userId;
            document.getElementById('chatWithName').textContent = 'Dr. ' + name;
            document.getElementById('chatWithSpec').textContent = spec || 'General Medicine';
            document.getElementById('chatWsIndicator').style.display = 'flex';
            document.getElementById('inputArea').style.display = 'block';

            document.querySelectorAll('.doctor-item').forEach(el => {
                el.style.background = 'transparent'; el.classList.remove('active');
            });
            const activeEl = document.querySelector(`[data-id="${userId}"]`);
            if (activeEl) { activeEl.style.background = '#eef2ff'; activeEl.classList.add('active'); }

            await loadHistory(userId);
            subscribeToChatChannel(userId);
        };

        async function loadHistory(userId) {
            const area = document.getElementById('messagesArea');
            area.innerHTML = '<div style="text-align:center;padding:20px;color:#94a3b8;font-size:0.8rem;">Loading...</div>';
            const res  = await fetch(`/patient/chat/history/${userId}`);
            const msgs = await res.json();
            renderMessages(msgs);
        }

        function renderMessages(messages) {
            const area = document.getElementById('messagesArea');
            if (!messages.length) {
                area.innerHTML = '<div style="text-align:center;padding:48px;color:#94a3b8;"><div style="font-size:2rem;margin-bottom:8px;">👋</div>No messages yet. Say hello!</div>';
                return;
            }
            area.innerHTML = '';
            messages.forEach(msg => appendMessage(msg));
            area.scrollTop = area.scrollHeight;
        }

        function appendMessage(msg) {
            const area = document.getElementById('messagesArea');
            const isMine = msg.sender_id === myId;
            const time = new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});

            let content = '';
            if (msg.type === 'image' && msg.file_path) {
                content = `<img src="${msg.file_path}" style="max-width:220px;max-height:200px;border-radius:10px;display:block;margin-bottom:4px;" alt="${msg.file_name}">`;
            } else if (msg.type === 'file' && msg.file_path) {
                content = `<a href="${msg.file_path}" download target="_blank" style="display:flex;align-items:center;gap:8px;padding:6px 10px;background:rgba(255,255,255,0.15);border-radius:8px;text-decoration:none;color:inherit;margin-bottom:4px;">📎 <span style="font-size:0.78rem;">${msg.file_name||msg.message}</span></a>`;
            } else {
                const text = (msg.message||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
                content = `<div style="font-size:0.875rem;line-height:1.4;">${text}</div>`;
            }

            const el = document.createElement('div');
            el.style.cssText = `display:flex;justify-content:${isMine?'flex-end':'flex-start'};`;
            el.innerHTML = `
            <div style="max-width:65%;padding:10px 14px;border-radius:${isMine?'18px 18px 4px 18px':'18px 18px 18px 4px'};background:${isMine?'linear-gradient(135deg,#6366f1,#818cf8)':'#fff'};color:${isMine?'#fff':'#1e293b'};box-shadow:0 2px 8px rgba(0,0,0,0.08);border:${isMine?'none':'1px solid #e2e8f0'};">
                ${content}
                <div style="font-size:0.62rem;margin-top:4px;opacity:0.65;text-align:right;">${time}</div>
            </div>`;
            area.appendChild(el);
            area.scrollTop = area.scrollHeight;
        }

        let echoSubscribed = {};
        function subscribeToChatChannel(otherUserId) {
            const ids = [myId, otherUserId].sort();
            const channel = `chat.${ids[0]}.${ids[1]}`;
            if (echoSubscribed[channel]) return;
            echoSubscribed[channel] = true;
            window.Echo.channel(channel).listen('ChatMessageSent', (e) => {
                if (currentUserId && (e.sender_id === currentUserId || e.receiver_id === currentUserId)) {
                    appendMessage(e);
                }
            });
        }

        window.sendChatMessage = async function() {
            if (!currentUserId) return;
            const fileInput = document.getElementById('fileInput');
            const input     = document.getElementById('chatInput');
            const text      = input.value.trim();
            if (!text && !fileInput.files.length) return;

            if (fileInput.files.length) {
                // Send file
                const formData = new FormData();
                formData.append('receiver_id', currentUserId);
                formData.append('file', fileInput.files[0]);
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                const res  = await fetch('/patient/chat/send-file', { method: 'POST', body: formData });
                const data = await res.json();
                if (data.success) appendMessage(data.message);
                clearFile();
            } else {
                input.value = '';
                const res  = await fetch('/patient/chat/send', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ receiver_id: currentUserId, message: text })
                });
                const data = await res.json();
                if (data.success) appendMessage(data.message);
            }
        };

        window.previewFile = function(input) {
            if (!input.files.length) return;
            const f = input.files[0];
            document.getElementById('filePreviewName').textContent = `📎 ${f.name} (${(f.size/1024).toFixed(1)} KB)`;
            document.getElementById('filePreview').style.display = 'flex';
        };

        window.clearFile = function() {
            document.getElementById('fileInput').value = '';
            document.getElementById('filePreview').style.display = 'none';
        };

        window.filterDoctors = function(q) {
            document.querySelectorAll('.doctor-item').forEach(el => {
                el.style.display = el.dataset.name.includes(q.toLowerCase()) ? '' : 'none';
            });
        };
    </script>
</x-app-layout>
