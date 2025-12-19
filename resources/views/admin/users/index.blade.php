<x-admin-layout>
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-3xl font-medium text-white mb-2">User Management</h2>
            <p class="text-white/50">Manage system access and roles.</p>
        </div>
        
        <button class="bg-emerald-600 hover:bg-emerald-500 text-white font-medium px-5 py-2.5 rounded-xl transition-colors shadow-lg shadow-emerald-900/20 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Add New User
        </button>
    </div>

    <div class="glass-panel rounded-2xl overflow-hidden border border-white/10">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-white/10 bg-white/5">
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">User</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider">Joined</th>
                    <th class="px-6 py-4 text-xs font-semibold text-white/60 uppercase tracking-wider text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
                @foreach($users as $user)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center text-white font-medium border border-white/10">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-white">{{ $user->name }}</div>
                                <div class="text-sm text-white/40">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-2">
                            @forelse($user->roles as $role)
                                @php
                                    $badgeClass = match($role->slug) {
                                        'admin' => 'bg-purple-500/20 text-purple-300 border-purple-500/30',
                                        'support-manager' => 'bg-blue-500/20 text-blue-300 border-blue-500/30',
                                        'support-agent' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                        default => 'bg-gray-500/20 text-gray-300 border-gray-500/30',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-lg text-xs font-medium border {{ $badgeClass }}">
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-500/10 text-gray-400 border border-white/5">
                                    No Data
                                </span>
                            @endforelse
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-500/10 text-green-400">
                            <span class="w-1.5 h-1.5 mr-1.5 bg-green-400 rounded-full"></span>
                            Active
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-white/50">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button class="text-white/40 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="px-6 py-4 border-t border-white/10">
            {{ $users->links() }}
        </div>
    </div>
</x-admin-layout>
