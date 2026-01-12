<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Show all games with filtering options.
     */
    public function index(Request $request)
    {
        $query = Game::query();

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        // Filter by genre
        if ($request->has('genre') && $request->get('genre') !== '') {
            $query->byGenre($request->get('genre'));
        }

        // Filter by platform
        if ($request->has('platform') && $request->get('platform') !== '') {
            $query->byPlatform($request->get('platform'));
        }

        // Filter by year
        if ($request->has('year') && $request->get('year') !== '') {
            $query->byYear($request->get('year'));
        }

        $games = $query->paginate(12);
        $genres = Game::distinct('genre')->pluck('genre');
        $platforms = Game::distinct('platform')->pluck('platform');

        return view('games.index', compact('games', 'genres', 'platforms'));
    }

    /**
     * Show a single game with its reviews.
     */
    public function show(Game $game)
    {
        $game->load('reviews.user');
        return view('games.show', compact('game'));
    }

    /**
     * Show featured games.
     */
    public function featured()
    {
        $games = Game::featured()->paginate(12);
        return view('games.featured', compact('games'));
    }

    /**
     * Show games by genre.
     */
    public function byGenre($genre)
    {
        $games = Game::byGenre($genre)->paginate(12);
        return view('games.by-genre', compact('games', 'genre'));
    }

    /**
     * Show games by platform.
     */
    public function byPlatform($platform)
    {
        $games = Game::byPlatform($platform)->paginate(12);
        return view('games.by-platform', compact('games', 'platform'));
    }
}
