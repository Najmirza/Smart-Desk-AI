<x-guest-layout>
    <div class="glass-card rounded-3xl p-8 md:p-12 w-full max-w-md mx-auto lg:mx-0 relative overflow-hidden backdrop-blur-xl bg-opacity-60 bg-black border border-white/10 shadow-2xl">
        <!-- Glow effects -->
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10">
            <h2 class="text-emerald-500 font-medium tracking-widest text-sm mb-12 uppercase">Security Check</h2>

            <h1 class="text-3xl font-medium text-white mb-3">Reset Password</h1>
            <p class="text-white/50 text-sm mb-8 leading-relaxed">
                Create a new, secure password for your account.
            </p>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div class="mb-5">
                    <div class="relative group">
                        <input type="email" name="email" id="email" required autofocus
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent text-white bg-white/5 border border-white/10 focus:border-emerald-500/50"
                            placeholder="Email"
                            value="{{ old('email', $request->email) }}"
                        >
                        <label for="email" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Email
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <div class="relative group">
                        <input type="password" name="password" id="password" required
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent text-white bg-white/5 border border-white/10 focus:border-emerald-500/50"
                            placeholder="Password"
                        >
                        <label for="password" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            New Password
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <div class="relative group">
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="form-input block w-full rounded-xl px-4 pt-6 pb-2 text-sm focus:ring-0 peer placeholder-transparent text-white bg-white/5 border border-white/10 focus:border-emerald-500/50"
                            placeholder="Confirm Password"
                        >
                        <label for="password_confirmation" 
                            class="absolute text-white/40 text-xs top-2 left-4 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:text-white/50 peer-focus:top-2 peer-focus:text-xs peer-focus:text-emerald-500">
                            Confirm Password
                        </label>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-medium py-3.5 rounded-xl transition-colors shadow-lg shadow-emerald-900/20">
                        Reset Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
