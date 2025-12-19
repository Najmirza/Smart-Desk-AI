<x-app-layout>
    <!-- Chat Wrapper -->
    <div class="h-[calc(100vh-6rem)] flex flex-col relative overflow-hidden rounded-3xl bg-[#05050A]">
        
        <!-- Background Effects -->
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 pointer-events-none"></div>
        <div class="absolute -top-[20%] -right-[20%] w-[50%] h-[50%] bg-purple-900/20 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-[0%] left-[0%] w-[40%] h-[40%] bg-blue-900/10 blur-[100px] rounded-full pointer-events-none"></div>

        <!-- Chat Header -->
        <div class="relative z-10 px-8 py-6 border-b border-white/5 flex items-center justify-between backdrop-blur-md bg-[#05050A]/80">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-purple-500/20">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-white tracking-tight">STARTIFY AI Chat</h1>
                    <div class="flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        <span class="text-sm text-slate-400">Online & Ready</span>
                    </div>
                </div>
            </div>
            
            <button onclick="clearChat()" class="p-2 rounded-lg hover:bg-white/10 text-slate-400 hover:text-white transition-colors" title="Clear Chat">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div id="messages-container" class="flex-1 overflow-y-auto px-8 py-6 space-y-6 scroll-smooth custom-scrollbar relative z-10">
            <!-- Welcome Message -->
            <div class="flex gap-4 max-w-3xl mx-auto">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 flex-shrink-0 flex items-center justify-center text-xs text-white shadow-lg mt-1">AI</div>
                <div class="flex-1 space-y-2">
                    <div class="glass-panel p-5 rounded-2xl rounded-tl-none border border-white/10 bg-white/5 text-slate-300 leading-relaxed shadow-sm">
                        <p>Hello! I'm <strong>STARTIFY AI</strong>. 👋</p>
                        <p>I can help you navigate the system, explain features, or just have a chat. How can I assist you today?</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="relative z-20 p-6 bg-[#05050A]/90 backdrop-blur-xl border-t border-white/5">
            <div class="max-w-3xl mx-auto relative group">
                <!-- Glow Effect -->
                <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-blue-500 rounded-2xl opacity-20 group-hover:opacity-40 transition duration-500 blur-lg"></div>
                
                <form id="chat-form" onsubmit="sendMessage(event)" class="relative flex items-end gap-2 bg-[#0F0F16] rounded-2xl p-2 border border-white/10 shadow-2xl">
                    <textarea 
                        id="user-input"
                        rows="1"
                        placeholder="Message Startify AI..."
                        class="w-full bg-transparent border-none focus:ring-0 text-white placeholder-slate-500 resize-none py-3 px-4 max-h-32 custom-scrollbar"
                        onkeydown="handleEnter(event)"
                    ></textarea>
                    
                    <button type="submit" id="send-btn" class="p-3 rounded-xl bg-white text-black hover:bg-purple-500 hover:text-white transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
                <div class="text-center mt-2 text-[10px] text-slate-600">AI can make mistakes. Consider checking important information.</div>
            </div>
        </div>

    </div>

    <!-- Javascript Logic -->
    <script>
        let chatHistory = @json($messages ?? []);
        const messagesContainer = document.getElementById('messages-container');
        const userInput = document.getElementById('user-input');
        const sendBtn = document.getElementById('send-btn');

        // Render Initial History
        document.addEventListener('DOMContentLoaded', () => {
            chatHistory.forEach(msg => {
                addMessageToUI(msg.role, msg.content);
            });
            scrollToBottom();
        });

        function handleEnter(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(e);
            }
            // Auto resize
            e.target.style.height = 'auto';
            e.target.style.height = e.target.scrollHeight + 'px';
        }

        async function clearChat() {
            if(confirm('Clear conversation history?')) {
                try {
                    await fetch("{{ route('ai-chat.clear') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    });
                    
                    chatHistory = [];
                    // Keep only welcome message
                    const welcome = messagesContainer.firstElementChild;
                    messagesContainer.innerHTML = '';
                    messagesContainer.appendChild(welcome);
                    
                } catch (error) {
                    alert('Failed to clear chat');
                }
            }
        }

        async function sendMessage(e) {
            e.preventDefault();
            const text = userInput.value.trim();
            if (!text) return;

            // 1. Add User Message
            addMessageToUI('user', text);
            userInput.value = '';
            userInput.style.height = 'auto';
            
            // Disable input
            userInput.disabled = true;
            sendBtn.disabled = true;

            // 2. Add to History (Local)
            chatHistory.push({ role: 'user', content: text });

            // 3. Show Typing Indicator
            const typingId = showTypingIndicator();
            scrollToBottom();

            try {
                // 4. Send to Backend
                const response = await fetch("{{ route('ai-chat.send') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ messages: [{ role: 'user', content: text }] }) 
                });

                const data = await response.json();

                // 5. Remove Typing Indicator
                removeTypingIndicator(typingId);

                // 6. Add AI Message
                if (data.content) {
                    addMessageToUI('assistant', data.content);
                    chatHistory.push({ role: 'assistant', content: data.content });
                } else {
                    addMessageToUI('assistant', 'Sorry, I encountered an error.');
                }

            } catch (error) {
                removeTypingIndicator(typingId);
                addMessageToUI('assistant', 'Network error. Please try again.');
                console.error(error);
            } finally {
                userInput.disabled = false;
                sendBtn.disabled = false;
                userInput.focus();
                scrollToBottom();
            }
        }

        function addMessageToUI(role, text) {
            const isUser = role === 'user';
            const wrapper = document.createElement('div');
            wrapper.className = `flex gap-4 max-w-3xl mx-auto ${isUser ? 'flex-row-reverse' : ''} animate-fade-in-up`;
            
            const avatar = document.createElement('div');
            avatar.className = `w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center text-xs text-white shadow-lg mt-1 ${isUser ? 'bg-white/10 border border-white/20' : 'bg-gradient-to-br from-purple-500 to-indigo-600'}`;
            avatar.textContent = isUser ? 'ME' : 'AI';

            const contentWrapper = document.createElement('div');
            contentWrapper.className = 'flex-1 space-y-2';

            const bubble = document.createElement('div');
            if (isUser) {
                bubble.className = 'bg-[#1F1F2E] border border-white/10 text-white p-4 rounded-2xl rounded-tr-none shadow-md';
            } else {
                bubble.className = 'glass-panel p-5 rounded-2xl rounded-tl-none border border-white/10 bg-white/5 text-slate-300 leading-relaxed shadow-sm';
            }
            
            // formatting links and newlines
            let formattedText = text.replace(/\n/g, '<br>');
            // Basic bold formatting
            formattedText = formattedText.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

            bubble.innerHTML = formattedText;
            
            contentWrapper.appendChild(bubble);
            wrapper.appendChild(avatar);
            wrapper.appendChild(contentWrapper);
            
            messagesContainer.appendChild(wrapper);
        }

        function showTypingIndicator() {
            const id = 'typing-' + Date.now();
            const wrapper = document.createElement('div');
            wrapper.id = id;
            wrapper.className = `flex gap-4 max-w-3xl mx-auto animate-pulse`;
            
            const avatar = document.createElement('div');
            avatar.className = `w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-indigo-600 flex-shrink-0 flex items-center justify-center text-xs text-white shadow-lg mt-1`;
            avatar.textContent = 'AI';

            const bubble = document.createElement('div');
            bubble.className = 'glass-panel p-4 rounded-2xl rounded-tl-none border border-white/10 bg-white/5 flex items-center gap-2';
            bubble.innerHTML = `
                <div class="w-2 h-2 rounded-full bg-slate-400 animate-bounce"></div>
                <div class="w-2 h-2 rounded-full bg-slate-400 animate-bounce delay-100"></div>
                <div class="w-2 h-2 rounded-full bg-slate-400 animate-bounce delay-200"></div>
            `;

            wrapper.appendChild(avatar);
            wrapper.appendChild(bubble);
            messagesContainer.appendChild(wrapper);
            return id;
        }

        function removeTypingIndicator(id) {
            const el = document.getElementById(id);
            if(el) el.remove();
        }

        function scrollToBottom() {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    </script>
</x-app-layout>
