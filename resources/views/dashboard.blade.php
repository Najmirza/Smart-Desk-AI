<x-app-layout>
    <!-- Hero Section -->
    <div class="glass-panel rounded-[32px] overflow-hidden mb-8 relative border border-white/5 shadow-2xl min-h-[400px] flex items-center">
        <!-- Background Effects -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#2e1d44] via-[#1a1425] to-[#0a0a0f] z-0"></div>
        <div class="absolute right-0 top-0 w-1/2 h-full bg-gradient-to-l from-purple-900/20 to-transparent z-0"></div>
        
        <!-- Content (Left Side - constrained width) -->
        <div class="relative z-10 p-12 max-w-2xl w-full md:w-3/5 lg:w-1/2">
            <h1 class="text-4xl md:text-5xl font-medium text-white mb-6 leading-tight tracking-tight">Welcome to SmartDesk AI</h1>
            <p class="text-lg text-white/50 mb-10 leading-relaxed font-light">
                Experience the next generation of customer support. Use our advanced AI tools to resolve issues faster.
            </p>
            
            <a href="{{ route('ai-chat.index') }}" class="px-8 py-3.5 inline-flex rounded-full border border-purple-500/30 bg-purple-500/10 text-white font-medium hover:bg-purple-500/20 hover:border-purple-500/50 transition-all items-center gap-3 group backdrop-blur-sm">
                <svg class="w-5 h-5 text-purple-400 group-hover:text-purple-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
                Chat with AI
            </a>
        </div>

        <!-- 3D Illustration (Right Side - Absolute) -->
        <div class="absolute right-0 top-1/2 -translate-y-1/2 z-20 w-[45%] h-[90%] hidden md:flex items-center justify-center pointer-events-none">
            <div class="relative w-full h-full max-w-[400px] max-h-[400px]">
                <!-- Rings -->
                <div class="absolute inset-0 border border-purple-500/20 rounded-full animate-[spin_10s_linear_infinite]"></div>
                <div class="absolute inset-4 border border-purple-500/10 rounded-full animate-[spin_15s_linear_infinite_reverse]"></div>
                
                <!-- Robot -->
                <img src="/images/ai_robot_3d.png" alt="AI Robot" class="absolute inset-0 w-full h-full object-contain animate-float drop-shadow-[0_0_50px_rgba(168,85,247,0.4)]" onerror="console.error('Image failed to load:', this.src)">
                
                <!-- Glow Platform -->
                <div class="absolute bottom-10 left-1/2 -translate-x-1/2 w-40 h-10 bg-purple-500/40 blur-xl rounded-full"></div>
            </div>
        </div>
    </div>

    <!-- Tabs & Action Row -->
    <div class="flex items-center justify-between mb-8">
        <!-- Tabs -->
        <div class="flex items-center gap-2 p-1.5 bg-[#0a0a0f] rounded-2xl border border-white/5">
            <button class="px-6 py-2.5 rounded-xl bg-white/10 text-white text-[15px] font-medium border border-white/5 shadow-inner flex items-center gap-2">
                <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                Features
            </button>
            <button class="px-6 py-2.5 rounded-xl text-white/40 text-[15px] font-medium hover:text-white hover:bg-white/5 transition-all flex items-center gap-2 cursor-not-allowed">
                <svg class="w-5 h-5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" /></svg>
                Tools
            </button>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <!-- Card 1: AI Chat Support (Working) -->
        <a href="{{ route('ai-chat.index') }}" class="group relative aspect-[1.1/1] rounded-[32px] overflow-hidden border border-white/5 bg-[#0a0a0f] hover:border-purple-500/40 transition-all duration-300 shadow-2xl">
            <!-- Image Area -->
            <div class="absolute top-3 left-3 right-3 bottom-24 rounded-[24px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1531746790731-6c087fecd65a?q=80&w=2895&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Support">
                 <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
            </div>
            
            <!-- Bottom Text Overlay -->
            <div class="absolute bottom-0 left-0 right-0 h-24 px-8 pb-2 flex items-center justify-between">
                <div>
                     <h3 class="text-xl font-medium text-white mb-1 group-hover:text-purple-400 transition-colors">AI Assistant</h3>
                     <p class="text-[13px] text-white/40 leading-tight max-w-[180px]">Chat with our AI to solve problems instantly.</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center border border-white/5 group-hover:bg-purple-500 group-hover:border-purple-500 transition-all">
                    <svg class="w-5 h-5 text-white/40 group-hover:text-white -rotate-45 transition-transform group-hover:rotate-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                </div>
            </div>
        </a>

        <!-- Card 2: Knowledge Base (Coming Soon) -->
        <div class="group relative aspect-[1.1/1] rounded-[32px] overflow-hidden border border-white/5 bg-[#0a0a0f] hover:border-white/10 transition-all duration-300 shadow-2xl grayscale opacity-75 cursor-not-allowed">
           <div class="absolute top-3 left-3 right-3 bottom-24 rounded-[24px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1456324504439-367cee101252?q=80&w=2940&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="History">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                <!-- Coming Soon Badge -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="px-4 py-2 bg-black/50 backdrop-blur-md border border-white/10 rounded-full text-white text-sm font-bold tracking-wider">COMING SOON</span>
                </div>
            </div>
            
            <div class="absolute bottom-0 left-0 right-0 h-24 px-8 pb-2 flex items-center justify-between">
                <div>
                     <h3 class="text-xl font-medium text-white mb-1">Knowledge Base</h3>
                     <p class="text-[13px] text-white/40 leading-tight max-w-[180px]">Instant access to helpful articles and guides.</p>
                </div>
            </div>
        </div>

        <!-- Card 3: Community (Coming Soon) -->
        <div class="group relative aspect-[1.1/1] rounded-[32px] overflow-hidden border border-white/5 bg-[#0a0a0f] hover:border-white/10 transition-all duration-300 shadow-2xl grayscale opacity-75 cursor-not-allowed">
            <div class="absolute top-3 left-3 right-3 bottom-24 rounded-[24px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2940&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Community">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                <!-- Coming Soon Badge -->
                <div class="absolute inset-0 flex items-center justify-center">
                    <span class="px-4 py-2 bg-black/50 backdrop-blur-md border border-white/10 rounded-full text-white text-sm font-bold tracking-wider">COMING SOON</span>
                </div>
            </div>
            
            <div class="absolute bottom-0 left-0 right-0 h-24 px-8 pb-2 flex items-center justify-between">
                <div>
                     <h3 class="text-xl font-medium text-white mb-1">Community</h3>
                     <p class="text-[13px] text-white/40 leading-tight max-w-[180px]">Connect with other users and share tips.</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Custom Animation CSS -->
    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</x-app-layout>
