<x-admin-layout>
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-medium text-white mb-2">Edit SLA Policy</h1>
            <p class="text-white/50">Update settings for "{{ $policy->name }}"</p>
        </div>

        <form method="POST" action="{{ route('admin.sla.update', $policy->id) }}" class="glass-panel p-8 rounded-2xl border border-white/10 space-y-6">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-white/70 mb-2">Policy Name</label>
                <input type="text" name="name" value="{{ old('name', $policy->name) }}" required 
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-white/70 mb-2">Applies to Priority</label>
                <select name="priority" required 
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all [&>option]:bg-gray-900">
                    <option value="urgent" {{ $policy->priority == 'urgent' ? 'selected' : '' }}>Urgent</option>
                    <option value="high" {{ $policy->priority == 'high' ? 'selected' : '' }}>High</option>
                    <option value="medium" {{ $policy->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="low" {{ $policy->priority == 'low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Response Time (Minutes)</label>
                    <input type="number" name="response_time" value="{{ old('response_time', $policy->response_time) }}" required min="1"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all">
                    <p class="mt-2 text-xs text-white/30">Target time for first agent reply.</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Resolution Time (Minutes)</label>
                    <input type="number" name="resolution_time" value="{{ old('resolution_time', $policy->resolution_time) }}" required min="1"
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all">
                    <p class="mt-2 text-xs text-white/30">Target time to resolve the ticket.</p>
                </div>
            </div>

            <div class="pt-6 border-t border-white/5 flex justify-end gap-3">
                <a href="{{ route('admin.sla.index') }}" class="px-6 py-2.5 rounded-xl border border-white/10 text-white/60 hover:text-white transition-colors text-sm font-medium">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-purple-900/20 text-sm">
                    Update Policy
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
