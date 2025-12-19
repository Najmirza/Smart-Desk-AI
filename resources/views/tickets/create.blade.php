<x-app-layout>
    <div class="max-w-3xl mx-auto">
        <div class="mb-8">
            <h2 class="text-3xl font-medium text-white mb-2">Create New Ticket</h2>
            <p class="text-white/50">Describe your issue and our AI will route it to the right expert.</p>
        </div>

        <div class="glass-panel p-8 rounded-2xl border border-white/10">
            <form method="POST" action="{{ route('tickets.store') }}" class="space-y-6" enctype="multipart/form-data">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Title</label>
                        <input type="text" name="title" required 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-all"
                            placeholder="Brief summary of the issue">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-white/70 mb-2">Category</label>
                        <select name="category" 
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-all [&>option]:bg-gray-900">
                            <option value="technical">Technical Issue</option>
                            <option value="billing">Billing & Account</option>
                            <option value="feature">Feature Request</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Priority</label>
                    <div class="grid grid-cols-4 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="priority" value="low" class="peer sr-only">
                            <div class="text-center py-3 rounded-xl border border-white/10 bg-white/5 peer-checked:bg-blue-500/20 peer-checked:border-blue-500/50 peer-checked:text-blue-300 transition-all hover:bg-white/10">
                                Low
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="priority" value="medium" class="peer sr-only" checked>
                            <div class="text-center py-3 rounded-xl border border-white/10 bg-white/5 peer-checked:bg-emerald-500/20 peer-checked:border-emerald-500/50 peer-checked:text-emerald-300 transition-all hover:bg-white/10">
                                Medium
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="priority" value="high" class="peer sr-only">
                            <div class="text-center py-3 rounded-xl border border-white/10 bg-white/5 peer-checked:bg-orange-500/20 peer-checked:border-orange-500/50 peer-checked:text-orange-300 transition-all hover:bg-white/10">
                                High
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="priority" value="urgent" class="peer sr-only">
                            <div class="text-center py-3 rounded-xl border border-white/10 bg-white/5 peer-checked:bg-red-500/20 peer-checked:border-red-500/50 peer-checked:text-red-300 transition-all hover:bg-white/10">
                                Urgent
                            </div>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Description</label>
                    <textarea name="description" rows="6" required
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition-all"
                        placeholder="Please provide detailed information about the problem..."></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Attachments</label>
                    <input type="file" name="attachments[]" multiple
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-500/10 file:text-emerald-400 hover:file:bg-emerald-500/20">
                </div>

                <div class="pt-4 flex items-center justify-end space-x-4">
                    <a href="{{ route('tickets.index') }}" class="text-white/60 hover:text-white transition-colors">Cancel</a>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-medium px-8 py-3 rounded-xl transition-colors shadow-lg shadow-emerald-900/20 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        Submit Ticket
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
