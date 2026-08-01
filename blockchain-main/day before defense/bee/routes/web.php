<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\PageantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserActivityController;
use App\Http\Controllers\VoterController;
use Illuminate\Support\Facades\Route;

// ── Activity Tracking ──────────────────────────────────────────────
Route::post('/activities', [UserActivityController::class, 'store'])->name('activities.store');

// ── Landing page ───────────────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'comelec' => redirect()->route('comelec.dashboard'),
            'judge' => redirect()->route('judge.dashboard'),
            default => redirect()->route('voter.dashboard'),
        };
    }
    return redirect()->route('login');
});

// ── Public Hash Lookup ─────────────────────────────────────────────
Route::get('/hash-lookup', function () {
    return view('hash-lookup');
})->name('hash-lookup');

Route::get('/transparency', [\App\Http\Controllers\TransparencyPortalController::class, 'index'])
    ->middleware(['auth', 'active.user'])
    ->name('transparency.portal');

Route::post('/hash-lookup', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'hash' => ['required', 'string', 'size:64', 'regex:/^[a-f0-9]{64}$/']
    ], [
        'hash.size' => 'A valid wallet hash must be exactly 64 hexadecimal characters long.',
        'hash.regex' => 'The hash must only contain hexadecimal characters.'
    ]);

    $hash = strtolower(trim($request->input('hash')));
    $user = \App\Models\User::where('voter_hash', $hash)->first();

    if (!$user) {
        return back()->with('error', 'No matching voter identity found for this wallet signature.');
    }

    return back()->with('result', $user);
});

// ── Breeze auth routes (login, register, password reset etc.) ──────
require __DIR__ . '/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Google OAuth ───────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])
        ->name('auth.google.redirect');
});

// Callback must NOT be behind 'guest' middleware —
// if the user has a stale session, 'guest' would redirect them
// away before GoogleAuthController can process the callback.
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
    ->name('auth.google.callback');

// Alias for legacy or package dependencies
Route::get('/login/google', fn() => redirect()->route('auth.google.redirect'))
    ->name('google.login');


// ══════════════════════════════════════════════════════════════════
// COMELEC ROUTES
// Role: comelec only
// Can: manage elections, manage candidates, monitor votes, view chain
// Cannot: assign roles, delete votes, change votes
// ══════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'active.user', 'role.comelec'])
    ->prefix('comelec')
    ->name('comelec.')
    ->group(function () {

        Route::get('/dashboard', [ElectionController::class, 'dashboard'])
            ->name('dashboard');

        // ── Elections management ───────────────────────────────────
        Route::get('/elections', [ElectionController::class, 'index'])
            ->name('elections.index');

        Route::get('/elections/create', function () {
            return view('comelec.elections.create');
        })->name('elections.create');

        Route::post('/elections', [ElectionController::class, 'store'])
            ->name('elections.store');

        Route::get('/elections/{election}/edit', function () {
            return view('comelec.elections.edit');
        })->name('elections.edit');

        Route::put('/elections/{election}', [ElectionController::class, 'update'])
            ->name('elections.update');

        // Start and end election — separate explicit routes
        // Makes it clear these are deliberate state changes
        Route::post('/elections/{election}/start', [ElectionController::class, 'start'])
            ->name('elections.start');

        Route::post('/elections/{election}/end', [ElectionController::class, 'end'])
            ->name('elections.end');

        Route::delete('/elections/{election}', [ElectionController::class, 'destroy'])
            ->name('elections.destroy');

        // ── Candidates management ──────────────────────────────────
        Route::get('/candidates', [CandidateController::class, 'index'])
            ->name('candidates.all');

        Route::post('/candidates', [CandidateController::class, 'store'])
            ->name('candidates.store');

        Route::put('/candidates/{candidate}', [CandidateController::class, 'update'])
            ->name('candidates.update');

        Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])
            ->name('candidates.destroy');

        // ── Vote monitoring — READ ONLY ────────────────────────────
        // Shows vote counts per candidate, no voter identities
        Route::get('/elections/{election}/monitor', [ElectionController::class, 'monitor'])
            ->name('monitor');

        // ── Results ───────────────────────────────────────────────
        Route::get('/results', [ElectionController::class, 'results'])
            ->name('results.index');

        // ── Pageant specific ──────────────────────────────────────
        Route::get('/elections/{election}/criteria', [PageantController::class, 'manageCriteria'])
            ->name('elections.criteria');
        Route::post('/elections/{election}/criteria', [PageantController::class, 'storeCriteria'])
            ->name('elections.criteria.store');
        Route::delete('/criteria/{criteria}', [PageantController::class, 'destroyCriteria'])
            ->name('criteria.destroy');

        // Segment routes
        Route::post('/elections/{election}/segments', [PageantController::class, 'storeSegment'])
            ->name('elections.segments.store');
        Route::delete('/segments/{segment}', [PageantController::class, 'destroySegment'])
            ->name('segments.destroy');

        Route::get('/elections/{election}/tabulation', [PageantController::class, 'tabulation'])
            ->name('elections.tabulation');

        // ── Blockchain viewer ──────────────────────────────────────
        Route::get('/blockchain', [\App\Http\Controllers\BlockchainController::class, 'index'])
            ->name('blockchain');

        Route::post('/blockchain/verify', [\App\Http\Controllers\BlockchainController::class, 'verify'])
            ->name('blockchain.verify');

    });

// ══════════════════════════════════════════════════════════════════
// ADMIN ROUTES
// Role: admin only
// Can: assign roles, view logs, manage users, system settings
// Cannot: create elections, add candidates, vote, touch blockchain
// ══════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'active.user', 'role.admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/errors', [AdminController::class, 'errorMonitor'])->name('errors');

        // ── User management ────────────────────────────────────────
        Route::get('/users', [AdminController::class, 'usersIndex'])->name('users.index');
        Route::get('/users/{user}', [AdminController::class, 'usersShow'])->name('users.show');

        // Assign role — cannot assign to yourself
        Route::patch('/users/{user}/role', [AdminController::class, 'assignRole'])
            ->name('users.role');

        // Suspend / activate a user
        Route::patch('/users/{user}/suspend', [AdminController::class, 'suspend'])
            ->name('users.suspend');

        Route::patch('/users/{user}/activate', function () {
            // AdminController@activate — built in Phase 5
        })->name('users.activate');

        // ── System logs — READ ONLY ────────────────────────────────
        Route::get('/logs', function () {
            return view('admin.logs');
        })->name('logs');

        // ── System settings ────────────────────────────────────────
        Route::get('/settings', function () {
            return view('admin.settings');
        })->name('settings');

        Route::post('/settings', function () {
            // AdminController@updateSettings — built in Phase 5
        })->name('settings.update');

    });

Route::middleware(['auth', 'active.user', 'role.voter', 'college.check'])
    ->prefix('voter')
    ->name('voter.')
    ->group(function () {
        Route::get('/onboarding', [VoterController::class, 'showOnboarding'])->name('onboarding');
        Route::post('/onboarding', [VoterController::class, 'updateCollege'])->name('onboarding.update');

        Route::get(
            '/dashboard',
            [VoterController::class, 'dashboard']
        )
            ->name('dashboard');

        Route::get(
            '/elections',
            [VoterController::class, 'elections']
        )
            ->name('elections');

        Route::get(
            '/elections/{election}/candidates',
            [VoterController::class, 'showCandidates']
        )
            ->name('candidates');

        Route::post(
            '/elections/{election}/vote',
            [VoterController::class, 'castVote']
        )
            ->name('vote');

        Route::get(
            '/receipt',
            [VoterController::class, 'receipt']
        )
            ->name('receipt');

        Route::get(
            '/verify',
            [VoterController::class, 'showVerify']
        )
            ->name('verify');

        Route::post(
            '/verify',
            [VoterController::class, 'verifyHash']
        )
            ->name('verify.check');

    });

// ══════════════════════════════════════════════════════════════════
// JUDGE ROUTES
// Role: judge only
// Can: view candidates in active pageants, submit scores
// Cannot: manage elections, vote as voter, manage users
// ══════════════════════════════════════════════════════════════════
Route::middleware(['auth', 'active.user', 'role.judge'])
    ->prefix('judge')
    ->name('judge.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\JudgeController::class, 'dashboard'])
            ->name('dashboard');
        
        Route::get('/elections/{election}/score', [\App\Http\Controllers\JudgeController::class, 'showJudgeSheet'])
            ->name('score-sheet');
            
        Route::post('/elections/{election}/score', [\App\Http\Controllers\JudgeController::class, 'submitScore'])
            ->name('score.submit');

        Route::post('/elections/{election}/score/lock', [\App\Http\Controllers\JudgeController::class, 'lockScore'])
            ->name('score.lock');
    });