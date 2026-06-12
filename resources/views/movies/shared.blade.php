<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta property="og:type" content="video.movie" />
    <meta property="og:title" content="🎬 Curated Choice: {{ $movie->title }} ({{ $movie->year }})" />
    <meta property="og:description" content="🍿 Rating: ⭐️ {{ $movie->rating }}/10 | Genre: {{ $movie->category }} | Starring: {{ $movie->actors }} | {{ Str::limit($movie->description, 130) }}" />
    <meta property="og:image" content="{{ $movie->poster_url }}" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:site_name" content="AI Movie Picker Matrix" />

    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />

    <title>{{ $movie->title }} - AI Movie Picker Network</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col justify-center items-center p-4 antialiased">

    <div class="bg-white border border-slate-200 rounded-3xl max-w-sm w-full overflow-hidden shadow-xl transition-all">
        <div class="h-80 bg-slate-200 relative">
            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
            <span class="absolute top-4 left-4 bg-red-600 text-white text-[9px] font-black tracking-widest px-3 py-1 rounded-full uppercase shadow-xs">
                {{ $movie->category }}
            </span>
        </div>
        <div class="p-6 space-y-5">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <h1 class="text-lg font-black text-slate-950 tracking-tight leading-tight">{{ $movie->title }}</h1>
                    <span class="bg-amber-50 text-amber-700 text-[11px] font-mono font-black px-2 py-0.5 rounded border border-amber-200 shrink-0">⭐️ {{ $movie->rating }}</span>
                </div>
                <p class="text-[10px] font-mono text-slate-400 mt-1">Released Timeline: {{ $movie->year }}</p>
            </div>
            
            <p class="text-slate-600 text-xs leading-relaxed line-clamp-4">{{ $movie->description }}</p>
            
            <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-400 truncate">
                <span class="text-slate-800 font-bold">Cast Network:</span> {{ $movie->actors }}
            </div>

            <div class="grid grid-cols-2 gap-2 pt-2">
                <a href="/dashboard" class="flex items-center justify-center gap-1 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-bold py-2.5 rounded-xl transition-all text-center">
                    ❤️ Add Favorite
                </a>
                <a href="/dashboard" class="flex items-center justify-center gap-1 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-[11px] font-bold py-2.5 rounded-xl transition-all text-center">
                    ⏳ Watch Later
                </a>
            </div>
            
            <a href="/" class="block text-center bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-3 rounded-xl shadow-xs transition-colors tracking-wide uppercase">
                🚀 Create My Own Movie List
            </a>
        </div>
    </div>

</body>
</html>