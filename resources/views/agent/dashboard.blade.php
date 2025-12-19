<x-admin-layout>
    <!-- Main Wrapper: Forces dark theme for this dashboard specific area -->
    <div class="min-h-screen bg-[#05050A] relative overflow-hidden p-6 md:p-12 rounded-3xl">
        
        <!-- Ambient Background Effects -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[500px] bg-purple-900/20 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 pointer-events-none"></div>
        <!-- Grid Pattern -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none"></div>

        <!-- Central Command Area -->
        <div class="relative max-w-6xl mx-auto z-10">
            
            <!-- Hero Section -->
            <div class="text-center mb-16 animate-fade-in-up">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-xs font-medium text-purple-300/80 mb-8 backdrop-blur-md shadow-lg shadow-purple-500/10">
                    <span class="relative flex h-2 w-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span>
                    </span>
                    <span>STARTIFY AI Super Agents 1.0</span>
                </div>
                
                <h1 class="text-4xl md:text-6xl font-bold text-transparent bg-clip-text bg-gradient-to-b from-white via-white to-white/40 mb-10 tracking-tight drop-shadow-sm">
                    Command Center
                </h1>

                <!-- Command Input -->
                <div class="relative max-w-3xl mx-auto group">
                    <!-- Glow Effect -->
                    <div class="absolute -inset-1 bg-gradient-to-r from-purple-600 to-blue-600 rounded-2xl opacity-20 group-hover:opacity-50 transition duration-500 blur-lg"></div>
                    
                    <div class="relative bg-[#0F0F16]/90 backdrop-blur-xl rounded-2xl border border-white/10 flex flex-col min-h-[140px] shadow-2xl">
                        <div class="flex items-center gap-3 p-4 border-b border-white/5">
                            <button class="flex items-center gap-2 text-purple-400 text-sm font-semibold hover:bg-white/5 px-2 py-1 rounded transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                AI Agent
                                <svg class="w-3 h-3 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <span class="h-4 w-px bg-white/10"></span>
                            <input type="text" 
                                   placeholder="Ask me anything or type '@' to reference a ticket..." 
                                   class="bg-transparent border-none focus:ring-0 text-white text-base flex-1 placeholder:text-slate-500 h-full py-1">
                        </div>
                        
                        <div class="mt-auto flex items-center justify-between p-3">
                            <div class="flex gap-1">
                                 <button class="p-2 rounded-lg hover:bg-white/10 text-slate-400 hover:text-white transition-colors" title="Upload Context">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                </button>
                                <button class="p-2 rounded-lg hover:bg-white/10 text-slate-400 hover:text-white transition-colors" title="Settings">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                </button>
                            </div>
                            <div class="flex gap-2 items-center">
                                <span class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold mr-2 hidden sm:block">Press Enter</span>
                                <button class="p-2 px-4 rounded-lg bg-white text-black hover:bg-purple-500 hover:text-white transition-all font-medium flex items-center gap-2 shadow-lg shadow-white/10">
                                    Execute
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Grid -->
                <div class="flex justify-center flex-wrap gap-6 md:gap-12 mt-12">
                    <a href="{{ route('agent.dashboard') }}" class="flex flex-col items-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center group-hover:bg-purple-600/20 group-hover:border-purple-500/50 group-hover:scale-110 transition-all duration-300 backdrop-blur-sm">
                            <svg class="w-6 h-6 text-slate-400 group-hover:text-purple-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-slate-500 group-hover:text-purple-300 transition-colors">Backlog</span>
                    </a>

                    <a href="{{ route('agent.tickets.index') }}" class="flex flex-col items-center gap-3 group">
                        <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center group-hover:bg-blue-600/20 group-hover:border-blue-500/50 group-hover:scale-110 transition-all duration-300 backdrop-blur-sm">
                            <svg class="w-6 h-6 text-slate-400 group-hover:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-slate-500 group-hover:text-blue-300 transition-colors">Tickets</span>
                    </a>

                    <div class="flex flex-col items-center gap-3 group opacity-50 cursor-not-allowed grayscale">
                        <div class="w-14 h-14 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center">
                            <svg class="w-6 h-6 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-xs font-medium text-slate-600">History</span>
                    </div>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="mt-20">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-xl text-white font-semibold flex items-center gap-2">
                        <span class="w-1 h-6 bg-purple-500 rounded-full"></span>
                        Overview
                    </h2>
                    
                    <!-- Custom Tabs -->
                    <div class="flex p-1 rounded-xl bg-white/5 border border-white/10 backdrop-blur-md">
                        <button class="px-4 py-1.5 rounded-lg bg-white/10 text-white text-xs font-medium shadow-sm ring-1 ring-white/5">Brief</button>
                        <button class="px-4 py-1.5 rounded-lg hover:bg-white/5 text-slate-400 hover:text-white text-xs font-medium transition-colors">Detailed</button>
                    </div>
                </div>

                <!-- Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    <!-- Stats Summary Card -->
                    <div class="group relative rounded-3xl overflow-hidden min-h-[220px] cursor-pointer ring-1 ring-white/10 hover:ring-purple-500/50 transition-all duration-500">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#13131F] to-[#0A0A0F]"></div>
                        <!-- Background Image subtle -->
                        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2864&auto=format&fit=crop')] bg-cover bg-center opacity-20 mix-blend-overlay group-hover:scale-105 transition-transform duration-700"></div>
                        
                        <div class="absolute inset-0 p-6 flex flex-col z-10">
                            <div class="flex justify-between items-start">
                                <div class="w-10 h-10 rounded-full bg-purple-500/10 border border-purple-500/20 flex items-center justify-center backdrop-blur-sm group-hover:bg-purple-500/20 transition-colors">
                                    <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <span class="bg-purple-500/10 text-purple-300 text-[10px] font-bold px-2 py-1 rounded border border-purple-500/20">LIVE</span>
                            </div>
                            
                            <div class="mt-auto">
                                <span class="text-5xl font-light text-white block mb-1 tracking-tighter">{{ $stats['open'] }}</span>
                                <h3 class="text-sm font-medium text-slate-400 mb-3">Open Tickets Queue</h3>
                                <div class="w-full h-1.5 bg-gray-800 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-purple-600 to-indigo-500 w-3/4 shadow-[0_0_10px_rgba(168,85,247,0.5)]"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Negative Sentiment / Urgent Card -->
                    <div class="group relative rounded-3xl overflow-hidden min-h-[220px] cursor-pointer ring-1 ring-white/10 hover:ring-red-500/50 transition-all duration-500">
                        <div class="absolute inset-0 bg-gradient-to-br from-[#1F1313] to-[#0A0A0F]"></div>
                        
                        <div class="absolute inset-0 p-6 flex flex-col z-10">
                            <div class="flex justify-between items-start">
                                <div class="w-10 h-10 rounded-full bg-red-500/10 border border-red-500/20 flex items-center justify-center backdrop-blur-sm group-hover:bg-red-500/20 transition-colors">
                                    <svg class="w-5 h-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <span class="bg-red-500/10 text-red-300 text-[10px] font-bold px-2 py-1 rounded border border-red-500/20 animate-pulse">URGENT</span>
                            </div>
                            
                            <div class="mt-auto">
                                <span class="text-5xl font-light text-white block mb-1 tracking-tighter">{{ $stats['negative_sentiment'] ?? 0 }}</span>
                                <h3 class="text-sm font-medium text-slate-400 mb-3">Unhappy Customers</h3>
                                
                                @if(isset($stats['negative_sentiment']) && $stats['negative_sentiment'] > 0)
                                    <a href="{{ route('agent.tickets.index', ['sentiment' => 'negative']) }}" class="inline-flex items-center gap-2 text-xs font-bold text-red-400 hover:text-red-300 transition-colors">
                                        View Tickets <span aria-hidden="true">&rarr;</span>
                                    </a>
                                @else
                                    <span class="text-xs text-green-400">No urgent sentiment issues.</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- My Tickets Card -->
                    <div class="group relative rounded-3xl overflow-hidden min-h-[220px] cursor-pointer ring-1 ring-white/10 hover:ring-blue-500/50 transition-all duration-500">
                        <div class="absolute inset-0 bg-[#0F0F16] group-hover:bg-[#13131C] transition-colors"></div>
                        <div class="absolute top-0 right-0 w-32 h-32 bg-blue-600/10 blur-[50px] rounded-full pointer-events-none"></div>
                        
                        <div class="absolute inset-0 p-6 flex flex-col">
                            <div class="flex items-center justify-between mb-6">
                                <div class="w-10 h-10 rounded-full bg-blue-500/10 border border-blue-500/20 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                </div>
                                <span class="text-xs font-semibold text-blue-300 bg-blue-500/10 border border-blue-500/20 px-2 py-1 rounded-md">
                                    {{ $my_tickets->count() }} Assigned
                                </span>
                            </div>
                            
                            <div class="mt-auto">
                                <h3 class="text-base font-medium text-white mb-4">My Assignments</h3>
                                <div class="space-y-3">
                                    @forelse($my_tickets->take(3) as $ticket)
                                        <div class="flex items-center gap-3 text-sm text-slate-400 group-hover:text-slate-200 transition-colors">
                                            <span class="w-2 h-2 rounded-full {{ $ticket->status === 'open' ? 'bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.6)]' : 'bg-slate-600' }}"></span>
                                            <span class="truncate">{{ Str::limit($ticket->title, 25) }}</span>
                                        </div>
                                    @empty
                                        <div class="text-sm text-slate-600 italic">No active assignments</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Unassigned / Quick Assign Card -->
                    <div class="group relative rounded-3xl overflow-hidden min-h-[220px] cursor-pointer ring-1 ring-white/10 hover:ring-orange-500/50 transition-all duration-500">
                        <div class="absolute inset-0 bg-gradient-to-bl from-[#1A100B] to-[#0A0A0F]"></div>
                        
                        <div class="absolute inset-0 p-6 flex flex-col">
                            <div class="w-10 h-10 rounded-full bg-orange-500/10 border border-orange-500/20 flex items-center justify-center mb-auto">
                                <svg class="w-5 h-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            
                            <div class="mt-auto">
                                <h3 class="text-base font-medium text-white mb-1">Action Required</h3>
                                <p class="text-sm text-slate-400 mb-5">{{ $unassigned_tickets->count() }} tickets waiting for triage</p>
                                
                                 @if($unassigned_tickets->count() > 0)
                                    <a href="{{ route('agent.tickets.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-orange-400 bg-orange-500/10 px-3 py-2 rounded-lg hover:bg-orange-500 hover:text-white transition-all">
                                        Go to Triage <span aria-hidden="true">&rarr;</span>
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-2 text-xs font-bold text-green-400 bg-green-500/10 px-3 py-2 rounded-lg">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        All Clear
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>