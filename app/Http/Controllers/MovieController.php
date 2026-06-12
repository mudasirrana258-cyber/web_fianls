<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Models\Movie;
use Exception;

class MovieController extends Controller
{
    public function index()
    {
        $savedMovies = Movie::where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('dashboard', compact('savedMovies'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'year_context' => 'nullable|string|max:50',
            'actor_context' => 'nullable|string|max:100',
        ]);

        $category = $request->input('category');
        $yearContext = $request->input('year_context') ?? 'Any era';
        $actorContext = $request->input('actor_context') ?? 'Any actors';
        
        $moviesArray = [];
        $openRouterKey = env('OPENROUTER_API_KEY');
        $omdbKey = env('OMDB_API_KEY', '1e103d09');

        // 1. Attempt AI Generation
        if (!empty($openRouterKey)) {
            try {
                $aiResponse = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $openRouterKey,
                    'Content-Type' => 'application/json',
                ])->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => 'meta-llama/llama-3-8b-instruct:free',
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => "Return 5 movie titles for: {$category}, Year: {$yearContext}, Actors: {$actorContext}. Schema: {\"movies\": [\"Title 1\", ...]}"],
                        ['role' => 'user', 'content' => "Provide 5 custom selections."]
                    ]
                ]);

                if ($aiResponse->successful()) {
                    $jsonContent = json_decode($aiResponse->json('choices.0.message.content'), true);
                    $moviesArray = $jsonContent['movies'] ?? [];
                }
            } catch (Exception $e) {}
        }

        // 2. Fallback to JSON file if AI failed or empty
        if (empty($moviesArray)) {
            $path = database_path('data/movies.json');
            if (File::exists($path)) {
                $data = json_decode(File::get($path), true);
                $fullList = $data[$category] ?? ['Inception', 'The Matrix', 'Interstellar', 'Gladiator', 'The Dark Knight'];
                // Select 5 random items
                $moviesArray = array_rand(array_flip($fullList), min(5, count($fullList)));
            }
        }

        // 3. Hydrate data and Save
        foreach ($moviesArray as $rawTitle) {
            $this->hydrateAndSave($rawTitle, $category, $omdbKey);
        }

        return redirect()->route('dashboard')->with('success', 'Recommendations generated!');
    }

    private function hydrateAndSave($title, $category, $apiKey)
    {
        $movieData = [
            'user_id' => Auth::id(),
            'title' => $title,
            'category' => $category,
            'poster_url' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=500',
            'description' => 'Plot details pending.',
            'year' => 'N/A',
            'rating' => 'N/A',
            'actors' => 'Unknown',
        ];

        try {
            $response = Http::get("http://www.omdbapi.com/", ['t' => trim($title), 'apikey' => $apiKey]);
            if ($response->successful() && $response->json('Response') === 'True') {
                $data = $response->json();
                $movieData['description'] = $data['Plot'] ?? $movieData['description'];
                $movieData['year'] = $data['Year'] ?? $movieData['year'];
                $movieData['rating'] = $data['imdbRating'] ?? $movieData['rating'];
                $movieData['actors'] = $data['Actors'] ?? $movieData['actors'];
                if (!empty($data['Poster']) && $data['Poster'] !== 'N/A') $movieData['poster_url'] = $data['Poster'];
            }
        } catch (Exception $e) {}

        Movie::create($movieData);
    }

    public function toggleFavorite(Movie $movie) { /* Existing logic */ }
    public function toggleWatchlist(Movie $movie) { /* Existing logic */ }
    public function incrementShare(Movie $movie) { /* Existing logic */ }
    public function showShared($id) { /* Existing logic */ }
}