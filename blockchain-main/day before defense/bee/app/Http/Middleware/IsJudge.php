<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsJudge
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->isJudge()) {
                return $next($request);
            }
            return redirect()->route($user->role . '.dashboard')->with('error', 'Unauthorized Access');
        }

        return redirect()->route('login')->withErrors(['auth' => 'You must be logged in.']);
    }
}
