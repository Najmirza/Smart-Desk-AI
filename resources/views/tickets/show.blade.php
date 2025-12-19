<x-app-layout>
    <div class="mb-6 flex items-center justify-between">
        <a href="{{ route('tickets.index') }}" class="flex items-center text-white/50 hover:text-white transition-colors text-sm">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Tickets
        </a>
        <div class="text-sm text-white/40 font-mono">ID: #{{ $ticket->id }}</div>
    </div>

    @if (session('status'))
        <div class="mb-8 font-medium text-sm text-green-400 bg-green-900/20 border border-green-500/20 rounded-xl p-4 flex items-center">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Conversation Area -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Ticket Description -->
            <div class="glass-panel p-6 rounded-2xl border border-white/10">
                <h1 class="text-2xl font-medium text-white mb-4">{{ $ticket->title }}</h1>
                <div class="prose prose-invert prose-sm max-w-none text-white/70">
                    <p class="whitespace-pre-wrap">{{ $ticket->description }}</p>
                </div>

                @if($ticket->attachments->whereNull('message_id')->count() > 0)
                    <div class="mt-6 pt-6 border-t border-white/5">
                        <h4 class="text-xs font-semibold text-white/50 uppercase tracking-wider mb-3">Attachments</h4>
                        <div class="flex flex-wrap gap-3">
                            @foreach($ticket->attachments->whereNull('message_id') as $attachment)
                                <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="flex items-center gap-2 px-3 py-2 bg-white/5 hover:bg-white/10 border border-white/10 rounded-lg transition-colors group">
                                    <svg class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    <span class="text-xs text-white/70 group-hover:text-white truncate max-w-[150px]">{{ $attachment->file_name }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Messages Timeline -->
            <div class="space-y-6 relative">
                <div class="absolute left-8 top-0 bottom-0 w-px bg-white/10"></div>
                
                @foreach($ticket->messages as $message)
                    <div class="relative pl-20 group">
                        <!-- Avatar -->
                        <div class="absolute left-0 top-0 w-16 flex flex-col items-center">
                            @if($message->user->hasRole('admin') || $message->user->hasRole('support-agent'))
                                <div class="w-10 h-10 rounded-full bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400 font-bold z-10 shadow-[0_0_15px_rgba(16,185,129,0.3)]">
                                    AI
                                </div>
                            @else
                                <div class="w-10 h-10 rounded-full bg-blue-500/20 border border-blue-500/30 flex items-center justify-center text-blue-400 font-bold z-10">
                                    {{ substr($message->user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <!-- Message Box -->
                        <div class="glass-panel p-5 rounded-xl border border-white/5 {{ $message->user_id === Auth::id() ? 'bg-white/5' : 'bg-emerald-900/10' }}">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-white">{{ $message->user->name }}</span>
                                <span class="text-xs text-white/30">{{ $message->created_at->format('M d, g:i a') }}</span>
                            </div>
                            <div class="text-white/80 text-sm whitespace-pre-wrap leading-relaxed">{{ $message->message }}</div>
                            
                            @if($message->attachments && $message->attachments->count() > 0)
                                <div class="mt-3 pt-3 border-t border-white/5">
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($message->attachments as $attachment)
                                            <a href="{{ Storage::url($attachment->file_path) }}" target="_blank" class="flex items-center gap-2 px-2 py-1.5 bg-black/20 hover:bg-black/40 rounded-lg transition-colors text-xs text-white/60 hover:text-white">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                {{ $attachment->file_name }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Reply Box -->
            <div class="relative pl-20">
                <div class="absolute left-0 top-0 w-16 flex flex-col items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-500/20 border border-white/10 flex items-center justify-center text-gray-400 z-10">
                         {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
                
                <div class="glass-panel p-1 rounded-2xl border border-white/10">
                    <form method="POST" action="{{ route('tickets.reply', $ticket) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="relative">
                            <textarea name="message" id="replyMessage" rows="4" required
                                class="w-full bg-transparent border-0 rounded-xl px-4 py-3 text-white placeholder-white/20 focus:ring-0 resize-none"
                                placeholder="Type your reply here..."></textarea>
                            
                            @if(auth()->user()->hasRole(['admin', 'support-manager', 'support-agent']))
                                <button type="button" onclick="generateAiReply()" id="aiGenerateBtn" 
                                    class="absolute right-2 bottom-2 p-1.5 rounded-lg bg-purple-600/20 hover:bg-purple-600/40 text-purple-300 hover:text-white transition-all border border-purple-500/30 flex items-center gap-1 text-xs group"
                                    title="Generate AI Reply">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <span class="hidden group-hover:inline">AI Draft</span>
                                </button>
                            @endif
                        </div>
                        
                        <div class="flex justify-between items-center px-4 pb-2 pt-2 border-t border-white/5">
                            <div class="flex items-center gap-2">
                                <label class="cursor-pointer p-2 rounded-lg hover:bg-white/5 text-white/40 hover:text-white transition-colors" title="Attach Files">
                                    <input type="file" name="attachments[]" multiple class="hidden">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                </label>
                                <span class="text-xs text-white/30 hidden sm:inline">Markdown supported</span>
                            </div>
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-medium px-6 py-2 rounded-lg transition-colors flex items-center shadow-lg shadow-emerald-900/20">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                Send Reply
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Status & Actions Panel (Agents Only) -->
            @if(auth()->user()->hasRole(['admin', 'support-manager', 'support-agent']))
                <div class="glass-panel p-6 rounded-2xl border border-purple-500/30">
                    <h3 class="text-sm font-semibold text-white/90 mb-4">Agent Controls</h3>
                    
                    <!-- Status Workflow -->
                    <div class="mb-6">
                        <div class="text-xs text-white/40 mb-2">Change Status</div>
                        <form action="{{ route('agent.tickets.status', $ticket) }}" method="POST">
                            @csrf
                            <div class="flex gap-2">
                                <select name="status" class="flex-1 bg-white/5 border border-white/10 rounded-lg text-white text-sm px-3 py-2 focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 [&>option]:bg-gray-900 [&>option]:text-white">
                                    <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="waiting" {{ $ticket->status === 'waiting' ? 'selected' : '' }}>Waiting</option>
                                    <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                                <button type="submit" class="px-4 py-2 bg-purple-600 hover:bg-purple-500 text-white text-sm font-medium rounded-lg transition-colors">
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Assignment -->
                    <div class="mb-6">
                        <div class="text-xs text-white/40 mb-2">Assigned Agent</div>
                        <form action="{{ route('agent.tickets.assign', $ticket) }}" method="POST">
                            @csrf
                            <div class="flex gap-2">
                                <select name="assigned_to" class="flex-1 bg-white/5 border border-white/10 rounded-lg text-white text-sm px-3 py-2 focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500/50 [&>option]:bg-gray-900 [&>option]:text-white">
                                    <option value="">Unassigned</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ $ticket->assigned_to === $agent->id ? 'selected' : '' }}>
                                            {{ $agent->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium rounded-lg transition-colors">
                                    Assign
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Internal Note -->
                    <div>
                        <div class="text-xs text-white/40 mb-2">Add Internal Note</div>
                        <form action="{{ route('agent.tickets.note', $ticket) }}" method="POST">
                            @csrf
                            <textarea name="note" rows="3" class="w-full bg-white/5 border border-white/10 rounded-lg text-white text-sm px-3 py-2 placeholder-white/30 focus:ring-2 focus:ring-purple-500/50" placeholder="Internal note (not visible to customer)"></textarea>
                            <button type="submit" class="mt-2 w-full px-4 py-2 bg-white/10 hover:bg-white/15 text-white text-sm font-medium rounded-lg transition-colors border border-white/10">
                                Add Note
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Ticket Details -->
            <div class="glass-panel p-6 rounded-2xl border border-white/10">
                <h3 class="text-xs font-semibold text-white/40 uppercase tracking-wider mb-4">Ticket Details</h3>

                <!-- SLA Information (Agents Only) -->
                @if($ticket->slaPolicy && !$ticket->isResolved() && auth()->user()->hasRole(['admin', 'support-manager', 'support-agent']))
                    <div class="mb-6 pb-6 border-b border-white/5 space-y-4">
                        <h4 class="text-xs font-semibold text-white/50 uppercase tracking-wider">SLA Deadlines</h4>
                        
                        @if($ticket->response_due_at && $ticket->messages()->count() <= 1)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-white/60">Response</span>
                                @if(now()->gt($ticket->response_due_at))
                                    <span class="text-sm text-red-400 font-bold">Overdue {{ $ticket->response_due_at->diffForHumans() }}</span>
                                @else
                                    <span class="text-sm text-emerald-400 font-medium">Due {{ $ticket->response_due_at->diffForHumans() }}</span>
                                @endif
                            </div>
                        @endif

                        @if($ticket->resolution_due_at)
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-white/60">Resolution</span>
                                @if(now()->gt($ticket->resolution_due_at))
                                    <span class="text-sm text-red-400 font-bold">Overdue {{ $ticket->resolution_due_at->diffForHumans() }}</span>
                                @else
                                    <span class="text-sm text-blue-400 font-medium">Due {{ $ticket->resolution_due_at->diffForHumans() }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif
                
                <div class="space-y-4">
                    <div>
                        <div class="text-xs text-white/40 mb-1">Status</div>
                        @php
                            $statusClass = match($ticket->status) {
                                'open' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                'in_progress' => 'bg-yellow-500/20 text-yellow-300 border-yellow-500/30',
                                'waiting' => 'bg-orange-500/20 text-orange-300 border-orange-500/30',
                                'resolved' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                'closed' => 'bg-gray-500/20 text-gray-300 border-gray-500/30',
                                default => 'bg-gray-500/20 text-gray-300 border-gray-500/30',
                            };
                        @endphp
                        <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-medium border {{ $statusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </div>

                    @if($ticket->sentiment && auth()->user()->hasRole(['admin', 'support-manager', 'support-agent']))
                        <div>
                            <div class="text-xs text-white/40 mb-1">AI Sentiment Analysis</div>
                            <div class="flex items-center gap-2">
                                @php
                                    $sentimentColor = match($ticket->sentiment) {
                                        'positive' => 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20',
                                        'negative' => 'text-red-400 bg-red-500/10 border-red-500/20',
                                        default => 'text-gray-400 bg-white/5 border-white/10',
                                    };
                                    $icon = match($ticket->sentiment) {
                                        'positive' => '😊',
                                        'negative' => '😠',
                                        default => '😐',
                                    };
                                @endphp
                                <span class="px-2 py-1 rounded-lg text-xs font-medium border {{ $sentimentColor }} flex items-center gap-1">
                                    <span>{{ $icon }}</span>
                                    <span class="uppercase tracking-wider">{{ $ticket->sentiment }}</span>
                                </span>
                                @if($ticket->sentiment_score)
                                    <span class="text-xs text-white/30" title="Confidence Score">
                                        ({{ number_format($ticket->sentiment_score, 2) }})
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div>
                        <div class="text-xs text-white/40 mb-1">Priority</div>
                        <div class="flex items-center">
                            @php
                                $priorityColor = match($ticket->priority) {
                                    'urgent' => 'text-red-400',
                                    'high' => 'text-orange-400',
                                    'medium' => 'text-emerald-400',
                                    'low' => 'text-blue-400',
                                    default => 'text-white/50',
                                };
                            @endphp
                            <span class="w-2 h-2 rounded-full bg-current {{ $priorityColor }} mr-2"></span>
                            <span class="text-sm font-medium text-white uppercase tracking-wide">{{ $ticket->priority }}</span>
                        </div>
                    </div>

                    <div>
                        <div class="text-xs text-white/40 mb-1">Category</div>
                        <div class="text-sm text-white">{{ ucfirst($ticket->category ?? 'Not Specified') }}</div>
                    </div>

                    <div>
                        <div class="text-xs text-white/40 mb-1">Created</div>
                        <div class="text-sm text-white">{{ $ticket->created_at->format('M d, Y g:i A') }}</div>
                    </div>

                    @if($ticket->resolved_at)
                        <div>
                            <div class="text-xs text-white/40 mb-1">Resolved</div>
                            <div class="text-sm text-white">{{ $ticket->resolved_at->format('M d, Y g:i A') }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Activity Timeline -->
            @if($ticket->activityLogs->count() > 0)
                <div class="glass-panel p-6 rounded-2xl border border-white/10">
                    <h3 class="text-xs font-semibold text-white/40 uppercase tracking-wider mb-4">Activity Log</h3>
                    
                    <div class="space-y-4 relative">
                        <div class="absolute left-2 top-0 bottom-0 w-px bg-white/10"></div>
                        
                        @foreach($ticket->activityLogs as $log)
                            <div class="relative pl-8">
                                <div class="absolute left-0 top-1.5 w-4 h-4 rounded-full bg-purple-500/20 border-2 border-purple-500/50"></div>
                                <div class="text-xs text-white/70">{{ $log->description }}</div>
                                <div class="text-xs text-white/30 mt-1">{{ $log->created_at->diffForHumans() }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function generateAiReply() {
            const btn = document.getElementById('aiGenerateBtn');
            const textarea = document.getElementById('replyMessage');
            
            // Loading state
            btn.disabled = true;
            btn.innerHTML = `
                <svg class="animate-spin w-4 h-4 text-purple-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="ml-1 text-xs">Generating...</span>
            `;

            fetch('{{ route("agent.tickets.ai-reply", $ticket) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.reply) {
                    textarea.value = data.reply;
                    // Flash effect
                    textarea.classList.add('bg-purple-500/10');
                    setTimeout(() => textarea.classList.remove('bg-purple-500/10'), 500);
                } else {
                    alert('Could not generate reply. Please check API key configuration.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error generating reply.');
            })
            .finally(() => {
                // Reset button
                btn.disabled = false;
                btn.innerHTML = `
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span class="hidden group-hover:inline">AI Draft</span>
                `;
            });
        }
    </script>
    @endpush
</x-app-layout>
