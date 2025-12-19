<x-admin-layout>
    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-medium text-white mb-2">Edit Article</h1>
            <p class="text-white/50">Update "{{ $article->title }}"</p>
        </div>

        <form method="POST" action="{{ route('admin.kb.update', $article->id) }}" class="glass-panel p-8 rounded-2xl border border-white/10 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Article Title</label>
                    <input type="text" name="title" value="{{ old('title', $article->title) }}" required 
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-white/70 mb-2">Category</label>
                    <select name="category" required 
                        class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all [&>option]:bg-gray-900">
                        <option value="getting_started" {{ $article->category === 'getting_started' ? 'selected' : '' }}>Getting Started</option>
                        <option value="features" {{ $article->category === 'features' ? 'selected' : '' }}>Platform Features</option>
                        <option value="billing" {{ $article->category === 'billing' ? 'selected' : '' }}>Billing & Subscription</option>
                        <option value="troubleshooting" {{ $article->category === 'troubleshooting' ? 'selected' : '' }}>Troubleshooting</option>
                        <option value="api" {{ $article->category === 'api' ? 'selected' : '' }}>API Documentation</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-white/70 mb-2">Content (Markdown Supported)</label>
                <textarea name="content" rows="12" required
                    class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-white/30 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all font-mono"
                    placeholder="# Introduction&#10;&#10;Write your article content here...">{{ old('content', $article->content) }}</textarea>
                <p class="mt-2 text-xs text-white/30">Use standard Markdown for formatting.</p>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_published" id="is_published" value="1" {{ $article->is_published ? 'checked' : '' }} class="rounded border-white/20 bg-white/5 text-purple-600 focus:ring-purple-500 focus:bg-purple-600 focus:ring-offset-0 w-5 h-5">
                <label for="is_published" class="text-sm text-white/70 select-none">Publish immediately</label>
            </div>

            <div class="pt-6 border-t border-white/5 flex justify-end gap-3">
                <a href="{{ route('admin.kb.index') }}" class="px-6 py-2.5 rounded-xl border border-white/10 text-white/60 hover:text-white transition-colors text-sm font-medium">Cancel</a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-500 hover:to-pink-500 text-white rounded-xl font-medium transition-all shadow-lg shadow-purple-900/20 text-sm">
                    Update Article
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
