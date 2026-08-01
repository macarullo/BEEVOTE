<?php

namespace App\Http\Middleware;

use App\Services\SystemLogService;
use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RateLimitLogin
{
    public function __construct(
        protected RateLimiter $limiter,
        protected SystemLogService $logger
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        // Only apply to POST login attempts
        if (!$request->isMethod('POST')) {
            return $next($request);
        }

        $key = $this->throttleKey($request);

        // Check if already locked out
        if ($this->limiter->tooManyAttempts($key, $this->maxAttempts())) {
            $seconds = $this->limiter->availableIn($key);
            $minutes = ceil($seconds / 60);

            $this->logger->loginLocked(
                email: $request->input('email', 'unknown'),
                request: $request
            );

            return back()
                ->withErrors([
                    'email' => "Too many login attempts. Please wait {$minutes} minute(s) before trying again.",
                ])
                ->withInput($request->only('email'));
        }

        // Process the login
        $response = $next($request);

        // If login failed (redirected back with errors), count the attempt
        if ($this->loginFailed($response)) {
            $this->limiter->hit($key, $this->decaySeconds());

            $attemptsLeft = $this->maxAttempts()
                - $this->limiter->attempts($key);

            $this->logger->loginFailed(
                email: $request->input('email', 'unknown'),
                request: $request
            );

            // Warn the user how many attempts they have left
            if ($attemptsLeft > 0 && $attemptsLeft <= 2) {
                session()->flash(
                    'warning',
                    "Warning: {$attemptsLeft} login attempt(s) remaining before lockout."
                );
            }

            return $response;
        }

        // Login succeeded — clear the rate limit counter
        $this->limiter->clear($key);

        return $response;
    }

    // ─────────────────────────────────────────────────────────────
    // Unique key per email + IP combination.
    // Using both prevents:
    //   - One attacker trying many passwords for one account (by IP)
    //   - Many attackers sharing one IP trying different accounts (by email)
    // ─────────────────────────────────────────────────────────────
    private function throttleKey(Request $request): string
    {
        return Str::transliterate(
            Str::lower($request->input('email', ''))
            . '|'
            . $request->ip()
        );
    }

    private function maxAttempts(): int
    {
        return (int) config('voting.login_max_attempts', 5);
    }

    private function decaySeconds(): int
    {
        return (int) config('voting.login_decay_minutes', 15) * 60;
    }

    private function loginFailed(Response $response): bool
    {
        // A failed login redirects back with session errors
        return $response->getStatusCode() === 302
            && str_contains(
                $response->headers->get('Location', ''),
                'login'
            );
    }
}