<x-admin-layout>
    <!-- Main Wrapper -->
    <div class="min-h-screen bg-[#05050A] relative overflow-hidden p-6 md:p-12">
        
        <!-- Ambient Background Effects -->
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-pink-900/20 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-900/20 blur-[120px] rounded-full pointer-events-none"></div>
        
        <!-- Content -->
        <div class="relative max-w-7xl mx-auto z-10">
            
            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-purple-200 mb-2">Performance Analytics</h1>
                <p class="text-slate-400">Track your support metrics and achievements.</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                
                <!-- Resolution Rate -->
                <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-slate-400 text-sm font-medium">Resolution Rate</span>
                            <span class="w-8 h-8 rounded-lg bg-purple-500/20 flex items-center justify-center text-purple-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                            </span>
                        </div>
                        <div class="text-3xl font-bold text-white mb-1">{{ $resolution_rate }}%</div>
                        <div class="text-xs text-slate-500">of assigned tickets resolved</div>
                    </div>
                </div>

                <!-- Total Resolved -->
                <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-green-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-slate-400 text-sm font-medium">Total Resolved</span>
                            <span class="w-8 h-8 rounded-lg bg-green-500/20 flex items-center justify-center text-green-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </span>
                        </div>
                        <div class="text-3xl font-bold text-white mb-1">{{ $total_resolved }}</div>
                        <div class="text-xs text-slate-500">lifetime resolutions</div>
                    </div>
                </div>

                <!-- This Week -->
                <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-slate-400 text-sm font-medium">This Week</span>
                            <span class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </span>
                        </div>
                        <div class="text-3xl font-bold text-white mb-1">{{ $resolved_this_week }}</div>
                        <div class="text-xs text-slate-500">tickets closed this week</div>
                    </div>
                </div>

                <!-- Total Assigned -->
                <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-slate-400 text-sm font-medium">Assigned</span>
                            <span class="w-8 h-8 rounded-lg bg-orange-500/20 flex items-center justify-center text-orange-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                            </span>
                        </div>
                        <div class="text-3xl font-bold text-white mb-1">{{ $total_assigned }}</div>
                        <div class="text-xs text-slate-500">active & closed tickets</div>
                    </div>
                </div>
            </div>

            <!-- Recently Resolved -->
            <div class="glass-panel rounded-2xl p-8 border border-white/5">
                <h3 class="text-lg font-medium text-white mb-6">Recently Resolved Tickets</h3>
                
                @if(count($recent_tickets) > 0)
                    <div class="space-y-4">
                        @foreach($recent_tickets as $ticket)
                            <div class="flex items-center justify-between p-4 rounded-xl bg-white/5 hover:bg-white/10 transition-colors border border-white/5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center text-green-400">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-white">#{{ $ticket->id }} - {{ $ticket->title }}</h4>
                                        <div class="text-xs text-slate-500">Resolved {{ $ticket->updated_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <a href="{{ route('tickets.show', $ticket) }}" class="text-xs text-purple-400 hover:text-purple-300">View Details &rarr;</a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 text-slate-500">
                        <p>No recently resolved tickets found.</p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-admin-layout>
