<x-guest-layout>
    <!-- Header Navigation inside Guest Box Context -->
    <div class="absolute top-0 left-0 right-0 bg-white/80 backdrop-blur-md border-b border-slate-200/80 px-6 py-4 shadow-xs">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-xl font-black text-red-600 tracking-wider flex items-center gap-2">
                <span>🎬</span> AI MOVIE PICKER
            </a>
            <div class="flex items-center gap-4">
                <a href="/" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
                    Back to Home
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="text-sm font-bold text-red-600 hover:text-red-700 bg-red-50 px-3 py-1.5 rounded-lg transition">
                        Sign Up
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Card Body Container Adjustments -->
    <div class="w-full sm:max-w-md mx-auto mt-20 bg-white p-8 rounded-2xl border border-slate-200 shadow-xl">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-black text-slate-950 tracking-tight">Welcome Back</h2>
            <p class="text-slate-500 text-xs mt-1">Log into your persistent dashboard to start picking films.</p>
        </div>

        <!-- Session Status Messaging Wrapper -->
        <x-auth-session-status class="mb-4 p-3 bg-green-50 text-green-700 text-xs rounded-xl border border-green-200" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Address Input Unit -->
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
                           autofocus 
                           autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-red-600 font-medium" />
            </div>

            <!-- Password Input Unit with Interactive Toggle Script -->
            <div>
                <div class="flex justify-between items-center mb-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Password</label>
                    @if (Route::has('password.request'))
                        <a class="text-xs font-semibold text-red-600 hover:text-red-700 transition" href="{{ route('password.request') }}">
                            Forgot?
                        </a>
                    @endif
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 text-sm select-none">🔒</span>
                    <input id="password" 
                           class="block w-full pl-9 pr-10 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition"
                           type="password"
                           name="password"
                           placeholder="••••••••"
                           required 
                           autocomplete="current-password" />
                    
                    <!-- Visibility Action Hook Toggle Button -->
                    <button type="button" 
                            id="password-toggle" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer text-sm transition select-none"
                            aria-label="Toggle password visibility">
                        👁️
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-red-600 font-medium" />
            </div>

            <!-- Remember Me Session Toggle Element -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                    <input id="remember_me" 
                           type="checkbox" 
                           class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500/20 focus:ring-offset-0 bg-slate-50 accent-red-600 cursor-pointer" 
                           name="remember">
                    <span class="ms-2 text-xs font-semibold text-slate-600 group-hover:text-slate-800 transition">Keep me signed in</span>
                </label>
            </div>

            <!-- Primary Action Interactive Core Trigger -->
            <div class="pt-2">
                <button type="submit" class="w-full bg-slate-950 hover:bg-slate-900 text-white font-bold py-3 px-4 rounded-xl text-sm shadow-md hover:shadow-lg transition transform active:scale-98">
                    Sign In to Account
                </button>
            </div>
        </form>

        <!-- Dynamic Registration Redirection Footer Notice -->
        <p class="text-center text-xs font-semibold text-slate-500 mt-6">
            New to the platform? 
            <a href="{{ route('register') }}" class="text-red-600 hover:text-red-700 transition font-bold">Create an account</a>
        </p>
    </div>

    <!-- Absolute Base Wrapper Application Footer -->
    <footer class="absolute bottom-0 left-0 right-0 bg-white border-t border-slate-200 py-6 text-center text-xs text-slate-400">
        <p>&copy; {{ date('Y') }} AI Movie Picker Framework. Secured Gateway Hub.</p>
    </footer>

    <!-- Password Visibility DOM Handler Script Injection -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('password-toggle');

            if (toggleButton && passwordInput) {
                toggleButton.addEventListener('click', function () {
                    // Inspect the structural state property of target layout input
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    toggleButton.textContent = isPassword ? '🙈' : '👁️';
                });
            }
        });
    </script>
</x-guest-layout>