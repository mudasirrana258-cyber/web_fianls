<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Movie Picker - Discover Your Next Favorite Film</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen font-sans antialiased">

    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200/80 shadow-xs">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center max-w-6xl">
            <a href="/" class="text-xl font-black text-red-600 tracking-wider flex items-center gap-2">
                <span>🎬</span> AI MOVIE PICKER
            </a>

            <nav class="flex items-center gap-4">
    @if (Route::has('login'))
        @auth
            <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition">Go to Dashboard</a>
        @else
            <a href="{{ route('admin.login') }}" class="text-xs font-bold uppercase tracking-wider text-amber-600 hover:text-amber-700 bg-amber-50 px-3 py-1.5 rounded-md border border-amber-200 transition">
                Admin Portal
            </a>
            
            <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
                Sign In
            </a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="bg-red-600 hover:bg-red-700 text-white text-sm font-bold px-4 py-2 rounded-xl shadow-md hover:shadow-lg transition">
                    Get Started Free
                </a>
            @endif
        @endauth
    @endif
</nav>
        </div>
    </header>

    <main class="container mx-auto px-6 max-w-6xl">
        <section class="py-16 md:py-24 text-center max-w-3xl mx-auto">
            <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 text-xs font-bold px-3 py-1 rounded-full border border-red-100 mb-6 uppercase tracking-wider">
                ✨ Powered by AI
            </span>
            <h1 class="text-4xl md:text-6xl font-black tracking-tight text-slate-950 leading-tight">
                Stop scrolling. Start <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-rose-500">watching instantly</span>.
            </h1>
            <p class="mt-6 text-lg text-slate-600 leading-relaxed">
                Tell our advanced AI framework how you feel by picking a genre. Get an immediate, highly rated movie recommendation alongside high-resolution poster artwork.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-slate-950 hover:bg-slate-900 text-white font-bold px-8 py-4 rounded-2xl shadow-xl transition transform hover:-translate-y-0.5">
                    Create Your Account
                </a>
                <a href="#features" class="bg-white hover:bg-slate-100 text-slate-700 font-semibold px-8 py-4 rounded-2xl border border-slate-200 shadow-xs transition">
                    See How It Works
                </a>
            </div>
        </section>

        <section id="features" class="py-16 border-t border-slate-200">
            <div class="text-center max-w-xl mx-auto mb-16">
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-950 tracking-tight">Engineered for Film Lovers</h2>
                <p class="text-slate-500 mt-2 text-sm">Everything you need to bypass decision paralysis and cache your library records smoothly.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center text-xl font-bold mb-6">🤖</div>
                    <h3 class="text-lg font-bold text-slate-950 mb-2">AI Intent Processing</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Uses OpenRouter integration to scan advanced open-source LLMs. No generic randomized lists—only smart recommendations.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold mb-6">🖼️</div>
                    <h3 class="text-lg font-bold text-slate-950 mb-2">Live Graphic Metadata</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Pipes query returns straight into OMDb schema networks to pull matching official theatrical artwork and data parameters.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold mb-6">📊</div>
                    <h3 class="text-lg font-bold text-slate-950 mb-2">Central Admin Logs</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Includes a dedicated engine logging layout for the static system admin profile to watch API requests parse in real-time.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-gradient-to-b from-white to-slate-100 p-8 md:p-12 rounded-3xl border border-slate-200 shadow-xs mb-20 text-center">
            <h3 class="text-xl font-bold text-slate-950">Ready to build your ultimate watch list?</h3>
            <p class="text-slate-500 text-sm mt-1 max-w-md mx-auto">Join right now to save your personal historical recommendation deck inside our persistent database.</p>
            <div class="mt-6">
                <a href="{{ route('register') }}" class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-xl shadow-md transition">
                    Sign Up & Try It Now
                </a>
            </div>
        </section>
    </main>

    <footer class="bg-white border-t border-slate-200 py-8 text-center text-xs text-slate-400">
        <p>&copy; {{ date('Y') }} AI Movie Picker Framework. Built with Laravel, Tailwind CDN, and Breeze.</p>
    </footer>

</body>
</html>