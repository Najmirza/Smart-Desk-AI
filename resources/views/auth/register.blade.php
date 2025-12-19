<x-guest-layout>
    <div class="glass-card rounded-3xl p-8 md:p-12 w-full max-w-md mx-auto lg:mx-0 relative overflow-hidden backdrop-blur-xl bg-opacity-60 bg-black border border-white/10 shadow-2xl">
        <!-- Glow effects -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-orange-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <h2 class="text-emerald-500 font-medium tracking-widest text-sm mb-8 uppercase">STARTIFY AI</h2>

            <h1 class="text-3xl font-medium text-white mb-3">Create Account</h1>
            <p class="text-white/50 text-sm mb-6 leading-relaxed">
                Join our platform to access AI-driven insights.
            </p>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div>
                    <div class="relative group">
                        <input type="text" name="name" id="name" required autofocus
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent"
                            placeholder="Name"
                            value="{{ old('name') }}"
                        >
                        <label for="name" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Full Name
                        </label>
                    </div>
                    @error('name')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="relative group">
                        <input type="email" name="email" id="email" required
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent"
                            placeholder="Email"
                            value="{{ old('email') }}"
                        >
                        <label for="email" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Email Address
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
                    @error('password')
                        <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="relative group">
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent"
                            placeholder="Confirm Password"
                        >
                        <label for="password_confirmation" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Confirm Password
                        </label>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-3.5 rounded-xl transition-colors shadow-lg shadow-emerald-900/20">
                        Register
                    </button>
                </div>
            </form>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center" aria-hidden="true">
                    <div class="w-full border-t border-white/10"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-2 bg-transparent text-xs text-white/30 tracking-widest uppercase bg-[#18181b]">or</span>
                </div>
            </div>

            <div class="text-center">
                 <span class="text-xs text-white/50">Already have an account? <a href="{{ route('login') }}" class="text-white hover:text-emerald-400 font-medium transition-colors ml-1">Log In</a></span>
            </div>
        </div>
    </div>
</x-guest-layout>
