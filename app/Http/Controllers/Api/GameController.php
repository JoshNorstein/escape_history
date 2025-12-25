<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function latest(Request $request)
    {
        $game = Game::with(['room.city', 'players'])->orderByDesc('created_at')->first();
        if (! $game) {
            return response()->json(null, 204);
        }
        $game->avg_score = $game->players->avg('pivot.score');
        return response()->json($game);
    }
}
