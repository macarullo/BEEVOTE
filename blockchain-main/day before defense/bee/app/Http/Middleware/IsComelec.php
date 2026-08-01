<?php

namespace App\Http\Middleware;

use App\Models\SystemLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsComelec
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->withErrors(['auth' => 'You must be logged in.']);
        }

        $user = Auth::user();

        if ($user->isSuspended()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            SystemLog::record(
                action: 'login_failed',
                details: "Suspended comelec tried to access: {$request->path()}",
                severity: 'warning',
                request: $request,
                userId: $user->id
            );

            return redirect()->route('login')
                ->withErrors(['auth' => 'Your account has been suspended.']);
        }

        // Only comelec can access comelec routes
        if (!$user->isComelec()) {
            SystemLog::record(
                action: 'login_failed',
                details: "Unauthorized comelec access attempt by {$user->email} on: {$request->path()}",
                severity: 'warning',
                request: $request,
                userId: $user->id
            );

            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}