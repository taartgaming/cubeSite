<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminMovesetController;
use App\Http\Controllers\AdminSolveController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovesetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SolveController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    $user = request()->user();
    $solves = $user->solves()->get(['time_ms']);
    $times = $solves->pluck('time_ms');
    $eligible = [
        'first-solve' => $solves->count() >= 1,
        'ten-solves' => $solves->count() >= 10,
        'fifty-solves' => $solves->count() >= 50,
        'sub-60' => $times->contains(fn($time) => $time < 60_000),
        'sub-30' => $times->contains(fn($time) => $time < 30_000),
        'sub-20' => $times->contains(fn($time) => $time < 20_000),
        'sub-15' => $times->contains(fn($time) => $time < 15_000),
        'personal-best' => $times->isNotEmpty(),
    ];
    foreach ($eligible as $slug => $earned) {
        if ($earned) {
            $user->medals()->firstOrCreate(['slug' => $slug], ['earned_at' => now()]);
        }
    }
    $medals = $user->medals()->orderByDesc('earned_at')->get();

    return view('dashboard', [
        'user' => request()->user(),
        'tab' => request()->string('tab', 'overview')->toString(),
        'medals' => $medals,
    ]);
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/timer', [SolveController::class, 'index'])->name('timer');
    Route::post('/solves', [SolveController::class, 'store'])->name('solves.store');

    Route::resource('/moveset', MovesetController::class)->only([
        'create', 'store', 'update', 'destroy',
    ])->middlewareFor(['create', 'store'], 'can:create-moveset');

    Route::get('/dashboard/solves/{solve}/edit', [AdminSolveController::class, 'edit'])
        ->middleware('can:access-admin')
        ->name('dashboard.solves.edit');
    Route::get('/dashboard/movesets/{moveset}/edit', [MovesetController::class, 'edit'])
        ->name('dashboard.movesets.edit');
});

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/solves', [AdminSolveController::class, 'index'])->name('solves.index');
    Route::patch('/solves/{solve}/accept', [AdminSolveController::class, 'accept'])->name('solves.accept');
    Route::put('/solves/{solve}', [AdminSolveController::class, 'update'])->name('solves.update');
    Route::delete('/solves/{solve}', [AdminSolveController::class, 'destroy'])->name('solves.destroy');
    Route::patch('/solves/{solve}/reject', [AdminSolveController::class, 'reject'])->name('solves.reject');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/demote', [AdminUserController::class, 'demote'])->name('users.demote');
    Route::patch('/users/{user}/unaccept-runs', [AdminUserController::class, 'unacceptRuns'])->name('users.unaccept-runs');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

Route::middleware(['auth', 'can:access-admin-or-creator'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/movesets', [AdminMovesetController::class, 'index'])->name('movesets.index');
    Route::post('/movesets/{moveset}/toggle', [AdminMovesetController::class, 'toggleStatus'])->name('movesets.toggle');
});
Route::view('/login', 'auth.login')->name('login');

Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::resource('/moveset', MovesetController::class)->only(['index', 'show']);
Route::get('/trainer', [MovesetController::class, 'trainer'])->name('moveset.trainer');
Route::view('/notation', 'notation')->name('notation');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

require __DIR__ . '/auth.php';
