<?php

namespace App\Http\Controllers;

use App\Models\AdventureScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdventureScoreController extends Controller
{
    /**
     * Record a finished journey for a signed-in player and return their rank
     * among every player's best journey.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'score' => ['required', 'integer', 'min:1', 'max:10000000'],
            'places' => ['required', 'integer', 'min:1', 'max:10000'],
            'explored' => ['required', 'integer', 'min:0', 'lte:score'],
        ]);

        $user = $request->user();
        $user->adventureScores()->create($data);

        $best = (int) $user->adventureScores()->max('score');
        $rank = AdventureScore::query()
            ->selectRaw('user_id, MAX(score) as best')
            ->groupBy('user_id')
            ->havingRaw('MAX(score) > ?', [$best])
            ->get()
            ->count() + 1;

        return response()->json(['saved' => true, 'rank' => $rank, 'best' => $best], 201);
    }
}
