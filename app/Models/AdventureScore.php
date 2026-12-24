<?php

namespace App\Models;

use Database\Factories\AdventureScoreFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
