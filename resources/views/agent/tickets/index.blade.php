<x-admin-layout>
    <!-- Main Wrapper: Forces dark theme for this dashboard specific area -->
    <div class="min-h-screen bg-[#05050A] relative overflow-hidden p-6 md:p-12">
        
        <!-- Ambient Background Effects -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[500px] bg-blue-900/20 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 pointer-events-none"></div>
        <!-- Grid Pattern -->
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px] pointer-events-none"></div>

        <!-- Main Content -->
        <div class="relative max-w-7xl mx-auto z-10">
            
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-4">
                    <a href="{{ route('agent.dashboard') }}" class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center hover:bg-white/10 transition-colors">
                        <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-b from-white via-white to-white/40">All Tickets</h1>
                        <p class="text-sm text-slate-500 mt-1">Manage and triage support requests</p>
                    </div>
                </div>
            </div>

            <!-- Filters Section -->
            <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 p-6 mb-8">
                <form method="GET" action="{{ route('agent.tickets.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    
                    <!-- Status Filter -->
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-2">Status</label>
                        <select name="status" class="w-full bg-[#0F0F16] border border-white/10 rounded-lg px-4 py-2.5 text-white text-sm focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all">
                            <option value="">All Statuses</option>
                            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="waiting" {{ request('status') === 'waiting' ? 'selected' : '' }}>Waiting</option>
                            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    <!-- Priority Filter -->
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-2">Priority</label>
                        <select name="priority" class="w-full bg-[#0F0F16] border border-white/10 rounded-lg px-4 py-2.5 text-white text-sm focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all">
                            <option value="">All Priorities</option>
                            <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                            <option value="critical" {{ request('priority') === 'critical' ? 'selected' : '' }}>Critical</option>
                        </select>
                    </div>

                    <!-- Assignment Filter -->
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-2">Assigned To</label>
                        <select name="assigned_to" class="w-full bg-[#0F0F16] border border-white/10 rounded-lg px-4 py-2.5 text-white text-sm focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all">
                            <option value="">All Agents</option>
                            <option value="unassigned" {{ request('assigned_to') === 'unassigned' ? 'selected' : '' }}>Unassigned</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ request('assigned_to') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-medium text-sm transition-all shadow-lg shadow-blue-600/20">
                            Apply Filters
                        </button>
                        <a href="{{ route('agent.tickets.index') }}" class="px-4 py-2.5 rounded-lg bg-white/5 border border-white/10 text-slate-400 hover:text-white hover:bg-white/10 transition-all">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </a>
                    </div>
                </form>
            </div>

            <!-- Tickets Table -->
            <div class="bg-white/5 backdrop-blur-xl rounded-2xl border border-white/10 overflow-hidden">
                @if($tickets->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-white/10">
                                    <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-4">Ticket</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-4">Customer</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-4">Status</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-4">Priority</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-4">Assigned To</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-4">Last Update</th>
                                    <th class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider px-6 py-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach($tickets as $ticket)
                                    <tr class="hover:bg-white/5 transition-colors group">
                                        <!-- Ticket Info -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-start gap-3">
                                                <div class="w-10 h-10 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-white group-hover:text-blue-400 transition-colors">#{{ $ticket->id }} - {{ Str::limit($ticket->title, 40) }}</div>
                                                    <div class="text-xs text-slate-500 mt-1">{{ $ticket->created_at->diffForHumans() }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Customer -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-blue-500 flex items-center justify-center text-white text-xs font-bold">
                                                    {{ strtoupper(substr($ticket->user->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div>
                                                    <div class="text-sm text-white">{{ $ticket->user->name ?? 'Unknown' }}</div>
                                                    <div class="text-xs text-slate-500">{{ $ticket->user->email ?? '-' }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 py-4">
                                            @php
                                                $statusColors = [
                                                    'open' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                                    'in_progress' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                                                    'waiting' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
                                                    'resolved' => 'bg-green-500/10 text-green-400 border-green-500/20',
                                                    'closed' => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
                                                ];
                                                $statusColor = $statusColors[$ticket->status] ?? $statusColors['open'];
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium border {{ $statusColor }}">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                {{ ucwords(str_replace('_', ' ', $ticket->status)) }}
                                            </span>
                                        </td>

                                        <!-- Priority -->
                                        <td class="px-6 py-4">
                                            @php
                                                $priorityColors = [
                                                    'low' => 'bg-slate-500/10 text-slate-400 border-slate-500/20',
                                                    'medium' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                                    'high' => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
                                                    'critical' => 'bg-red-500/10 text-red-400 border-red-500/20',
                                                ];
                                                $priorityColor = $priorityColors[$ticket->priority] ?? $priorityColors['low'];
                                            @endphp
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium border {{ $priorityColor }}">
                                                {{ ucfirst($ticket->priority) }}
                                            </span>
                                        </td>

                                        <!-- Assigned To -->
                                        <td class="px-6 py-4">
                                            <form method="POST" action="{{ route('agent.tickets.assign', $ticket) }}" class="min-w-[160px]">
                                                @csrf
                                                <div class="relative">
                                                    <select name="assigned_to" onchange="this.form.submit()" 
                                                        class="w-full appearance-none bg-[#0F0F16] border border-white/10 rounded-lg pl-9 pr-8 py-1.5 text-xs text-white focus:ring-1 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all cursor-pointer hover:bg-white/5">
                                                        <option value="" disabled>Select Agent</option>
                                                        @foreach($agents as $agent)
                                                            <option value="{{ $agent->id }}" {{ $ticket->assigned_to == $agent->id ? 'selected' : '' }}>
                                                                {{ $agent->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    
                                                    <!-- Agent Icon -->
                                                    <div class="absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                                        @if($ticket->assignedAgent)
                                                            <div class="w-4 h-4 rounded-full bg-gradient-to-br from-green-500 to-teal-500 flex items-center justify-center text-[8px] font-bold text-white">
                                                                {{ strtoupper(substr($ticket->assignedAgent->name, 0, 1)) }}
                                                            </div>
                                                        @else
                                                            <div class="w-4 h-4 rounded-full bg-slate-700 flex items-center justify-center text-[8px] font-bold text-slate-400">
                                                                ?
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Chevron -->
                                                    <div class="absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none">
                                                        <svg class="w-3 h-3 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                                    </div>
                                                </div>
                                            </form>
                                        </td>

                                        <!-- Last Update -->
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-slate-400">{{ $ticket->updated_at->diffForHumans() }}</div>
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('tickets.show', $ticket) }}" class="p-2 rounded-lg bg-white/5 border border-white/10 text-slate-400 hover:text-blue-400 hover:bg-blue-500/10 hover:border-blue-500/30 transition-all" title="View Details">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                </a>
                                                
                                                @if(!$ticket->assignedAgent)
                                                    <form method="POST" action="{{ route('agent.tickets.assign', $ticket) }}" class="inline">
                                                        @csrf
                                                        <input type="hidden" name="assigned_to" value="{{ auth()->id() }}">
                                                        <button type="submit" class="p-2 rounded-lg bg-white/5 border border-white/10 text-slate-400 hover:text-green-400 hover:bg-green-500/10 hover:border-green-500/30 transition-all" title="Assign to Me">
                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 border-t border-white/10">
                        {{ $tickets->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="text-center py-16">
                        <div class="w-20 h-20 rounded-full bg-white/5 border border-white/10 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-lg font-medium text-white mb-2">No tickets found</h3>
                        <p class="text-sm text-slate-500">Try adjusting your filters or check back later.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        @keyframes fade-in-up {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in-up {
            animation: fade-in-up 0.6s ease-out;
        }
    </style>
</x-admin-layout>
