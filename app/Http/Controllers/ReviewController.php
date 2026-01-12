<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Store a review for a game.
     */
    public function store(Request $request, Game $game)
    {
        $validated = $request->validate([
            'rating' => 'required|numeric|min:1|max:10',
            'comment' => 'nullable|string|max:1000',
        ]);

        Review::create([
            'game_id' => $game->id,
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        // Update game's average rating
        $averageRating = $game->reviews()->avg('rating');
        $game->update([
            'rating' => $averageRating,
            'reviews_count' => $game->reviews()->count(),
        ]);

        return back()->with('success', 'Avis ajouté avec succès!');
    }

    /**
     * Delete a review.
     */
    public function destroy(Review $review)
    {
        $game = $review->game;
        
        $this->authorize('delete', $review);
        
        $review->delete();

        // Update game's average rating
        $averageRating = $game->reviews()->avg('rating');
        $game->update([
            'rating' => $averageRating,
            'reviews_count' => $game->reviews()->count(),
        ]);

        return back()->with('success', 'Avis supprimé avec succès!');
    }
}
