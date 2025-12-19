<x-app-layout>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-medium text-white mb-2">My Tickets</h2>
            <p class="text-white/50">Track and manage your support requests.</p>
        </div>
        
        <a href="{{ route('tickets.create') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-medium px-5 py-2.5 rounded-xl transition-colors shadow-lg shadow-emerald-900/20 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Create New Ticket
        </a>
    </div>

    @if (session('status'))
        <div class="mb-8 font-medium text-sm text-green-400 bg-green-900/20 border border-green-500/20 rounded-xl p-4 flex items-center">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('status') }}
        </div>
    @endif

    <div class="glass-panel rounded-2xl overflow-hidden border border-white/10">
        @if($tickets->count() > 0)
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10 bg-white/5">
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Ticket ID</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Subject</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Priority</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Created</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($tickets as $ticket)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="px-6 py-4 text-sm text-white/50 font-mono">
                        #{{ $ticket->id }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-white">{{ $ticket->title }}</div>
                        <div class="text-xs text-white/40">{{ Str::limit($ticket->description, 50) }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusClass = match($ticket->status) {
                                'open' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                'in_progress' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                                'resolved' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                'closed' => 'bg-gray-500/20 text-gray-300 border-gray-500/30',
                                default => 'bg-gray-500/20 text-gray-300 border-gray-500/30',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-lg text-xs font-medium border {{ $statusClass }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $priorityClass = match($ticket->priority) {
                                'urgent' => 'text-red-400',
                                'high' => 'text-orange-400',
                                'medium' => 'text-emerald-400',
                                'low' => 'text-blue-400',
                                default => 'text-white/50',
                            };
                        @endphp
                        <span class="text-xs font-medium {{ $priorityClass }} uppercase tracking-wider">
                            {{ $ticket->priority }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-white/50">
                        {{ $ticket->created_at->diffForHumans() }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('tickets.show', $ticket) }}" class="text-white/40 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="px-6 py-4 border-t border-white/10">
            {{ $tickets->links() }}
        </div>
        @else
            <div class="p-12 text-center">
                <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-lg font-medium text-white mb-2">No tickets found</h3>
                <p class="text-white/40 mb-6">You haven't created any support tickets yet.</p>
                <a href="{{ route('tickets.create') }}" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 font-medium transition-colors">
                    Create your first ticket
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
