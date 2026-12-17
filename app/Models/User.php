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

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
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

    public function canCreateMovesets(): bool
    {
        return in_array($this->role, ['admin', 'creator'], true);
    }

    public function tryCreator(): void
    {
        if ($this->role === 'admin') {
            return;
        }

        $wasCreator = $this->role === 'creator';
        $this->role = $this->solves()->where('accepted', true)->count() > 5
            ? 'creator'
            : 'user';
        $this->save();

        if ($wasCreator && $this->role === 'user') {
            $this->movesets()->update(['is_active' => false]);
        }
    }

    /**
     * Recalculate solve medals using accepted solves only.
     *
     * @return list<string>
     */
    public function syncSolveMedals(): array
    {
        $solves = $this->solves()->where('accepted', true)->get(['time_ms']);
        $solveCount = $solves->count();
        $times = $solves->pluck('time_ms');

        $eligible = [
            'first-solve' => $solveCount >= 1,
            'ten-solves' => $solveCount >= 10,
            'fifty-solves' => $solveCount >= 50,
            'sub-60' => $times->contains(fn ($time) => $time < 60_000),
            'sub-30' => $times->contains(fn ($time) => $time < 30_000),
            'sub-20' => $times->contains(fn ($time) => $time < 20_000),
            'sub-15' => $times->contains(fn ($time) => $time < 15_000),
            'personal-best' => $times->isNotEmpty(),
        ];

        $earnedMedals = [];
        foreach ($eligible as $slug => $isEligible) {
            if (! $isEligible) {
                $this->medals()->where('slug', $slug)->delete();

                continue;
            }

            $medal = $this->medals()->firstOrCreate(
                ['slug' => $slug],
                ['earned_at' => now()],
            );

            if ($medal->wasRecentlyCreated) {
                $earnedMedals[] = $slug;
            }
        }

        return $earnedMedals;
    }

    public function solves(): HasMany
    {
        return $this->hasMany(Solve::class);
    }

    public function movesets(): HasMany
    {
        return $this->hasMany(Moveset::class);
    }

    public function medals(): HasMany
    {
        return $this->hasMany(UserMedal::class);
    }
}
