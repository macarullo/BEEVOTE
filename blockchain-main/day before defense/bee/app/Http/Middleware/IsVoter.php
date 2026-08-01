<?php

namespace App\Http\Middleware;

use App\Models\SystemLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsVoter
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')
                ->withErrors(['auth' => 'You must be logged in.']);
        }

        $user = auth()->user();

        if ($user->isSuspended()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            SystemLog::record(
                action: 'login_failed',
                details: "Suspended voter tried to access: {$request->path()}",
                severity: 'warning',
                request: $request,
                userId: $user->id
            );

            return redirect()->route('login')
                ->withErrors(['auth' => 'Your account has been suspended.']);
        }

        // Only voters can access voter routes
        // Comelec and Admin have their own separate panels
        if (!$user->isVoter()) {
            // Redirect to their correct dashboard instead of showing 403
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            if ($user->isComelec()) {
                return redirect()->route('comelec.dashboard');
            }

            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}