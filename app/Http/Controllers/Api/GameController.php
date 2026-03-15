<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Game;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $query = Game::with('selection');

        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }
        if ($request->filled('game_category_id')) {
            $query->where('game_category_id', $request->game_category_id);
        }

        return response()->json([
            'success' => true,
            'data' => $query->get()
        ]);
    }

    public function show(Game $game)
    {
        $game->load([
            'selection'
        ]);

        return response()->json([
            'success' => true,
            'data'    => $game
        ]);
    }

}
