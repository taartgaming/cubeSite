<?php

namespace App\Http\Controllers;

use App\Models\Solve;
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

        $user->syncSolveMedals();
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

        $earnedMedals = $user->syncSolveMedals();

        return response()->json([
            'message' => 'Solve saved successfully!',
            'earned_medals' => $earnedMedals,
        ]);
    }
}
