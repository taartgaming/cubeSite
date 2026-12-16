<?php

namespace App\Http\Controllers;

use App\Models\Solve;
use App\Models\User;
use Illuminate\Http\Request;

class SolveController extends Controller
{
    public function index()
    {
        $leaderboard = Solve::query()
            ->with('user:id,name')
            ->where('accepted', true)
            ->orderBy('time_ms')
            ->latest('created_at')
            ->limit(10)
            ->get();

        $user = request()->user();
        $personalSolves = Solve::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $personalTimes = $personalSolves->pluck('time_ms')->sort()->values();
        $personalBest = $personalTimes->first();
        $personalAverage = $personalTimes->count()
            ? (int) round($personalTimes->avg())
            : null;

        $earnedMedals = $this->syncMedals($user);
        $medals = $user->medals()
            ->orderByDesc('earned_at')
            ->get();

        return view('solves.timer', compact(
            'leaderboard',
            'personalSolves',
            'personalBest',
            'personalAverage',
            'medals',
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'scramble' => 'required|string',
            'time_ms' => 'required|integer|min:0',
        ]);
        $user = $request->user();
        $solve = $user->solves()->create($validated);

        $earnedMedals = $this->syncMedals($user);

        return response()->json([
            'message' => 'Solve saved successfully!',
            'earned_medals' => $earnedMedals,
        ]);
    }

    private function syncMedals(User $user): array
    {
        $solves = $user->solves()->get(['time_ms', 'created_at']);
        $solveCount = $solves->count();
        $times = $solves->pluck('time_ms');
        $best = $times->min();

        $eligible = [
            'first-solve' => $solveCount >= 1,
            'ten-solves' => $solveCount >= 10,
            'fifty-solves' => $solveCount >= 50,
            'sub-60' => $times->contains(fn ($time) => $time < 60_000),
            'sub-30' => $times->contains(fn ($time) => $time < 30_000),
            'sub-20' => $times->contains(fn ($time) => $time < 20_000),
            'sub-15' => $times->contains(fn ($time) => $time < 15_000),
            'personal-best' => $best !== null,
        ];

        $earnedMedals = [];
        foreach ($eligible as $slug => $earned) {
            if (! $earned) {
                continue;
            }

            $medal = $user->medals()->firstOrCreate(
                ['slug' => $slug],
                ['earned_at' => now()],
            );

            if ($medal->wasRecentlyCreated) {
                $earnedMedals[] = $slug;
            }
        }

        return $earnedMedals;
    }
}
