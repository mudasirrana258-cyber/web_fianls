<x-guest-layout>
    <div class="absolute top-0 left-0 right-0 bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-6 py-4 shadow-xs">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-black text-red-600 tracking-wider flex items-center gap-2">
                <span>🎬</span> AI MOVIE PICKER
            </a>
            <div class="flex items-center gap-4">
                <a href="/" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
                    Back to Home
                </a>
                <a href="{{ route('login') }}" class="text-sm font-bold text-slate-600 hover:text-slate-900 transition">
                    Sign In
                </a>
            </div>
        </div>
    </div>

    <div class="w-full sm:max-w-md mx-auto mt-24 bg-white p-8 rounded-2xl border border-slate-200 shadow-xl">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-black text-slate-950 tracking-tight">Create Your Account</h2>
            <p class="text-slate-500 text-xs mt-1">Join to build and cache your custom AI movie watch list.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Full Name</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-sm select-none">👤</span>
                    <input id="name" 
                           class="block w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition" 
                           type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           placeholder="John Doe"
                           required 
                           autofocus 
                           autocomplete="name" />
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-xs text-red-600 font-medium" />
            </div>

            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Email Address</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-sm select-none">✉️</span>
                    <input id="email" 
                           class="block w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="you@example.com"
                           required 
                           autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600 font-medium" />
            </div>

            <div>
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-sm select-none">🔒</span>
                    <input id="password" 
                           class="block w-full pl-9 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition"
                           type="password"
                           name="password"
                           placeholder="••••••••"
                           required 
                           autocomplete="new-password" />
                    
                    <button type="button" 
                            id="password-toggle" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer text-sm transition select-none">
                        👁️
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-600 font-medium" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Confirm Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-sm select-none">🛡️</span>
                    <input id="password_confirmation" 
                           class="block w-full pl-9 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition"
                           type="password"
                           name="password_confirmation"
                           placeholder="••••••••"
                           required 
                           autocomplete="new-password" />
                    
                    <button type="button" 
                            id="confirm-password-toggle" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer text-sm transition select-none">
                        👁️
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-xs text-red-600 font-medium" />
            </div>

            <div class="pt-3">
                <button type="submit" class="w-full bg-slate-950 hover:bg-slate-900 text-white font-bold py-3 px-4 rounded-xl text-sm shadow-md hover:shadow-lg transition transform active:scale-98 cursor-pointer">
                    Create Free Account
                </button>
            </div>
        </form>

        <p class="text-center text-xs font-semibold text-slate-500 mt-6">
            Already have an account? 
            <a href="{{ route('login') }}" class="text-red-600 hover:text-red-700 transition font-bold">Sign in instead</a>
        </p>
    </div>

    <footer class="absolute bottom-0 left-0 right-0 bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        <p>&copy; {{ date('Y') }} AI Movie Picker Framework. Secured Registration Gateway.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Setup utility function to bind visibility behaviors natively
            function bindToggle(inputFieldId, buttonFieldId) {
                const inputEl = document.getElementById(inputFieldId);
                const buttonEl = document.getElementById(buttonFieldId);

                if (buttonEl && inputEl) {
                    buttonEl.addEventListener('click', function () {
                        const isPassword = inputEl.getAttribute('type') === 'password';
                        inputEl.setAttribute('type', isPassword ? 'text' : 'password');
                        buttonEl.textContent = isPassword ? '🙈' : '👁️';
                    });
                }
            }

            // Bind triggers to standard security layout input components
            bindToggle('password', 'password-toggle');
            bindToggle('password_confirmation', 'confirm-password-toggle');
        });
    </script>
</x-guest-layout>