<?php

namespace App\Http\Controllers;

use App\Models\AdventureScore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdventureScoreController extends Controller
{
    /**
     * Record a finished journey and return the player's rank among every
     * player's best journey. A guest's best journey is held in the session
     * until they register or log in.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'score' => ['required', 'integer', 'min:1', 'max:10000000'],
            'places' => ['required', 'integer', 'min:1', 'max:10000'],
            'explored' => ['required', 'integer', 'min:0', 'lte:score'],
        ]);

        $user = $request->user();
        if (! $user) {
            $pending = $request->session()->get(AdventureScore::PENDING_KEY);
            if (! is_array($pending) || $data['score'] > $pending['score']) {
                $request->session()->put(AdventureScore::PENDING_KEY, $data);
            }

            return response()->json(['saved' => false], 202);
        }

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
