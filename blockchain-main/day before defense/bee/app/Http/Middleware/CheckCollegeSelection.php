<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCollegeSelection
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Only enforce for voters who haven't selected a college yet
        // Ignore the onboarding routes themselves to prevent infinite loops
        if ($user && $user->role === 'voter' && empty($user->college)) {
            if (!$request->routeIs('voter.onboarding*')) {
                return redirect()->route('voter.onboarding');
            }
        }

        return $next($request);
    }
}
