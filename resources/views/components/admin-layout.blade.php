<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'STARTIFY AI') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #05050A;
            color: #ffffff;
            overflow-x: hidden;
        }
        
        .STARTIFY AI-bg {
            background: 
                radial-gradient(circle at 10% 10%, rgba(76, 29, 149, 0.15) 0%, transparent 40%),
                radial-gradient(circle at 90% 10%, rgba(56, 189, 248, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(139, 92, 246, 0.05) 0%, transparent 60%);
            background-attachment: fixed;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }

        .sidebar-link {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.1) 0%, transparent 100%);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .sidebar-link:hover::before, .sidebar-link.active::before {
            transform: translateX(0);
        }

        .sidebar-link.active {
            border-left: 2px solid #a855f7;
            background: rgba(255, 255, 255, 0.02);
            color: #fff;
            text-shadow: 0 0 10px rgba(168, 85, 247, 0.5);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.01);
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        /* Toast animation */
        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .toast-show {
            animation: slideDown 0.3s ease-out;
        }
    </style>
    <script>
        // Global Toast Functionality
        window.toastTimeout = null;

        window.showUpgradeToast = function() {
            const toast = document.getElementById('upgrade-toast');
            if(!toast) return;
            
            toast.classList.remove('hidden');
            toast.classList.add('toast-show');
            
            if (window.toastTimeout) clearTimeout(window.toastTimeout);

            // Auto Close
            window.toastTimeout = setTimeout(() => {
                window.closeUpgradeToast();
            }, 2500);
        }

        window.closeUpgradeToast = function() {
            const toast = document.getElementById('upgrade-toast');
            if(!toast) return;
            
            toast.classList.add('hidden');
            toast.classList.remove('toast-show');
        }
    </script>
</head>
<body class="antialiased min-h-screen STARTIFY AI-bg relative">
    <!-- Starry Effect (CSS only simple implementation) -->
    <div class="fixed inset-0 pointer-events-none opacity-30" style="background-image: radial-gradient(white 1px, transparent 0); background-size: 50px 50px;"></div>

    <div class="relative z-10 flex h-screen overflow-hidden bg-[#05050A]">
        <!-- Sidebar -->
        <aside class="w-72 flex-shrink-0 flex flex-col pt-8 pb-4 pl-4 bg-[#05050A]">
            <div class="glass-panel w-full h-full rounded-l-none rounded-3xl flex flex-col overflow-hidden border-l-0 bg-[#0A0A12]/80">
                <!-- Logo -->
                <div class="p-8 flex items-center gap-3">
                    <div class="w-8 h-8 rounded bg-gradient-to-br from-white to-gray-400 flex items-center justify-center text-black font-bold text-xl">
                        S
                    </div>
                    <span class="text-xl font-bold tracking-tight text-white">STARTIFY AI</span>
                </div>
                
                <h3 class="px-8 text-xs font-medium text-white/40 uppercase tracking-widest mb-4">Main Menu</h3>

                <nav class="flex-1 overflow-y-auto space-y-2 px-4">
                    <a href="{{ route('agent.dashboard') }}" class="@if(request()->routeIs('agent.dashboard')) active @endif sidebar-link flex items-center px-4 py-3 rounded-xl text-white/60 hover:text-white group">
                        <span class="w-8 h-8 rounded-full bg-purple-500/10 flex items-center justify-center mr-3 group-hover:bg-purple-500/20 transition-colors">
                            <svg class="w-4 h-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </span>
                        Home
                    </a>
                    
                    <a href="{{ route('agent.tickets.index') }}" class="@if(request()->routeIs('agent.tickets.*')) active @endif sidebar-link flex items-center px-4 py-3 rounded-xl text-white/60 hover:text-white group">
                        <span class="w-8 h-8 rounded-full bg-blue-500/10 flex items-center justify-center mr-3 group-hover:bg-blue-500/20 transition-colors">
                            <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </span>
                        All Tickets
                    </a>

                    <a href="{{ route('agent.performance') }}" class="@if(request()->routeIs('agent.performance')) active @endif sidebar-link flex items-center px-4 py-3 rounded-xl text-white/60 hover:text-white group">
                        <span class="w-8 h-8 rounded-full bg-pink-500/10 flex items-center justify-center mr-3 group-hover:bg-pink-500/20 transition-colors">
                            <svg class="w-4 h-4 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        Performance
                    </a>

                    <a href="{{ route('admin.kb.index') }}" class="@if(request()->routeIs('admin.kb.*')) active @endif sidebar-link flex items-center px-4 py-3 rounded-xl text-white/60 hover:text-white group">
                        <span class="w-8 h-8 rounded-full bg-purple-500/10 flex items-center justify-center mr-3 group-hover:bg-purple-500/20 transition-colors">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </span>
                        Knowledge Base
                    </a>

                    <a href="{{ route('admin.sla.index') }}" class="@if(request()->routeIs('admin.sla.*')) active @endif sidebar-link flex items-center px-4 py-3 rounded-xl text-white/60 hover:text-white group">
                        <span class="w-8 h-8 rounded-full bg-orange-500/10 flex items-center justify-center mr-3 group-hover:bg-orange-500/20 transition-colors">
                            <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </span>
                        SLA Policies
                    </a>
                </nav>
                
                <!-- Upgrade Card -->
                <div class="p-4 mt-auto">
                    <div class="glass-panel p-4 rounded-xl relative overflow-hidden group">
                        <div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-blue-600/20 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
                        <div class="flex flex-col items-center text-center relative z-10">
                            <div class="w-10 h-10 mb-3 bg-gradient-to-tr from-cyan-400 to-blue-500 rounded-lg shadow-lg shadow-cyan-500/30"></div>
                            <button onclick="window.showUpgradeToast()" class="w-full py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-white/5 text-xs font-semibold tracking-wide transition-all cursor-pointer relative z-20">
                                Upgrade Premium
                            </button>
                        </div>
                    </div>
                </div>

                <!-- User Profile -->
                <div class="p-4 border-t border-white/5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-white/60 hover:text-white transition-colors hover:bg-white/5 rounded-lg">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-r from-purple-500 to-indigo-500 mr-3"></div>
                            <span class="flex-1 text-left">{{ Auth::user()->name }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8 relative bg-[#05050A]">
            <!-- Top Header -->
            <header class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-light text-white">Dashboard</h2>
                <div class="flex items-center gap-4">
                    <button class="flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 hover:bg-white/10 border border-white/5 text-sm text-white/70 transition-all">
                        <span class="w-2 h-2 rounded-full bg-purple-400 animate-pulse"></span>
                        API Platform
                    </button>
                    <button class="p-2 rounded-full bg-white/5 hover:bg-white/10 border border-white/5 text-white/70">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </button>
                </div>
            </header>

            {{ $slot }}
        </main>
    </div>
    <!-- Upgrade Toast/Banner -->
    <!-- Upgrade Toast/Banner -->
    <div id="upgrade-toast" class="fixed top-6 right-6 z-[9999] hidden">
        <div class="glass-panel rounded-2xl p-4 flex items-center gap-4 min-w-[300px]">
            <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-purple-500 to-pink-500 flex items-center justify-center text-white">
                ⚡
            </div>
            <div class="flex-1">
                <h4 class="text-sm font-bold text-white">Coming Soon</h4>
                <p class="text-xs text-white/60">This feature is under development.</p>
            </div>
            <button onclick="window.closeUpgradeToast()" class="text-white/40 hover:text-white cursor-pointer">
                ✕
            </button>
        </div>
    </div>


</body>
</html>
