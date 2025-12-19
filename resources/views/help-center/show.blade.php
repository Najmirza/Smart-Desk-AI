<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="mb-8">
            <a href="{{ route('help-center.index') }}" class="inline-flex items-center text-sm text-white/50 hover:text-white transition-colors mb-4">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Help Center
            </a>
            
            <div class="flex items-center gap-3 mb-4">
                <span class="px-2.5 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-300 text-xs font-semibold uppercase tracking-wide">
                    {{ ucfirst(str_replace('_', ' ', $article->category)) }}
                </span>
                <span class="text-white/30 text-sm">Updated {{ $article->updated_at->format('M d, Y') }}</span>
            </div>
            
            <h1 class="text-3xl md:text-4xl font-bold text-white leading-tight mb-8">{{ $article->title }}</h1>
        </div>

        <article class="glass-panel p-8 md:p-12 rounded-3xl border border-white/10 bg-[#05050A]/50">
            <div class="prose prose-invert prose-lg max-w-none">
                {{-- Requires a Markdown Parser. Using basic formatting for now, ideally use Str::markdown() if Laravel version supports it --}}
                {!! Str::markdown($article->content) !!}
            </div>
        </article>
        
        <div class="mt-12 text-center border-t border-white/5 pt-12">
            <p class="text-white/60 mb-4">Still need help?</p>
            <a href="{{ route('tickets.create') }}" class="inline-flex items-center px-6 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-white font-medium transition-all group">
                Contact Support
                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</x-app-layout>
