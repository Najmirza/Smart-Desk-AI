<x-admin-layout>
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-medium text-white mb-2">SLA Policies</h1>
            <p class="text-white/50">Define response and resolution times for ticket priorities.</p>
        </div>
        <a href="{{ route('admin.sla.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-purple-900/20 flex items-center text-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Policy
        </a>
    </div>

    <div class="glass-panel overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-white/70">
                <thead class="bg-white/5 uppercase font-medium border-b border-white/5">
                    <tr>
                        <th class="px-6 py-4">Policy Name</th>
                        <th class="px-6 py-4">Priority Scope</th>
                        <th class="px-6 py-4">Response Time (Min)</th>
                        <th class="px-6 py-4">Resolution Time (Min)</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($policies as $policy)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-medium text-white block">{{ $policy->name }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($policy->priority == 'urgent')
                                    <span class="px-2 py-1 rounded bg-red-500/20 text-red-400 text-xs border border-red-500/30 uppercase">{{ $policy->priority }}</span>
                                @elseif($policy->priority == 'high')
                                    <span class="px-2 py-1 rounded bg-orange-500/20 text-orange-400 text-xs border border-orange-500/30 uppercase">{{ $policy->priority }}</span>
                                @elseif($policy->priority == 'medium')
                                    <span class="px-2 py-1 rounded bg-blue-500/20 text-blue-400 text-xs border border-blue-500/30 uppercase">{{ $policy->priority }}</span>
                                @else
                                    <span class="px-2 py-1 rounded bg-gray-500/20 text-gray-400 text-xs border border-gray-500/30 uppercase">{{ $policy->priority }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">{{ $policy->response_time }} min</td>
                            <td class="px-6 py-4">{{ $policy->resolution_time }} min</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.sla.edit', $policy->id) }}" class="p-2 text-white/50 hover:text-white transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.sla.destroy', $policy->id) }}" method="POST" onsubmit="return confirm('Delete this policy?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-white/50 hover:text-red-400 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-white/50 bg-white/5 rounded-lg border-2 border-dashed border-white/5">
                                No SLA Policies defined. <a href="{{ route('admin.sla.create') }}" class="text-purple-400 hover:text-purple-300">Create one now</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
