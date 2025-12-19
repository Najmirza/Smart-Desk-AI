<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Header & Search -->
        <div class="text-center mb-16 px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-6">How can we help you?</h1>
            <p class="text-xl text-white/60 mb-8 max-w-2xl mx-auto">Search our knowledge base for answers to common questions and guides.</p>
            
            <form action="{{ route('help-center.index') }}" method="GET" class="relative max-w-2xl mx-auto">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 pl-14 text-white placeholder-white/40 focus:border-purple-500 focus:ring-1 focus:ring-purple-500 focus:outline-none transition-all shadow-xl shadow-purple-900/10 text-lg"
                    placeholder="Search for articles, guides, and troubleshooting...">
                <svg class="w-6 h-6 text-white/40 absolute left-5 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </form>
        </div>

        <!-- Categories -->
        @if(!request()->has('search'))
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-16">
                @foreach(['getting_started', 'features', 'billing', 'troubleshooting', 'api'] as $cat)
                    <a href="{{ route('help-center.index', ['category' => $cat]) }}" 
                       class="glass-panel p-4 rounded-xl text-center border border-white/5 hover:border-purple-500/50 transition-all hover:-translate-y-1 group {{ request('category') == $cat ? 'bg-purple-600/20 border-purple-500/50' : '' }}">
                        <div class="w-10 h-10 mx-auto rounded-full bg-white/5 flex items-center justify-center mb-3 group-hover:bg-purple-500/20 transition-colors">
                            @if($cat == 'getting_started') <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            @elseif($cat == 'features') <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            @elseif($cat == 'billing') <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            @elseif($cat == 'troubleshooting') <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            @else <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                            @endif
                        </div>
                        <span class="text-sm font-medium text-white group-hover:text-purple-300 transition-colors">{{ ucfirst(str_replace('_', ' ', $cat)) }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        <!-- Articles Grid -->
        <h2 class="text-xl font-semibold text-white mb-6">
            @if(request('search')) Search Results for "{{ request('search') }}"
            @elseif(request('category')) {{ ucfirst(str_replace('_', ' ', request('category'))) }} Articles
            @else Latest Articles
            @endif
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($articles as $article)
                <a href="{{ route('help-center.show', $article->slug) }}" class="glass-panel p-6 rounded-2xl border border-white/5 hover:border-purple-500/30 hover:shadow-lg hover:shadow-purple-900/10 transition-all group flex flex-col h-full">
                    <span class="text-xs font-semibold text-purple-400 mb-2 uppercase tracking-wide">{{ ucfirst(str_replace('_', ' ', $article->category)) }}</span>
                    <h3 class="text-lg font-bold text-white mb-3 group-hover:text-purple-300 transition-colors line-clamp-2">{{ $article->title }}</h3>
                    <p class="text-sm text-white/50 mb-4 line-clamp-3">{{ Str::limit(strip_tags(Str::markdown($article->content)), 100) }}</p>
                    <div class="mt-auto flex items-center text-xs text-white/30 border-t border-white/5 pt-4">
                        <span class="mr-auto">{{ $article->updated_at->format('M d, Y') }}</span>
                        <span class="flex items-center text-purple-400 group-hover:translate-x-1 transition-transform">
                            Read Article <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-12 text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/5 mb-4">
                        <svg class="w-8 h-8 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-medium text-white mb-2">No articles found</h3>
                    <p class="text-white/50">Try searching for something else or browse categories.</p>
                </div>
            @endforelse
        </div>
        
        @if($articles->hasPages())
            <div class="mt-8">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
