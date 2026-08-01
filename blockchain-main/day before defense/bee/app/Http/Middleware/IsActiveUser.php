<?php

namespace App\Http\Middleware;

use App\Models\SystemLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Symfony\Component\HttpFoundation\Response;

class IsActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Block suspended accounts immediately
        if ($user->isSuspended()) {
            Auth::logout(); // <--- Pinalitan mula auth()->logout()
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'auth' => 'Your account has been suspended. Contact the administrator.',
                ]);
        }

        // Block pending accounts — email not yet verified
        if ($user->status === 'pending') {
            if (! $request->routeIs('verification.notice', 'verification.verify', 'verification.send', 'logout', 'login')) {
                return redirect()->route('verification.notice')
                    ->withErrors([
                        'auth' => 'Please verify your email before continuing.',
                    ]);
            }
        }

        // Block locked accounts (too many failed login attempts)
        if ($user->isLocked()) {
            $minutesLeft = now()->diffInMinutes($user->locked_until);

            Auth::logout(); // <--- Pinalitan mula auth()->logout()
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'auth' => "Your account is temporarily locked. Try again in {$minutesLeft} minute(s).",
                ]);
        }

        return $next($request);
    }
}