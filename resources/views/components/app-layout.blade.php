<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SmartDesk AI') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: #050507; /* Deepest dark */
            color: #ffffff;
        }
        
        /* STARTIFY AI-style Background */
        .STARTIFY AI-bg {
            background: linear-gradient(135deg, #0f0c29 0%, #302b63 100%);
            opacity: 0.4;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, #a855f7 0%, #ec4899 100%); /* Purple to Pink */
            color: white;
            box-shadow: 0 4px 12px rgba(168, 85, 247, 0.3);
            border: none;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 99px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .glow-text {
            text-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
        }
    </style>
</head>
<body class="antialiased h-full text-white overflow-hidden selection:bg-purple-500 selection:text-white">
    
    <!-- Ambient Background Glows -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0 bg-[#050507]">
        <!-- Top Left Purple -->
        <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] bg-purple-600/20 rounded-full blur-[120px] opacity-60"></div>
        <!-- Bottom Right Pink -->
        <div class="absolute bottom-[0%] -right-[10%] w-[40%] h-[40%] bg-pink-600/10 rounded-full blur-[100px] opacity-60"></div>
        <!-- Center Blue Accent -->
        <div class="absolute top-[30%] left-[30%] w-[30%] h-[30%] bg-blue-600/5 rounded-full blur-[150px]"></div>
    </div>

    <!-- Main Layout Wrapper -->
    <div class="fixed inset-0 flex z-10 overflow-hidden">
        
        <!-- Sidebar -->
        <aside class="w-72 flex-shrink-0 flex flex-col h-full relative z-20 m-6 mb-8">
            <!-- Logo Section -->
            <div class="px-6 mb-8 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center shadow-[0_0_20px_rgba(168,85,247,0.4)]">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <span class="font-bold text-2xl tracking-tight text-white font-sans">STARTIFY AI</span>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto space-y-4 px-2 custom-scrollbar">
                
                <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : 'text-white/50 hover:text-white' }} flex items-center px-6 py-4 rounded-xl group transition-all duration-300">
                    <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="font-medium text-[15px]">{{ __('Home') }}</span>
                </a>

                <a href="{{ route('tickets.index') }}" class="sidebar-link {{ request()->routeIs('tickets.index') ? 'active' : 'text-white/50 hover:text-white' }} flex items-center px-6 py-4 rounded-xl group transition-all duration-300">
                     <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="font-medium text-[15px]">{{ __('Community Feed') }}</span>
                </a>
                
                <div class="h-px bg-white/5 mx-6 my-4"></div>

                <a href="{{ route('help-center.index') }}" class="sidebar-link {{ request()->routeIs('help-center.*') ? 'active' : 'text-white/50 hover:text-white' }} flex items-center px-6 py-4 rounded-xl group transition-all duration-300">
                    <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <span class="font-medium text-[15px]">{{ __('Help Center') }}</span>
                </a>

                <a href="{{ route('tickets.create') }}" class="sidebar-link {{ request()->routeIs('tickets.create') ? 'active' : 'text-white/50 hover:text-white' }} flex items-center px-6 py-4 rounded-xl group transition-all duration-300">
                    <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span class="font-medium text-[15px]">{{ __('Billing Center') }}</span>
                </a>
                
                <!-- Divider -->
                <div class="h-px bg-white/5 mx-6 my-4"></div>

                <a href="{{ route('ai-chat.index') }}" class="sidebar-link {{ request()->routeIs('ai-chat.*') ? 'active' : 'text-white/50 hover:text-white' }} flex items-center px-6 py-4 rounded-xl group transition-all duration-300">
                    <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                    <span class="font-medium text-[15px]">{{ __('AI Chat Bot') }}</span>
                </a>
                 <a href="#" class="sidebar-link text-white/50 hover:text-white flex items-center px-6 py-4 rounded-xl group transition-all duration-300">
                    <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="font-medium text-[15px]">{{ __('Image Generator') }}</span>
                 </a>
                 <a href="#" class="sidebar-link text-white/50 hover:text-white flex items-center px-6 py-4 rounded-xl group transition-all duration-300">
                    <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                    <span class="font-medium text-[15px]">{{ __('Voice Generate') }}</span>
                 </a>
                 
                 <!-- Bottom Actions -->
                 <div class="pt-12 space-y-2">
                     <a href="#" class="sidebar-link text-white/50 hover:text-white flex items-center px-6 py-4 rounded-xl group">
                        <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="font-medium text-[15px]">{{ __('Register') }}</span>
                     </a>
                     
                     <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.edit') ? 'active' : 'text-white/50 hover:text-white' }} flex items-center px-6 py-4 rounded-xl group">
                        <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924-1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="font-medium text-[15px]">{{ __('Settings') }}</span>
                     </a>
                     
                     <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full sidebar-link text-white/50 hover:text-white flex items-center px-6 py-4 rounded-xl group cursor-pointer text-left">
                            <svg class="w-6 h-6 mr-4 opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span class="font-medium text-[15px]">{{ __('Logout') }}</span>
                        </button>
                    </form>
                 </div>
            </nav>
            
            <!-- User Profile (Floating) -->
            <div class="px-4 mt-4">
                 <div class="glass-panel p-4 rounded-[20px] flex items-center gap-4 border border-white/5 bg-gradient-to-br from-white/5 to-transparent relative overflow-hidden group">
                    <div class="absolute inset-0 bg-purple-500/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-12 h-12 rounded-xl bg-purple-500/20 flex items-center justify-center text-purple-300 font-bold border border-purple-500/30 relative z-10">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="relative z-10">
                        <div class="text-sm font-semibold text-white">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-white/40">openup@net.com</div>
                    </div>
                 </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col h-full relative z-10">
            <!-- Header -->
            <header class="h-24 flex-shrink-0 flex items-center justify-between px-8 py-6">
                <!-- Search Bar -->
                <div class="max-w-md w-full">
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" 
                            class="block w-full pl-12 pr-4 py-3.5 rounded-full bg-[#0a0a0f] border border-white/10 text-sm text-white placeholder-white/30 focus:border-purple-500/50 focus:ring-0 transition-all font-medium shadow-inner" 
                            placeholder="{{ __('Search') }}">
                    </div>
                </div>

                <!-- Right Actions -->
                <div class="flex items-center gap-4">
                     <!-- Theme Toggle -->
                    <div class="flex items-center bg-[#0a0a0f] rounded-full p-1 border border-white/10">
                        <button class="p-2 rounded-full text-white/40 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </button>
                        <button class="p-2 rounded-full bg-white/10 text-white shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                        </button>
                    </div>

                    <!-- Language Switcher -->
                    <div class="relative z-50">
                        <button onclick="toggleLanguageMenu(event)" id="lang-btn" class="px-5 py-3 rounded-full bg-[#0a0a0f] border border-white/10 text-white/70 text-sm flex items-center gap-2 hover:bg-white/5 transition-all">
                            <span class="w-6 h-6 rounded-full overflow-hidden flex items-center justify-center bg-white/10 text-xs font-bold text-white uppercase">
                                {{ app()->getLocale() }}
                            </span>
                            <span class="hidden md:inline">{{ strtoupper(app()->getLocale()) }}</span>
                            <svg id="lang-arrow" class="w-4 h-4 ml-1 opacity-50 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div id="lang-menu" class="absolute right-0 top-full mt-2 w-48 bg-[#0a0a0f] border border-white/10 rounded-xl shadow-xl opacity-0 pointer-events-none scale-95 transition-all transform origin-top-right backdrop-blur-xl">
                            <div class="py-2">
                                <a href="{{ route('lang.switch', 'en') }}" class="block px-4 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors {{ app()->getLocale() == 'en' ? 'text-purple-400 font-bold' : '' }}">English</a>
                                <a href="{{ route('lang.switch', 'es') }}" class="block px-4 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors {{ app()->getLocale() == 'es' ? 'text-purple-400 font-bold' : '' }}">Español</a>
                                <a href="{{ route('lang.switch', 'fr') }}" class="block px-4 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors {{ app()->getLocale() == 'fr' ? 'text-purple-400 font-bold' : '' }}">Français</a>
                                <a href="{{ route('lang.switch', 'de') }}" class="block px-4 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors {{ app()->getLocale() == 'de' ? 'text-purple-400 font-bold' : '' }}">Deutsch</a>
                                <a href="{{ route('lang.switch', 'zh_CN') }}" class="block px-4 py-2 text-sm text-white/70 hover:text-white hover:bg-white/5 transition-colors {{ app()->getLocale() == 'zh_CN' ? 'text-purple-400 font-bold' : '' }}">中文</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Upgrade Button -->
                    <button onclick="showUpgradeToast()" class="flex items-center gap-2 pl-4 pr-6 py-3 rounded-full bg-[#0a0a0f] border border-purple-500/30 shadow-[0_0_20px_rgba(168,85,247,0.15)] group hover:shadow-[0_0_30px_rgba(168,85,247,0.3)] transition-all">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 flex items-center justify-center -ml-1">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="text-sm font-semibold text-white">Upgrade</span>
                    </button>
                </div>
            </header>

            <!-- Inner Content Scrollable -->
            <div class="flex-1 overflow-y-auto custom-scrollbar px-8 pb-20">
                {{ $slot }}
            </div>
        </main>
    </div>
    <!-- Upgrade Toast/Banner -->
    <!-- Upgrade Toast/Banner -->
    <div id="upgrade-toast" class="fixed top-1/2 left-1/2 z-50 transform -translate-x-1/2 -translate-y-1/2 transition-all duration-300 pointer-events-none opacity-0 scale-95">
        <div class="glass-panel rounded-[2rem] p-16 flex flex-col items-center gap-8 border border-purple-500/20 shadow-2xl shadow-purple-500/10 w-[800px] bg-[#050507]/95 backdrop-blur-xl text-center">
            <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-purple-500 to-pink-500 flex items-center justify-center text-white shadow-xl shadow-purple-500/30 mb-4">
                <svg class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div>
                <h4 class="text-5xl font-bold text-white mb-4 tracking-tight">{{ __('Coming Soon') }}</h4>
                <p class="text-2xl text-purple-200 font-light">{{ __('This feature is currently under development.') }}</p>
            </div>
        </div>
    </div>

    <script>
        let toastTimeout;

        function showUpgradeToast() {
            const toast = document.getElementById('upgrade-toast');
            
            // Show
            toast.classList.remove('pointer-events-none', 'opacity-0', 'scale-95');
            toast.classList.add('pointer-events-auto', 'opacity-100', 'scale-100');
            
            // Clear existing timeout if manual clicking happens fast
            if (toastTimeout) clearTimeout(toastTimeout);

            // Auto Close after 2 seconds
            toastTimeout = setTimeout(() => {
                closeUpgradeToast();
            }, 2000);
        }

        function closeUpgradeToast() {
            const toast = document.getElementById('upgrade-toast');
            toast.classList.remove('pointer-events-auto', 'opacity-100', 'scale-100');
            toast.classList.add('pointer-events-none', 'opacity-0', 'scale-95');
        }

        // Language Menu
        function toggleLanguageMenu(e) {
            e.stopPropagation();
            const menu = document.getElementById('lang-menu');
            const arrow = document.getElementById('lang-arrow');
            
            if (menu.classList.contains('opacity-0')) {
                // Show
                menu.classList.remove('opacity-0', 'pointer-events-none', 'scale-95');
                arrow.classList.add('rotate-180');
            } else {
                // Hide
                menu.classList.add('opacity-0', 'pointer-events-none', 'scale-95');
                arrow.classList.remove('rotate-180');
            }
        }

        // Close when clicking outside
        document.addEventListener('click', function(e) {
            const menu = document.getElementById('lang-menu');
            const arrow = document.getElementById('lang-arrow');
            
            if (menu && !menu.classList.contains('opacity-0')) {
                menu.classList.add('opacity-0', 'pointer-events-none', 'scale-95');
                arrow.classList.remove('rotate-180');
            }
        });
    </script>
</body>
</html>
