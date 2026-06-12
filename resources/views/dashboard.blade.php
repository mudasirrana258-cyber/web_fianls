<!DOCTYPE html>
<html lang="en" class="scroll-smooth" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinematic Matrix Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    <script>
        // High-fidelity script to safely synchronize theme variables before content renders
        (function() {
            const savedTheme = localStorage.getItem('matrix-theme');
            const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            
            if (savedTheme === 'dark' || (!savedTheme && systemPrefersDark)) {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <style>
        /* TAILWIND V4 COMPATIBLE THEME VARIABLE ROUTING MAPS */
        :root, [data-theme="light"] {
            --color-bg-main: #f8fafc; /* slate-50 */
            --color-bg-card: #ffffff; /* white */
            --color-bg-nested: #f1f5f9; /* slate-100 */
            --color-border-main: #e2e8f0; /* slate-200 */
            --color-text-title: #0f172a; /* slate-900 */
            --color-text-body: #334155; /* slate-700 */
            --color-text-muted: #64748b; /* slate-500 */
        }

        [data-theme="dark"], .dark {
            --color-bg-main: #020617; /* slate-950 */
            --color-bg-card: #0f172a; /* slate-900 */
            --color-bg-nested: #020617; /* slate-950 */
            --color-border-main: #1e293b; /* slate-800 */
            --color-text-title: #ffffff; /* white */
            --color-text-body: #cbd5e1; /* slate-300 */
            --color-text-muted: #64748b; /* slate-500 */
        }

        /* Core Global Layer Bindings */
        body {
            background-color: var(--color-bg-main);
            color: var(--color-text-body);
        }

        @keyframes marquee { 0% { transform: translateX(0%); } 100% { transform: translateX(-50%); } }
        .animate-marquee { display: flex; width: max-content; animation: marquee 35s linear infinite; }
        .animate-marquee:hover { animation-play-state: paused; }

        /* ADVANCED MORPHING CHROMATIC LOADER ANIMATIONS */
        @keyframes spinAround {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        @keyframes morphPulse {
            0%, 100% { border-radius: 50%; transform: scale(1) rotate(0deg); }
            50% { border-radius: 42% 58% 45% 55% / 45% 45% 55% 55%; transform: scale(1.05) rotate(180deg); }
        }
        
        .chromatic-spinner-container {
            position: relative;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ring-layer {
            position: absolute;
            inset: 0;
            border: 4px solid transparent;
            border-radius: 50%;
            mix-blend-mode: screen;
            animation: spinAround var(--duration) linear infinite;
        }
        .ring-layer-1 { border-top-color: #ef4444; border-right-color: #f97316; --duration: 2s; }
        .ring-layer-2 { border-bottom-color: #22c55e; border-left-color: #06b6d4; --duration: 2.5s; animation-direction: reverse; }
        .ring-layer-3 { border-top-color: #a855f7; border-left-color: #ec4899; --duration: 1.8s; opacity: 0.8; }
        .ring-layer-4 { border-color: rgba(255,255,255,0.9); border-style: dashed; --duration: 4s; animation: morphPulse 5s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen font-sans antialiased flex flex-col justify-between selection:bg-red-500 selection:text-white transition-colors duration-200">

    <header class="sticky top-0 z-40 border-b border-[var(--color-border-main)] shadow-xs backdrop-blur-md transition-colors duration-200" style="background-color: var(--color-bg-card);">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center max-w-7xl">
            <a href="/dashboard" class="text-sm font-black tracking-widest flex items-center gap-2.5 select-none uppercase" style="color: var(--color-text-title);">
                <svg class="w-5 h-5 text-red-500 animate-pulse" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 20.25h12m-12-3h12m-12-3h12m-12-3h12m-12-3h12M3 3.75h18M3 7.5h18M3 11.25h18M3 15h18M3 18.75h18"></path></svg>
                Cinematic Matrix
            </a>
            
            <div class="flex items-center gap-4 sm:gap-6">
                <button onclick="toggleThemeMode()" class="p-2 rounded-xl border transition-all确定 cursor-pointer text-[var(--color-text-body)] border-[var(--color-border-main)] hover:text-red-500" style="background-color: var(--color-bg-nested);" aria-label="Toggle Adaptive Theme">
                    <svg id="theme-sun" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m0 13.5V21M4.22 4.22l1.59 1.59m12.38 12.38l1.59 1.59M21 12h-2.25m-13.5 0H3m16.24-7.76l-1.59 1.59m-12.38 12.38l-1.59 1.59M12 7.5a4.5 4.5 0 110 9 4.5 4.5 0 010-9z"></path></svg>
                    <svg id="theme-moon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 12.83A9.75 9.75 0 0111.17 2.25 9.75 9.75 0 1021.75 12.83z"></path></svg>
                </button>

                <span class="text-[11px] font-bold uppercase tracking-wider hidden md:inline" style="color: var(--color-text-muted);">Welcome: {{ Auth::user()->name }}</span>
                
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button type="submit" class="text-[11px] font-black uppercase tracking-widest cursor-pointer transition-colors" style="color: var(--color-text-muted);">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-10 max-w-7xl flex-1">
        
        <div id="alert-box" class="hidden bg-gradient-to-r from-red-600 to-amber-600 text-white p-4 rounded-xl mb-8 flex items-center justify-between text-xs font-black uppercase tracking-wider shadow-md">
            <span id="alert-message">{{ session('success') }}</span>
            <button onclick="document.getElementById('alert-box').classList.add('hidden')" class="text-white/70 hover:text-white cursor-pointer ml-4 font-normal text-sm">✕</button>
        </div>
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    document.getElementById('alert-box').classList.remove('hidden');
                });
            </script>
        @endif

        <section class="border rounded-2xl p-6 shadow-xs relative overflow-hidden transition-colors duration-200" style="background-color: var(--color-bg-card); border-color: var(--color-border-main);">
            <div class="absolute top-0 right-0 w-96 h-96 bg-red-500/5 rounded-full blur-3xl pointer-events-none"></div>
            <div class="mb-6">
                <span class="text-[9px] font-black uppercase tracking-widest px-2.5 py-1 rounded-md border" style="background-color: var(--color-bg-nested); color: var(--color-text-body); border-color: var(--color-border-main);">Parametric Synthesis Engine</span>
                <h2 class="text-xl font-black tracking-tight mt-3" style="color: var(--color-text-title);">Discover Curated Media Layers</h2>
                <p class="text-xs mt-0.5" style="color: var(--color-text-muted);">Specify fine-tuned criteria restrictions below to query the deep matrix cluster models.</p>
            </div>

            <form action="{{ route('movies.generate') }}" method="POST" onsubmit="showLoadingOverlay()" class="space-y-6 relative z-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest mb-2" style="color: var(--color-text-muted);">Target Era / Release Timeline Constraint</label>
                        <input type="text" name="year_context" placeholder="e.g., 90s classics, recent hits, 2019..." class="w-full border rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:border-red-500 transition-all" style="background-color: var(--color-bg-nested); color: var(--color-text-title); border-color: var(--color-border-main);">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase tracking-widest mb-2" style="color: var(--color-text-muted);">Starring Cast / Director Network Profiles</label>
                        <input type="text" name="actor_context" placeholder="e.g., Leonardo DiCaprio, Christopher Nolan..." class="w-full border rounded-xl px-4 py-3 text-xs font-medium focus:outline-none focus:border-red-500 transition-all" style="background-color: var(--color-bg-nested); color: var(--color-text-title); border-color: var(--color-border-main);">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest mb-3" style="color: var(--color-text-muted);">Select Base Genre to Initiate 5-Batch Generation Loop</label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                        @foreach(['Action', 'Comedy', 'Horror', 'Sci-Fi', 'Romance', 'Thriller', 'Drama', 'Fantasy', 'Mystery', 'Animation'] as $genre)
                            <button type="submit" name="category" value="{{ $genre }}" class="group border px-4 py-3.5 rounded-xl text-left transition transform active:scale-98 cursor-pointer flex items-center justify-between shadow-xs bg-slate-50 dark:bg-slate-950 border-slate-200 dark:border-slate-800 hover:bg-slate-900 dark:hover:bg-white hover:border-slate-900 dark:hover:border-white">
                                <span class="text-xs font-black tracking-wide uppercase transition-colors text-slate-700 dark:text-slate-300 group-hover:text-white dark:group-hover:text-slate-950">{{ $genre }}</span>
                                <svg class="w-3 h-3 transition-all text-slate-400 dark:text-slate-600 group-hover:text-white dark:group-hover:text-slate-950 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path></svg>
                            </button>
                        @endforeach
                    </div>
                </div>
            </form>

            <div id="loading-overlay" class="hidden fixed inset-0 bg-slate-950/95 z-50 flex flex-col items-center justify-center">
                <div class="chromatic-spinner-container">
                    <div class="ring-layer ring-layer-1"></div>
                    <div class="ring-layer ring-layer-2"></div>
                    <div class="ring-layer ring-layer-3"></div>
                    <div class="ring-layer ring-layer-4"></div>
                </div>
                <h3 class="text-xs font-black text-white tracking-widest mt-8 uppercase animate-pulse">Querying OpenRouter Network Array</h3>
                <p class="text-slate-500 font-mono text-[10px] mt-1.5 uppercase">Parsing metadata records & syncing cross-origin media frames</p>
            </div>
        </section>

        <section class="mb-16">
            <div class="border rounded-xl p-4 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between shadow-sm transition-colors duration-200" style="background-color: var(--color-bg-card); border-color: var(--color-border-main);">
                <div class="relative w-full md:w-72">
                    <input type="text" id="search-box" oninput="runInterfaceFilter()" placeholder="Filter collections instantly..." class="w-full border rounded-lg pl-4 pr-4 py-2 text-xs font-medium focus:outline-none focus:border-slate-400 dark:focus:border-slate-700 transition-all" style="background-color: var(--color-bg-nested); color: var(--color-text-title); border-color: var(--color-border-main);">
                </div>

                <div class="flex items-center gap-1 p-1 rounded-lg border w-full md:w-auto border-slate-200 dark:border-slate-800 bg-slate-100 dark:bg-slate-950">
                    <button onclick="switchViewTab('ALL')" id="tab-ALL" class="tab-btn px-4 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-md transition-all cursor-pointer bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-xs">All Indices</button>
                    <button onclick="switchViewTab('FAVORITES')" id="tab-FAVORITES" class="tab-btn px-4 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-md transition-all cursor-pointer text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">Favorites</button>
                    <button onclick="switchViewTab('WATCHLIST')" id="tab-WATCHLIST" class="tab-btn px-4 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-md transition-all cursor-pointer text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white">Watch Later</button>
                </div>
            </div>

            <div class="flex items-center justify-between pb-3 mb-6 border-b border-[var(--color-border-main)]">
                <h2 class="text-[10px] font-black tracking-widest uppercase" style="color: var(--color-text-muted);">Verified Storage Files</h2>
                <span id="results-badge" class="border font-mono text-[10px] font-bold px-2.5 py-0.5 rounded" style="background-color: var(--color-bg-card); color: var(--color-text-body); border-color: var(--color-border-main);">
                    Total Assets: {{ $savedMovies->count() }}
                </span>
            </div>

            <div id="cinema-grid" class="grid grid-cols-1 md:grid-cols-2 gap-6 {{ $savedMovies->isEmpty() ? 'hidden' : '' }}">
                @foreach($savedMovies as $movie)
                    <div class="movie-element border rounded-2xl overflow-hidden flex flex-col sm:flex-row shadow-xs hover:border-slate-400 dark:hover:border-slate-600 transition-all group cursor-pointer"
                         style="background-color: var(--color-bg-card); border-color: var(--color-border-main);"
                         data-id="{{ $movie->id }}"
                         data-title="{{ strtolower($movie->title) }}"
                         data-actors="{{ strtolower($movie->actors) }}"
                         data-desc="{{ strtolower($movie->description) }}"
                         data-category="{{ $movie->category }}"
                         data-favorite="{{ $movie->is_favorite ? 'true' : 'false' }}"
                         data-watchlist="{{ $movie->watch_later ? 'true' : 'false' }}"
                         onclick="revealCinemaModal({{ json_encode($movie) }}, this)">
                        
                        <div class="sm:w-36 h-56 sm:h-auto relative shrink-0 overflow-hidden bg-slate-200 dark:bg-slate-950">
                            <img src="{{ $movie->poster_url }}" class="w-full h-full object-cover group-hover:scale-102 transition-transform duration-500" loading="lazy">
                            <span class="absolute top-2 left-2 border text-[8px] font-black tracking-widest px-2 py-0.5 rounded uppercase bg-white/90 dark:bg-slate-950/90 text-slate-900 dark:text-white border-slate-200 dark:border-slate-800">{{ $movie->category }}</span>
                        </div>

                        <div class="p-5 flex flex-col justify-between flex-1 space-y-4">
                            <div class="space-y-1">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-black text-sm tracking-tight max-w-[190px] truncate group-hover:text-red-500 transition-colors" style="color: var(--color-text-title);">{{ $movie->title }}</h3>
                                    <span class="text-[10px] font-mono font-bold px-1.5 py-0.5 rounded border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 text-amber-600 dark:text-amber-500">★ {{ $movie->rating }}</span>
                                </div>
                                <p class="text-[9px] font-mono font-bold tracking-wider" style="color: var(--color-text-muted);">Timeline Index: {{ $movie->year }}</p>
                                
                                <p class="text-[8px] font-black uppercase tracking-wider border rounded-md px-2 py-0.5 inline-block mt-1 border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 text-slate-500 dark:text-slate-400" id="share-badge-{{ $movie->id }}">
                                    📢 Share {{ $movie->share_count }} Times
                                </p>
                                
                                <p class="text-xs pt-1 line-clamp-2 leading-relaxed" style="color: var(--color-text-body);">{{ $movie->description }}</p>
                            </div>

                            <div class="pt-3 border-t flex items-center justify-between text-[11px] border-slate-100 dark:border-slate-800" onclick="event.stopPropagation()">
                                <div class="flex items-center gap-1.5">
                                    <button onclick="executePlaylistToggle('favorite', {{ $movie->id }}, this, true)" 
                                            class="fav-indicator-btn border px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider transition-all cursor-pointer {{ $movie->is_favorite ? 'bg-red-50 dark:bg-red-950 text-red-600 dark:text-red-400 border-red-200 dark:border-red-900' : 'bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                                        {{ $movie->is_favorite ? 'Favorited' : 'Favorite' }}
                                    </button>

                                    <button onclick="executePlaylistToggle('watchlist', {{ $movie->id }}, this, true)" 
                                            class="watch-indicator-btn border px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider transition-all cursor-pointer {{ $movie->watch_later ? 'bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-950 border-slate-800 dark:white' : 'bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white' }}">
                                        {{ $movie->watch_later ? 'Queued' : 'Watch Later' }}
                                    </button>
                                </div>

                                <div class="flex items-center gap-1">
                                    <button onclick="shareMovieAssets({{ json_encode($movie) }})" class="border rounded-md px-2 py-1 font-bold transition cursor-pointer text-[10px] tracking-wider uppercase border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                                        Share
                                    </button>
                                    <button onclick="purgeMovieFromDatabase({{ $movie->id }}, this)" class="border rounded-md px-2 py-1 font-black transition cursor-pointer text-[10px] tracking-wider uppercase bg-red-500/10 hover:bg-red-600 hover:text-white border-red-500/20 text-red-500">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div id="empty-search-fallback" class="{{ $savedMovies->isEmpty() ? '' : 'hidden' }} text-center py-24 border border-dashed rounded-2xl p-8 shadow-inner" style="background-color: var(--color-bg-card); border-color: var(--color-border-main);">
                <p class="text-xs font-black uppercase tracking-widest" style="color: var(--color-text-muted);">Library cluster currently unallocated</p>
            </div>
        </section>
    </main>

    <div id="movie-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 dark:bg-slate-950/80 backdrop-blur-sm opacity-0 transition-opacity duration-200" onclick="hideCinemaModal()">
        <div class="rounded-3xl max-w-3xl w-full overflow-hidden shadow-2xl border transform scale-98 transition-all duration-200 flex flex-col md:flex-row" 
             style="background-color: var(--color-bg-card); border-color: var(--color-border-main);">
            
            <div class="md:w-64 relative h-80 md:h-auto shrink-0 border-b md:border-b-0 md:border-r border-[var(--color-border-main)]" style="background-color: var(--color-bg-nested);">
                <img id="modal-img" src="" class="w-full h-full object-cover">
            </div>
            
            <div class="p-8 flex flex-col justify-between flex-1 relative space-y-6">
                <button onclick="hideCinemaModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full border flex items-center justify-center transition-all cursor-pointer font-bold text-sm text-slate-400 dark:text-slate-500 hover:text-slate-900 dark:hover:text-white" style="background-color: var(--color-bg-nested); border-color: var(--color-border-main);">✕</button>
                
                <div class="space-y-5">
                    <div>
                        <span id="modal-spotlight-badge" class="hidden text-[8px] font-black tracking-widest px-2.5 py-1 rounded-md uppercase mb-2 bg-amber-100 dark:bg-amber-950/80 text-amber-800 dark:text-amber-400 border border-amber-200 dark:border-amber-900 animate-bounce">🎲 Random Spotlight Selection</span>
                        <h2 id="modal-title" class="text-2xl md:text-3xl font-black tracking-tight leading-tight uppercase font-sans" style="color: var(--color-text-title);"></h2>
                        
                        <p id="modal-meta" class="text-[10px] md:text-xs font-mono font-black uppercase tracking-widest mt-2" style="color: var(--color-text-muted);"></p>
                    </div>
                    
                    <div class="space-y-1.5">
                        <span class="text-[9px] md:text-[10px] font-black uppercase tracking-widest block" style="color: var(--color-text-muted);">Plot Summary Synopsis</span>
                        <p id="modal-desc" class="text-sm leading-relaxed font-medium" style="color: var(--color-text-body);"></p>
                    </div>
                    
                    <div class="space-y-1.5 pt-4 border-t border-[var(--color-border-main)]">
                        <span class="text-[9px] md:text-[10px] font-black uppercase tracking-widest block" style="color: var(--color-text-muted);">Starring Cast Network</span>
                        <p id="modal-actors" class="text-sm font-bold tracking-normal" style="color: var(--color-text-title);"></p>
                    </div>
                </div>

                <div class="pt-5 border-t flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-[var(--color-border-main)]">
                    <div class="flex items-center gap-2">
                        <button id="modal-fav-btn" class="border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs"></button>
                        <button id="modal-watch-btn" class="border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs"></button>
                    </div>
                    
                    <div class="flex items-center gap-2 justify-end">
                        <button id="modal-share-btn" class="bg-red-600 hover:bg-red-700 text-white font-black text-xs tracking-wider uppercase px-5 py-2 rounded-xl transition-all cursor-pointer shadow-xs">Share </button>
                        <button id="modal-delete-btn" class="bg-gradient-to-r from-red-600 to-rose-700 hover:from-red-700 hover:to-rose-800 text-white font-black text-xs tracking-wider uppercase px-4 py-2 rounded-xl transition-all cursor-pointer shadow-xs">Delete</button>
                        <button onclick="hideCinemaModal()" class="font-bold text-xs tracking-wider uppercase px-4 py-2 rounded-xl transition-all cursor-pointer bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300">Dismiss</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="marquee-section-wrapper" class="{{ $savedMovies->isEmpty() ? 'hidden' : '' }}">
        @if(!$savedMovies->isEmpty())
            <section class="border-t border-b py-4 overflow-hidden relative select-none shadow-inner transition-colors duration-200 bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800">
                <div id="marquee-container-track" class="animate-marquee gap-6">
                    @foreach($savedMovies->take(10) as $movie)
                        <div class="marquee-item flex items-center gap-3 border pl-2 pr-4 py-1 rounded-xl shrink-0 cursor-pointer bg-slate-50 dark:bg-slate-950 border-slate-200 dark:border-slate-800" data-marquee-id="{{ $movie->id }}" onclick="revealCinemaModal({{ json_encode($movie) }}, document.querySelector('[data-id=\'{{ $movie->id }}\']'))">
                            <img src="{{ $movie->poster_url }}" class="w-6 h-9 object-cover rounded shadow-xs">
                            <div>
                                <p class="text-xs font-black max-w-[120px] truncate tracking-tight text-slate-900 dark:text-white">{{ $movie->title }}</p>
                                <p class="text-[8px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500">{{ $movie->category }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <footer class="py-6 text-center text-[9px] font-black uppercase tracking-widest transition-colors duration-200 bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-slate-900 text-slate-400 dark:text-slate-600">
        <p>&copy; {{ date('Y') }} AI Movie Picker Matrix. Curated Interface Portal Array Node.</p>
    </footer>

    <script>
        let currentActiveTab = 'ALL';
        let currentSelectedCardDomReference = null;

        function updateToggleIconDisplay(currentTheme) {
            const sunIcon = document.getElementById('theme-sun');
            const moonIcon = document.getElementById('theme-moon');
            if (!sunIcon || !moonIcon) return;

            if (currentTheme === 'dark') {
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }
        }

        function toggleThemeMode() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const targetTheme = (currentTheme === 'dark') ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', targetTheme);
            localStorage.setItem('matrix-theme', targetTheme);
            
            if(targetTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            
            updateToggleIconDisplay(targetTheme);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const runtimeActiveTheme = document.documentElement.getAttribute('data-theme') || 'light';
            updateToggleIconDisplay(runtimeActiveTheme);
        });

        function showLoadingOverlay() {
            document.getElementById('loading-overlay').classList.remove('hidden');
        }

        // DATABASE DELETION ENGINE (AJAX)
        function purgeMovieFromDatabase(movieId, triggeringElement) {
            if (!confirm("Are you certain you want to permanently purge this movie record from the cluster database? This action is irreversible.")) {
                return;
            }

            fetch(`/movies/${movieId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // 1. Locate the specific grid entry item card element
                    const inlineCardElement = document.querySelector(`.movie-element[data-id='${movieId}']`);
                    if (inlineCardElement) {
                        inlineCardElement.style.transition = "all 0.3s cubic-bezier(0.4, 0, 0.2, 1)";
                        inlineCardElement.style.opacity = "0";
                        inlineCardElement.style.transform = "scale(0.9) translateY(10px)";
                        setTimeout(() => {
                            inlineCardElement.remove();
                            runInterfaceFilter();
                            verifyGlobalGridEmptyState();
                        }, 300);
                    }

                    // 2. Remove from horizontal runner track if present
                    const marqueeElement = document.querySelector(`[data-marquee-id='${movieId}']`);
                    if (marqueeElement) marqueeElement.remove();

                    // 3. Render contextual success alert banner notice
                    const alertBox = document.getElementById('alert-box');
                    const alertMsg = document.getElementById('alert-message');
                    if (alertBox && alertMsg) {
                        alertMsg.textContent = data.message;
                        alertBox.classList.remove('hidden');
                    }

                    // 4. Close popup view container safety check
                    hideCinemaModal();
                }
            })
            .catch(err => {
                console.error("Purge failure pipeline error:", err);
                alert("An unexpected exception occurred during database file unallocation execution sequence.");
            });
        }

        function verifyGlobalGridEmptyState() {
            const totalRemainingCards = document.querySelectorAll('.movie-element');
            if (totalRemainingCards.length === 0) {
                const layoutGrid = document.getElementById('cinema-grid');
                const emptyNotice = document.getElementById('empty-search-fallback');
                const marqueeWrapper = document.getElementById('marquee-section-wrapper');
                
                if (layoutGrid) layoutGrid.classList.add('hidden');
                if (marqueeWrapper) marqueeWrapper.classList.add('hidden');
                if (emptyNotice) {
                    emptyNotice.className = "text-center py-24 border border-dashed rounded-2xl p-8 shadow-inner";
                    emptyNotice.classList.remove('hidden');
                    emptyNotice.querySelector('p').textContent = "Library cluster currently unallocated";
                }
            }
        }

        function executePlaylistToggle(type, id, buttonElement, isTriggeredFromInlineCard = true) {
            const targetedEndpointUrl = `/movies/${id}/toggle-${type}`;
            
            fetch(targetedEndpointUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if(response.ok) {
                    const coreCardElement = isTriggeredFromInlineCard ? buttonElement.closest('.movie-element') : currentSelectedCardDomReference;
                    if(!coreCardElement) return;

                    if(type === 'favorite') {
                        const isNowFavorite = coreCardElement.getAttribute('data-favorite') !== 'true';
                        coreCardElement.setAttribute('data-favorite', isNowFavorite ? 'true' : 'false');
                        
                        const inlineCardFavBtn = coreCardElement.querySelector('.fav-indicator-btn');
                        if(inlineCardFavBtn) {
                            inlineCardFavBtn.className = isNowFavorite 
                                ? "fav-indicator-btn border px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider transition-all cursor-pointer bg-red-50 dark:bg-red-950 text-red-600 dark:text-red-400 border-red-200 dark:border-red-900"
                                : "fav-indicator-btn border px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider transition-all cursor-pointer bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white";
                            inlineCardFavBtn.textContent = isNowFavorite ? 'Favorited' : 'Favorite';
                        }

                        const modalFavBtn = document.getElementById('modal-fav-btn');
                        if(modalFavBtn && !isTriggeredFromInlineCard) {
                            modalFavBtn.className = isNowFavorite
                                ? "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-red-50 dark:bg-red-950 text-red-600 dark:text-red-400 border-red-200 dark:border-red-900"
                                : "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white";
                            modalFavBtn.textContent = isNowFavorite ? '❤️ Favorited' : '🖤 Add Favorite';
                        }
                    } else {
                        const isNowWatchlist = coreCardElement.getAttribute('data-watchlist') !== 'true';
                        coreCardElement.setAttribute('data-watchlist', isNowWatchlist ? 'true' : 'false');
                        
                        const inlineCardWatchBtn = coreCardElement.querySelector('.watch-indicator-btn');
                        if(inlineCardWatchBtn) {
                            inlineCardWatchBtn.className = isNowWatchlist 
                                ? "watch-indicator-btn border px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider transition-all cursor-pointer bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-950 border-slate-800 dark:white"
                                : "watch-indicator-btn border px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-wider transition-all cursor-pointer bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white";
                            inlineCardWatchBtn.textContent = isNowWatchlist ? 'Queued' : 'Watch Later';
                        }

                        const modalWatchBtn = document.getElementById('modal-watch-btn');
                        if(modalWatchBtn && !isTriggeredFromInlineCard) {
                            modalWatchBtn.className = isNowWatchlist
                                ? "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-950 border-slate-800 dark:white"
                                : "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white";
                            modalWatchBtn.textContent = isNowWatchlist ? '⏳ Queued' : '⏰ Watch Later';
                        }
                    }
                    runInterfaceFilter();
                }
            })
            .catch(err => console.error("Pipeline API error:", err));
        }

        function runInterfaceFilter() {
            const searchVal = document.getElementById('search-box').value.toLowerCase().trim();
            const elements = document.querySelectorAll('.movie-element');
            let matchedCounter = 0;

            elements.forEach(el => {
                const title = el.getAttribute('data-title');
                const actors = el.getAttribute('data-actors');
                const desc = el.getAttribute('data-desc');
                const isFav = el.getAttribute('data-favorite') === 'true';
                const isWatch = el.getAttribute('data-watchlist') === 'true';

                const matchesSearch = !searchVal || title.includes(searchVal) || actors.includes(searchVal) || desc.includes(searchVal);
                
                let matchesTab = false;
                if (currentActiveTab === 'ALL') matchesTab = true;
                else if (currentActiveTab === 'FAVORITES') matchesTab = isFav;
                else if (currentActiveTab === 'WATCHLIST') matchesTab = isWatch;

                if (matchesSearch && matchesTab) {
                    el.classList.remove('hidden');
                    matchedCounter++;
                } else {
                    el.classList.add('hidden');
                }
            });

            const fallbackNotice = document.getElementById('empty-search-fallback');
            const resultsBadge = document.getElementById('results-badge');
            
            if (resultsBadge) resultsBadge.textContent = `Total Assets: ${matchedCounter}`;
            
            if (elements.length > 0) {
                if (matchedCounter === 0) {
                    fallbackNotice.classList.remove('hidden');
                    fallbackNotice.querySelector('p').textContent = "No local metadata keys match your active filtration query parameters";
                    fallbackNotice.className = "text-center py-16 border rounded-2xl p-8 bg-white dark:bg-slate-900 border-slate-200 dark:border-slate-800";
                } else {
                    fallbackNotice.classList.add('hidden');
                }
            }
        }

        function switchViewTab(tabTarget) {
            currentActiveTab = tabTarget;
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.className = "tab-btn px-4 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-md transition-all cursor-pointer text-slate-400 dark:text-slate-500 hover:text-slate-900 dark:hover:text-white";
            });

            const activeBtn = document.getElementById(`tab-${tabTarget}`);
            activeBtn.className = "tab-btn px-4 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-md transition-all cursor-pointer bg-white dark:bg-slate-800 text-slate-900 dark:text-white shadow-xs";
            runInterfaceFilter();
        }

        function shareMovieAssets(movie) {
            const publicShareUrl = `${window.location.origin}/shared-movie/${movie.id}`;
            const shareTitle = `🎬 Recommended: "${movie.title}"`;
            const shareText = `Explore this comprehensive plot breakdown summary directly inside the interactive picker platform:`;

            fetch(`/movies/${movie.id}/increment-share`, { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } 
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const badge = document.getElementById(`share-badge-${movie.id}`);
                    if (badge) badge.textContent = `📢 Distributed ${data.new_share_count} Times`;
                }
            });

            if (navigator.share) {
                navigator.share({ title: shareTitle, text: shareText, url: publicShareUrl }).catch(() => {});
            } else {
                navigator.clipboard.writeText(`${shareTitle}\n${shareText}\n${publicShareUrl}`);
                alert('Premium rich preview layout string copied to target system clipboard!');
            }
        }

        function revealCinemaModal(movie, cardDomReference, isSpotlightEvent = false) {
            currentSelectedCardDomReference = cardDomReference;
            const modal = document.getElementById('movie-modal');
            const spotlightBadge = document.getElementById('modal-spotlight-badge');
            
            const isFav = cardDomReference ? (cardDomReference.getAttribute('data-favorite') === 'true') : movie.is_favorite;
            const isWatch = cardDomReference ? (cardDomReference.getAttribute('data-watchlist') === 'true') : movie.watch_later;

            if (isSpotlightEvent) {
                spotlightBadge.classList.remove('hidden');
            } else {
                spotlightBadge.classList.add('hidden');
            }

            document.getElementById('modal-title').textContent = movie.title;
            document.getElementById('modal-img').src = movie.poster_url;
            document.getElementById('modal-meta').textContent = `Genre: ${movie.category} | Rating: ★ ${movie.rating} | Released: ${movie.year}`;
            document.getElementById('modal-desc').textContent = movie.description;
            document.getElementById('modal-actors').textContent = movie.actors;

            const modalFavBtn = document.getElementById('modal-fav-btn');
            modalFavBtn.className = isFav
                ? "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-red-50 dark:bg-red-950 text-red-600 dark:text-red-400 border-red-200 dark:border-red-900"
                : "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white";
            modalFavBtn.textContent = isFav ? '❤️' : '🖤 Add';
            modalFavBtn.onclick = () => executePlaylistToggle('favorite', movie.id, modalFavBtn, false);

            const modalWatchBtn = document.getElementById('modal-watch-btn');
            modalWatchBtn.className = isWatch
                ? "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-slate-900 dark:bg-slate-100 text-white dark:text-slate-950 border-slate-800 dark:white"
                : "border px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition-all cursor-pointer shadow-xs bg-white dark:bg-slate-950 text-slate-500 dark:text-slate-400 border-slate-200 dark:border-slate-800 hover:text-slate-900 dark:hover:text-white";
            modalWatchBtn.textContent = isWatch ? '⏳ Queued' : '⏰ Later';
            modalWatchBtn.onclick = () => executePlaylistToggle('watchlist', movie.id, modalWatchBtn, false);

            document.getElementById('modal-share-btn').onclick = () => shareMovieAssets(movie);
            
            // Assign target parameter ID mapping properties directly onto the modal's purge button link callback
            document.getElementById('modal-delete-btn').onclick = () => purgeMovieFromDatabase(movie.id, cardDomReference);

            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-98');
            }, 10);
            document.body.style.overflow = 'hidden';
        }

        function hideCinemaModal() {
            const modal = document.getElementById('movie-modal');
            if (modal.classList.contains('hidden')) return;
            modal.classList.add('opacity-0');
            modal.querySelector('div').classList.add('scale-98');
            setTimeout(() => { modal.classList.add('hidden'); document.body.style.overflow = ''; }, 200);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const allMovieCards = document.querySelectorAll('.movie-element');
            if (allMovieCards.length > 0) {
                const randomSelectionIndex = Math.floor(Math.random() * allMovieCards.length);
                const chosenTargetCard = allMovieCards[randomSelectionIndex];
                const targetMovieId = chosenTargetCard.getAttribute('data-id');
                
                const targetMoviePayload = {
                    id: targetMovieId,
                    title: chosenTargetCard.querySelector('h3').textContent,
                    poster_url: chosenTargetCard.querySelector('img').src,
                    category: chosenTargetCard.getAttribute('data-category'),
                    rating: chosenTargetCard.querySelector('.text-amber-600').textContent.replace('★ ', ''),
                    year: '',
                    description: chosenTargetCard.getAttribute('data-desc'),
                    actors: chosenTargetCard.getAttribute('data-actors'),
                    is_favorite: chosenTargetCard.getAttribute('data-favorite') === 'true',
                    watch_later: chosenTargetCard.getAttribute('data-watchlist') === 'true'
                };

                const yearMetaString = chosenTargetCard.querySelector('p[style*="var(--color-text-muted)"]').textContent.replace('Timeline Index: ', '');
                targetMoviePayload.year = yearMetaString;

                setTimeout(() => {
                    revealCinemaModal(targetMoviePayload, chosenTargetCard, true);
                }, 400);
            }
        });

        document.addEventListener('keydown', e => { if (e.key === 'Escape') hideCinemaModal(); });
    </script>
</body>
</html>