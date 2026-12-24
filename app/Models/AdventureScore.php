<?php

namespace App\Models;

use Database\Factories\AdventureScoreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

/**
 * A finished adventure journey: its score and how far the player travelled.
 */
#[Fillable(['user_id', 'score', 'places', 'explored'])]
class AdventureScore extends Model
{
    /** @use HasFactory<AdventureScoreFactory> */
    use HasFactory;

    /** The leaderboard tab that lists adventure journeys. */
    public const TAB = 'adventure';

    /** Session key holding a guest's best unsaved journey. */
    public const PENDING_KEY = 'pending_adventure';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Save the best journey a guest finished before signing in.
     */
    public static function claimPending(User $user): bool
    {
        $pending = session()->pull(self::PENDING_KEY);
        if (! is_array($pending)) {
            return false;
        }

        $user->adventureScores()->create(Arr::only($pending, ['score', 'places', 'explored']));

        return true;
    }
}
