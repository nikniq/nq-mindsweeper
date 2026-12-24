<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password', 'google_id', 'nikniq_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** What a leaderboard name may look like: 2 to 20 plain characters. */
    public const NAME_PATTERN = '/^[\pL\pN][\pL\pN _.\-]{1,19}$/u';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Whether knowing the email address is enough to sign in. True only for
     * accounts registered with just an email: no password and no Google or
     * nikniq.com link.
     */
    public function signsInWithEmailOnly(): bool
    {
        return $this->password === null && $this->google_id === null && $this->nikniq_id === null;
    }

    /**
     * Pick an unused leaderboard name, such as "Swift Otter", for a player
     * who registered with only an email address.
     */
    public static function generateName(): string
    {
        $adjectives = ['Swift', 'Calm', 'Bold', 'Lucky', 'Clever', 'Quiet', 'Brave', 'Steady', 'Sharp', 'Nimble', 'Sly', 'Keen'];
        $animals = ['Otter', 'Fox', 'Owl', 'Lynx', 'Heron', 'Badger', 'Wren', 'Hare', 'Mole', 'Raven', 'Stoat', 'Finch'];

        $base = Arr::random($adjectives).' '.Arr::random($animals);
        $name = $base;

        while (self::query()->where('name', $name)->exists()) {
            $name = $base.' '.random_int(2, 9999);
        }

        return $name;
    }

    /**
     * Use the name a player already goes by elsewhere when it suits the
     * leaderboard and is free; otherwise pick one.
     */
    public static function availableNameOrGenerated(string $wanted): string
    {
        $wanted = Str::squish($wanted);

        if (preg_match(self::NAME_PATTERN, $wanted) === 1 && ! self::query()->where('name', $wanted)->exists()) {
            return $wanted;
        }

        return self::generateName();
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }

    public function adventureScores(): HasMany
    {
        return $this->hasMany(AdventureScore::class);
    }
}
