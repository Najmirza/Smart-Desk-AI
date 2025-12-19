<x-guest-layout>
    <div class="glass-card rounded-3xl p-8 md:p-12 w-full max-w-md mx-auto lg:mx-0 relative overflow-hidden backdrop-blur-xl bg-opacity-60 bg-black border border-white/10 shadow-2xl">
        <!-- Glow effects -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <h2 class="text-emerald-500 font-medium tracking-widest text-sm mb-12 uppercase">Recover Access</h2>

            <h1 class="text-3xl font-medium text-white mb-3">Forgot Password?</h1>
            <p class="text-white/50 text-sm mb-8 leading-relaxed">
                No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <div class="relative group">
                        <input type="email" name="email" id="email" required autofocus
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent text-white bg-white/5 border border-white/10 focus:border-emerald-500/50"
                            placeholder="Email"
                            value="{{ old('email') }}"
                        >
                        <label for="email" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Email
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-3.5 rounded-xl transition-colors shadow-lg shadow-emerald-900/20 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Email Password Reset Link
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center">
                 <a href="{{ route('login') }}" class="text-white/50 hover:text-white text-sm transition-colors flex items-center justify-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Back to Login
                 </a>
            </div>
        </div>
    </div>
</x-guest-layout>
