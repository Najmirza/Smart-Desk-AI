<x-guest-layout>
    <div class="glass-card rounded-3xl p-8 md:p-12 w-full max-w-md mx-auto lg:mx-0 relative overflow-hidden backdrop-blur-xl bg-opacity-60 bg-black border border-white/10 shadow-2xl">
        <!-- Glow effects -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <h2 class="text-emerald-500 font-medium tracking-widest text-sm mb-12 uppercase">STARTIFY AI</h2>

            <h1 class="text-3xl font-medium text-white mb-3">Welcome Back, Stratify AI.</h1>
            <p class="text-white/50 text-sm mb-8 leading-relaxed">
                From documents to data streams, AI has prepared the insights you need. Continue with clarity.
            </p>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-400 bg-green-900/20 border border-green-500/20 rounded-xl p-4">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <div class="relative group">
                        <input type="email" name="email" id="email" required autofocus
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent"
                            placeholder="Email"
                            value="{{ old('email') }}"
                        >
                        <label for="email" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Username or Email
                        </label>
                    </div>
                     @error('email')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="relative group">
                        <input type="password" name="password" id="password" required
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent"
                            placeholder="Password"
                        >
                        <label for="password" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Password
                        </label>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-3.5 rounded-xl transition-colors shadow-lg shadow-emerald-900/20">
                        Log In
                    </button>
                </div>
                
                <div class="flex items-center justify-end mt-4">
                    <a href="{{ route('password.request') }}" class="text-sm text-emerald-400 hover:text-emerald-300 transition-colors">
                        Forgot your password?
                    </a>
                </div>
            </form>

            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-white/10"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-2 bg-transparent text-xs text-white/30 tracking-widest uppercase bg-[#18181b]">or</span> 
                    <!-- Note: bg color matches approximate card color to hide line -->
                </div>
            </div>

            
            <div class="grid grid-cols-3 gap-4 mb-8">
                <button class="flex items-center justify-center py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/5 transition-colors group">
                    <!-- Google SVG -->
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12.545,10.239v3.821h5.445c-0.712,2.315-2.647,3.972-5.445,3.972c-3.332,0-6.033-2.536-6.033-6.004s2.701-6.004,6.033-6.004c1.524,0,2.906,0.56,3.96,1.498l2.766-2.825C17.548,2.924,15.197,1.86,12.545,1.86c-5.748,0-10.409,4.608-10.409,10.174s4.661,10.174,10.409,10.174c5.196,0,9.916-3.797,9.916-10.124c0-0.73-0.081-1.397-0.186-2.03L12.545,10.239z" fill="#DB4437"/>
                        <!-- Normally I would use full colored SVG but keeping somewhat mono/styled for this vibe if needed, but original has colors -->
                        <path d="M12.48 10.92V13.89H17.64C17.39 15.35 15.54 17.07 12.48 17.07C9.72 17.07 7.52 14.83 7.52 12.07C7.52 9.31 9.72 7.07 12.48 7.07C14.05 7.07 15.1 7.75 15.71 8.33L17.81 6.23C16.48 4.99 14.67 4.14 12.48 4.14C8.04 4.14 4.41 7.69 4.41 12.07C4.41 16.45 8.04 20 12.48 20C17.13 20 20.21 16.73 20.21 12.18C20.21 11.45 20.14 10.96 20.04 10.32L12.48 10.92V10.92Z" fill="#EA4335" fill-opacity="0"/>
                        <!-- Actually replacing with a simpler colored google icon path or just use the one provided locally if possible. Using standard colored path for now -->
                         <path d="M23.49,12.27c0,-0.82 -0.07,-1.42 -0.22,-2.03l-11.27,0l0,4.09l6.47,0c-0.29,1.48 -1.13,2.73 -2.39,3.58l0,2.95l3.85,0c2.25,-2.09 3.56,-5.17 3.56,-8.59Z" fill="#4285F4"/>
                         <path d="M12,24c3.24,0 5.95,-1.08 7.93,-2.91l-3.85,-2.95c-1.07,0.72 -2.45,1.16 -4.08,1.16c-3.13,0 -5.77,-2.11 -6.72,-4.94l-3.98,0l0,3.12c1.97,3.91 6.02,6.52 10.7,6.52Z" fill="#34A853"/>
                         <path d="M5.28,14.29c-0.24,-0.71 -0.38,-1.46 -0.38,-2.29c0,-0.83 0.14,-1.59 0.38,-2.29l0,-3.12l-3.98,0c-0.81,1.61 -1.27,3.4 -1.27,5.41c0,2.01 0.46,3.8 1.28,5.41l3.98,-3.12Z" fill="#FBBC05"/>
                         <path d="M12,4.75c1.78,0 3.35,0.61 4.6,1.8l3.41,-3.41c-2.07,-1.93 -4.78,-3.14 -8.01,-3.14c-4.68,0 -8.73,2.61 -10.7,6.52l3.98,3.12c0.95,-2.83 3.59,-4.94 6.72,-4.94Z" fill="#EA4335"/>
                    </svg>
                </button>
                <button class="flex items-center justify-center py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/5 transition-colors group">
                     <!-- Facebook -->
                    <svg class="w-5 h-5 text-[#1877F2] group-hover:text-[#1877F2]/80 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </button>
                <button class="flex items-center justify-center py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/5 transition-colors group">
                    <!-- Apple -->
                    <svg class="w-5 h-5 text-white group-hover:text-white/80 transition-colors" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.74 1.18 0 2.29-1.23 3.91-1.23 1.51.09 2.52.68 3.19 1.63-2.9 1.68-2.39 6.27.79 7.6-.58 1.48-1.29 2.94-2.15 4.09-.54.73-1.12 1.48-1.82 2.14zm-4.66-15.68c.55-1.57 1.7-2.6 3.19-2.6.21 1.61-.92 2.94-2.24 3.52-.76.35-1.74.24-2.19-.08-.16-.24-.26-.53-.26-.84z"/>
                    </svg>
                </button>
            </div>

            <div class="flex items-center justify-between text-xs text-white/50">
                <span>Don't have an account yet? <a href="{{ route('register') }}" class="text-white hover:text-emerald-400 font-medium transition-colors ml-1">Register</a></span>
                <a href="#" class="hover:text-emerald-400 transition-colors border-b border-transparent hover:border-emerald-400 pb-0.5">Contact Support</a>
            </div>
        </div>
    </div>
</x-guest-layout>
