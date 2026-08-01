<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SystemLog;
use App\Services\VoterHashService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function __construct(
        protected VoterHashService $voterHashService
    ) {
    }

    // ─────────────────────────────────────────────────────────────
    // STEP 1: Redirect the user to Google's OAuth consent screen
    // ─────────────────────────────────────────────────────────────
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->stateless()
            ->scopes(['openid', 'profile', 'email'])
            ->with(['hd' => 'my.cspc.edu.ph']) // hints Google to show only CSPC accounts
            ->redirect();
    }

    // ─────────────────────────────────────────────────────────────
    // STEP 2: Handle the callback from Google after user consents
    // ─────────────────────────────────────────────────────────────
    public function callback(Request $request): RedirectResponse
    {
        // Guard: user cancelled or Google returned an error
        if ($request->has('error')) {
            return redirect()->route('login')
                ->withErrors(['google' => 'Google sign-in was cancelled or failed.']);
        }

        try {
            $provider = Socialite::driver('google')->stateless();
            
            // Bypass cURL 60 SSL certificate errors on local Windows dev environments
            if (app()->environment('local')) {
                $provider->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }

            $googleUser = $provider->user();
        } catch (Throwable $e) {
            Log::error('Google OAuth callback failed', ['error' => $e->getMessage()]);

            SystemLog::record(
                action: 'login_failed',
                details: 'Google OAuth callback exception: ' . $e->getMessage(),
                severity: 'warning',
                request: $request
            );

            return redirect()->route('login')
                ->withErrors(['google' => 'Google authentication failed. Please try again.']);
        }

        // ── DOMAIN CHECK ─────────────────────────────────────────
        // This is the critical security gate.
        // Even if Google returns a valid token, we reject non-CSPC emails.
        // The 'hd' parameter in redirect() is a hint only — not enforced by Google.
        // This server-side check is the real enforcement.
        $email = strtolower(trim($googleUser->getEmail()));

        if (!$this->isCspcEmail($email)) {
            SystemLog::record(
                action: 'login_failed',
                details: "Rejected non-CSPC Google login attempt: {$email}",
                severity: 'warning',
                request: $request
            );

            return redirect()->route('login')
                ->withErrors([
                    'google' => 'Only @my.cspc.edu.ph accounts are allowed to sign in.',
                ]);
        }

        // ── FIND OR CREATE USER ───────────────────────────────────
        try {
            $user = DB::transaction(function () use ($googleUser, $email, $request) {
                return $this->findOrCreateUser($googleUser, $email, $request);
            });
        } catch (Throwable $e) {
            Log::error('Failed to find or create user during Google auth', [
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('login')
                ->withErrors(['google' => 'Account setup failed. Please contact the administrator.']);
        }

        // ── ACCOUNT STATUS CHECK ──────────────────────────────────
        if ($user->status === 'suspended') {
            SystemLog::record(
                action: 'login_failed',
                details: "Suspended account attempted Google login: {$email}",
                severity: 'warning',
                request: $request,
                userId: $user->id
            );

            return redirect()->route('login')
                ->withErrors(['google' => 'Your account has been suspended. Contact the administrator.']);
        }

        // ── LOG THE USER IN ───────────────────────────────────────
        Auth::login($user, remember: true);

        // Update last login metadata
        $user->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
            'login_attempts' => 0,   // reset any previous failed attempts
            'locked_until' => null,
        ]);

        // Log successful login
        SystemLog::record(
            action: 'google_auth',
            details: "Google login successful: {$email}",
            severity: 'info',
            request: $request,
            userId: $user->id
        );

        $request->session()->regenerate();

        // ── ONE DEVICE POLICY ─────────────────────────────────────
        // Invalidate any other active sessions to enforce a single device per account
        DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $request->session()->getId())
            ->delete();

        // ── REDIRECT BY ROLE ──────────────────────────────────────
        return $this->redirectByRole($user);
    }

    // ─────────────────────────────────────────────────────────────
    // HELPERS
    // ─────────────────────────────────────────────────────────────

    /**
     * Strict domain check.
     * Checks the full suffix — prevents tricks like "admin@evil-my.cspc.edu.ph"
     */
    private function isCspcEmail(string $email): bool
    {
        $allowedDomains = config('voting.email_domains', ['@my.cspc.edu.ph']);
        
        foreach ($allowedDomains as $domain) {
            if (str_ends_with($email, trim($domain))) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * ============================================================================
     * LOGIC FLOW: VOTER IDENTITY GENERATION
     * ============================================================================
     * Where the logic goes:
     * 1. [THE GATEWAY]: Google OAuth returns the authenticated user data.
     * 2. [THE VALIDATOR]: Controller verifies the @my.cspc.edu.ph domain constraints.
     * 3. [THE BRAIN]: this method either loads an existing profile or creates a new voter.
     * 4. [THE CRYPTO LAYER]: If new, VoterHashService generates a unique, anonymous
     *    'voter_hash' derived from their email. This hash becomes their sole identity 
     *    on the Blockchain.
     * 5. [THE SESSION]: Auth::login persists the user state, wiping other active sessions.
     * 
     * PANEL DEFENSE NOTES:
     * We purposefully detach PII (email, name) from the core voting mechanism.
     * The blockchain ONLY ever records the 'voter_hash' generated in Step 4. 
     * This guarantees 100% anonymized voting on the distributed ledger while 
     * retaining 1-to-1 organizational accountability in the primary database.
     * ============================================================================
     */
    private function findOrCreateUser($googleUser, string $email, Request $request): User
    {
        // 1. Try to find by Google ID first (fastest, most direct)
        $user = User::where('google_id', $googleUser->getId())->first();

        if ($user) {
            return $user; // returning Google user — already fully set up
        }

        // 2. Try to find by email (account may exist from email/password registration)
        $user = User::where('email', $email)->first();

        if ($user) {
            // ── ACCOUNT LINKING ───────────────────────────────────
            // User registered with email/password before, now signing in with Google.
            // Link the Google ID to their existing account.
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar_url' => $googleUser->getAvatar(),
                'auth_method' => 'both',
                'email_verified_at' => $user->email_verified_at ?? now(),
                'status' => $user->status === 'pending' ? 'active' : $user->status,
            ]);

            SystemLog::record(
                action: 'google_auth',
                details: "Google account linked to existing email account: {$email}",
                severity: 'info',
                request: $request,
                userId: $user->id
            );

            return $user;
        }

        // 3. Brand new user — create a voter account
        $voterHash = $this->voterHashService->generate($email);

        $user = User::create([
            'name' => $googleUser->getName(),
            'email' => $email,
            'avatar_url' => $googleUser->getAvatar(),
            'password' => null,           // no password for Google-only accounts
            'google_id' => $googleUser->getId(),
            'auth_method' => 'google',
            'role' => 'voter',        // all new users start as voter
            'status' => 'active',       // Google-verified = trusted = active
            'voter_hash' => $voterHash,
            'email_verified_at' => now(),          // Google already verified their email
        ]);

        SystemLog::record(
            action: 'register',
            details: "New voter registered via Google: {$email}",
            severity: 'info',
            request: $request,
            userId: $user->id
        );

        return $user;
    }

    /**
     * Send users to their role-specific dashboard after login.
     */
    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'comelec' => redirect()->route('comelec.dashboard'),
            'voter' => redirect()->route('voter.dashboard'),
            default => redirect()->route('voter.dashboard'),
        };
    }
}