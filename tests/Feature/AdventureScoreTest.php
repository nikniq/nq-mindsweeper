<?php

namespace Tests\Feature;

use App\Models\AdventureScore;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdventureScoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_signed_in_player_saves_a_journey_and_gets_their_rank(): void
    {
        AdventureScore::factory()->create(['score' => 900]);
        AdventureScore::factory()->create(['score' => 300]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/adventure/scores', ['score' => 500, 'places' => 2, 'explored' => 400])
            ->assertCreated()
            ->assertJson(['saved' => true, 'rank' => 2, 'best' => 500]);

        $this->assertDatabaseHas('adventure_scores', ['user_id' => $user->id, 'score' => 500, 'places' => 2]);
    }

    public function test_guests_and_impossible_journeys_are_refused(): void
    {
        $this->postJson('/adventure/scores', ['score' => 500, 'places' => 2, 'explored' => 400])->assertUnauthorized();

        $this->actingAs(User::factory()->create())
            ->postJson('/adventure/scores', ['score' => 100, 'places' => 0, 'explored' => 400])
            ->assertJsonValidationErrors(['places', 'explored']);

        $this->assertDatabaseCount('adventure_scores', 0);
    }

    public function test_leaderboard_lists_each_players_best_journey(): void
    {
        $ace = User::factory()->create(['name' => 'Ace']);
        AdventureScore::factory()->for($ace)->create(['score' => 1200, 'places' => 3]);
        AdventureScore::factory()->for($ace)->create(['score' => 400, 'places' => 1]);
        AdventureScore::factory()->for(User::factory()->create(['name' => 'Bee']))->create(['score' => 800]);

        $this->get('/leaderboard?difficulty=adventure')
            ->assertOk()
            ->assertSeeInOrder(['Ace', '1,200', '3', '2', 'Bee', '800'])
            ->assertDontSee('400');
    }
}
