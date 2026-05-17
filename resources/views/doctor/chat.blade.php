<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:12px;background:linear-gradient(135deg,#3b82f6,#60a5fa);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">💬</div>
            <div>
                <h1 style="font-size:1.2rem;font-weight:800;color:#1e293b;margin:0;">Patient Messages</h1>
                <p style="color:#64748b;font-size:0.8rem;margin:2px 0 0;">Real-time messaging · Supports files & images</p>
            </div>
        </div>
    </x-slot>

    <div style="max-width:1100px;margin:0 auto;padding:24px 20px;">
        <div style="display:grid;grid-template-columns:280px 1fr;gap:16px;height:calc(100vh - 200px);min-height:520px;">

            <!-- LEFT: Patient List (conversations + all patients) -->
            <div class="hc-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                <div style="padding:14px;border-bottom:1px solid #f1f5f9;">
                    <input type="text" placeholder="Search patients..." class="hc-input" style="font-size:0.8rem;" oninput="filterList(this.value)">
                </div>
                <div style="flex:1;overflow-y:auto;">

                    <!-- Active Conversations -->
                    @if($conversationUsers->isNotEmpty())
                    <div style="padding:8px 14px 4px;font-size:0.65rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.08em;">Conversations</div>
                    @foreach($conversationUsers as $user)
                    <div class="patient-item" data-name="{{ strtolower($user->name) }}" data-id="{{ $user->id }}"
                        onclick="openChat({{ $user->id }}, '{{ $user->name }}')"
                        style="padding:11px 14px;cursor:pointer;border-bottom:1px solid #f8fafc;display:flex;align-items:center;gap:9px;transition:background 0.15s;"
                        onmouseover="this.style.background='#f8fafc'" onmouseout="if(!this.classList.contains('active'))this.style.background='transparent'">
                        <div style="width:34px;height:34px;border-radius:9px;background:linear-gradient(135deg,#6366f1,#ec4899);display:flex;align-items:center;justify-content:center;font-weight:800;color:#fff;font-size:0.8rem;flex-shrink:0;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:0.83rem;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $user->name }}</div>
                            <div style="font-size:0.67rem;color:#94a3b8;">Patient</div>
                        </div>
                        @if(($unreadCounts[$user->id] ?? 0) > 0)
                        <span style="min-width:18px;height:18px;border-radius:50%;background:#ef4444;color:#fff;font-size:0.62rem;font-weight:700;display:flex;align-items:center;justify-content:center;padding:0 4px;">{{ $unreadCounts[$user->id] }}</span>
                        @endif
                    </div>
                    @endforeach
                    @endif

                    <!-- New Chat — All Other Patients -->
                    @if($allPatients->isNotEmpty())
                    <div style="padding:8px 14px 4px;font-size:0.65rem;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:0.08em;">New Chat</div>
                    @foreach($allPatients as $patient)
                    <div class="patient-item" data-name="{{ strtolower($patient->user?->name ?? '') }}" data-id="{{ $patient->user?->id ?? 0 }}"
                        onclick="openChat({{ $patient->user?->id ?? 0 }}, '{{ $patient->user?->name ?? 'Unknown' }}')"
                        style="padding:11px 14px;cursor:pointer;border-bottom:1px solid #f8fafc;display:flex;align-items:center;gap:9px;transition:background 0.15s;opacity:0.75;"
                        onmouseover="this.style.background='#f8fafc';this.style.opacity='1'" onmouseout="if(!this.classList.contains('active')){this.style.background='transparent';this.style.opacity='0.75';}">
                        <div style="width:34px;height:34px;border-radius:9px;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-weight:800;color:#94a3b8;font-size:0.8rem;flex-shrink:0;">
                            {{ strtoupper(substr($patient->user?->name ?? 'P', 0, 1)) }}
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:600;font-size:0.83rem;color:#374151;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $patient->user?->name ?? 'Unknown' }}</div>
                            <div style="font-size:0.67rem;color:#94a3b8;">Start conversation</div>
                        </div>
                        <div style="font-size:0.7rem;color:#6366f1;">+</div>
                    </div>
                    @endforeach
                    @endif

                    @if($conversationUsers->isEmpty() && $allPatients->isEmpty())
                    <div style="padding:32px;text-align:center;color:#94a3b8;font-size:0.875rem;">No patients found</div>
                    @endif
                </div>
            </div>

            <!-- RIGHT: Chat Window -->
            <div class="hc-card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">
                <!-- Header -->
                <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:10px;">
                    <div id="chatAvatar" style="width:38px;height:38px;border-radius:10px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">💬</div>
                    <div style="flex:1;">
                        <div style="font-weight:700;color:#1e293b;font-size:0.9rem;" id="chatWithName">Select a patient to start chatting</div>
                        <div style="font-size:0.7rem;color:#94a3b8;" id="chatSubtitle">—</div>
                    </div>
                    <div id="wsIndicator" style="display:none;align-items:center;gap:5px;font-size:0.7rem;color:#15803d;">
                        <span class="pulse-dot green" style="width:6px;height:6px;"></span>Live
                    </div>
                </div>

                <!-- Messages -->
                <div id="messagesArea" style="flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:10px;background:#fafbff;">
                    <div style="text-align:center;padding:48px;color:#94a3b8;"><div style="font-size:2rem;margin-bottom:8px;">💬</div>Select a patient to view messages</div>
                </div>

                <!-- Input Area -->
                <div id="inputArea" style="padding:12px 16px;border-top:1px solid #f1f5f9;display:none;">
                    <!-- File preview -->
                    <div id="filePreview" style="display:none;padding:8px 10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;margin-bottom:8px;font-size:0.78rem;display:flex;align-items:center;gap:8px;justify-content:space-between;">
                        <span id="filePreviewName" style="color:#15803d;"></span>
                        <button onclick="clearFile()" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1rem;">✕</button>
                    </div>

                    <div style="display:flex;gap:8px;align-items:flex-end;">
                        <!-- Attach file button -->
                        <label for="fileInput" style="cursor:pointer;padding:10px;border-radius:10px;background:#f1f5f9;display:flex;align-items:center;flex-shrink:0;transition:background 0.2s;" title="Attach file" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                            📎
                        </label>
                        <input type="file" id="fileInput" style="display:none;" accept=".pdf,.jpg,.jpeg,.png,.gif,.doc,.docx,.txt,.csv" onchange="previewFile(this)">

                        <textarea id="chatInput" placeholder="Type a message... (Enter to send, Shift+Enter for new line)" class="hc-input" rows="1"
                            style="flex:1;resize:none;font-size:0.875rem;"
                            onkeydown="if(event.key==='Enter'&&!event.shiftKey){event.preventDefault();sendMessage();}"></textarea>

                        <button onclick="sendMessage()" class="hc-btn hc-btn-primary" style="flex-shrink:0;padding:10px 16px;">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="module">
    const myId = {{ auth()->id() }};
    let currentUserId = null;
    let subscribed    = {};

    window.openChat = async function(userId, name) {
        if (!userId) return;
        currentUserId = userId;

        document.getElementById('chatWithName').textContent = name;
        document.getElementById('chatSubtitle').textContent = 'Patient';
        document.getElementById('chatAvatar').textContent = name.charAt(0).toUpperCase();
        document.getElementById('chatAvatar').style.background = 'linear-gradient(135deg,#6366f1,#ec4899)';
        document.getElementById('chatAvatar').style.color = '#fff';
        document.getElementById('chatAvatar').style.fontWeight = '800';
        document.getElementById('wsIndicator').style.display = 'flex';
        document.getElementById('inputArea').style.display = 'block';

        document.querySelectorAll('.patient-item').forEach(el => {
            el.style.background = 'transparent'; el.classList.remove('active');
        });
        const el = document.querySelector(`[data-id="${userId}"]`);
        if (el) { el.style.background = '#eef2ff'; el.classList.add('active'); }

        const res  = await fetch(`/doctor/chat/history/${userId}`);
        const msgs = await res.json();
        renderMessages(msgs);
        subscribeToChatChannel(userId);
    };

    function renderMessages(messages) {
        const area = document.getElementById('messagesArea');
        if (!messages.length) {
            area.innerHTML = '<div style="text-align:center;padding:48px;color:#94a3b8;"><div style="font-size:2rem;margin-bottom:8px;">👋</div>No messages yet. Start the conversation!</div>';
            return;
        }
        area.innerHTML = '';
        messages.forEach(appendMessage);
        area.scrollTop = area.scrollHeight;
    }

    function appendMessage(msg) {
        const area  = document.getElementById('messagesArea');
        const isMine = msg.sender_id === myId;
        const time  = new Date(msg.created_at).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});

        const el = document.createElement('div');
        el.style.cssText = `display:flex;justify-content:${isMine?'flex-end':'flex-start'};`;

        let content = '';
        if (msg.type === 'image' && msg.file_path) {
            content = `<img src="${msg.file_path}" style="max-width:220px;max-height:200px;border-radius:10px;display:block;margin-bottom:4px;" alt="${msg.file_name}">`;
        } else if (msg.type === 'file' && msg.file_path) {
            content = `<a href="${msg.file_path}" download target="_blank" style="display:flex;align-items:center;gap:8px;padding:8px 10px;background:rgba(255,255,255,0.15);border-radius:8px;text-decoration:none;color:inherit;margin-bottom:4px;">📎 <span style="font-size:0.78rem;">${msg.file_name||msg.message}</span></a>`;
        } else {
            content = `<div style="font-size:0.875rem;line-height:1.4;">${(msg.message||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div>`;
        }

        el.innerHTML = `
        <div style="max-width:65%;padding:10px 14px;border-radius:${isMine?'18px 18px 4px 18px':'18px 18px 18px 4px'};background:${isMine?'linear-gradient(135deg,#3b82f6,#60a5fa)':'#fff'};color:${isMine?'#fff':'#1e293b'};box-shadow:0 2px 8px rgba(0,0,0,0.08);border:${isMine?'none':'1px solid #e2e8f0'};">
            ${content}
            <div style="font-size:0.62rem;margin-top:4px;opacity:0.65;text-align:right;">${time}</div>
        </div>`;
        area.appendChild(el);
        area.scrollTop = area.scrollHeight;
    }

    function subscribeToChatChannel(userId) {
        const ids = [myId, userId].sort();
        const ch  = `chat.${ids[0]}.${ids[1]}`;
        if (subscribed[ch]) return;
        subscribed[ch] = true;
        window.Echo.channel(ch).listen('ChatMessageSent', (e) => {
            if (currentUserId && (e.sender_id === currentUserId || e.receiver_id === currentUserId)) {
                appendMessage(e);
            }
        });
    }

    window.sendMessage = async function() {
        if (!currentUserId) return;
        const fileInput  = document.getElementById('fileInput');
        const textInput  = document.getElementById('chatInput');
        const text       = textInput.value.trim();
        if (!text && !fileInput.files.length) return;

        if (fileInput.files.length) {
            await sendFile(fileInput.files[0]);
            clearFile();
        } else {
            textInput.value = '';
            const res  = await fetch('/doctor/chat/send', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ receiver_id: currentUserId, message: text })
            });
            const data = await res.json();
            if (data.success) appendMessage(data.message);
        }
    };

    async function sendFile(file) {
        const formData = new FormData();
        formData.append('receiver_id', currentUserId);
        formData.append('file', file);
        formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        const res  = await fetch('/doctor/chat/send-file', { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) appendMessage(data.message);
    }

    window.previewFile = function(input) {
        if (!input.files.length) return;
        const file = input.files[0];
        document.getElementById('filePreviewName').textContent = `📎 ${file.name} (${(file.size/1024).toFixed(1)} KB)`;
        document.getElementById('filePreview').style.display = 'flex';
    };

    window.clearFile = function() {
        document.getElementById('fileInput').value = '';
        document.getElementById('filePreview').style.display = 'none';
    };

    window.filterList = function(q) {
        document.querySelectorAll('.patient-item').forEach(el => {
            el.style.display = el.dataset.name.includes(q.toLowerCase()) ? '' : 'none';
        });
    };
    </script>
</x-app-layout>
