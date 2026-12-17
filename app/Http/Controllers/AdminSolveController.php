<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Solve;

class AdminSolveController extends Controller
{
    public function index()
    {
        $solves = Solve::with('user')->latest()->get();
        return view('admin.solves.index', compact('solves'));
    }

    public function accept(Solve $solve)
    {

        $solve->accepted = true;
        $solve->save();
        $solve->user->syncSolveMedals();
        $solve->user->tryCreator();

        return back()->with('status', 'Solve accepted successfully.');
    }

    public function reject(Solve $solve)
    {
        $solve->accepted = false;
        $solve->save();
        $solve->user->syncSolveMedals();
        $solve->user->tryCreator();

        return back()->with('status', 'Solve rejected successfully.');
    }

    public function update(Request $request, Solve $solve)
    {
        $request->validate([
            'time_ms' => 'required|integer|min:1',
            'scramble' => 'required|string',
        ]);

        $solve->update([
            'time_ms' => $request->time_ms,
            'scramble' => $request->scramble,
        ]);
        $solve->user->syncSolveMedals();

        return back()->with('status', 'Solve updated successfully.');
    }

    public function edit(Solve $solve)
    {
        return view('admin.solves.edit', compact('solve'));
    }

    public function destroy(Solve $solve)
    {
        $user = $solve->user;
        $solve->delete();
        $user->syncSolveMedals();
        $user->tryCreator();

        return back()->with('status', 'Solve removed.');
    }
}
