<?php

use App\Http\Middleware\IsActiveUser;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsComelec;
use App\Http\Middleware\IsVoter;
use App\Http\Middleware\RateLimitLogin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [
            IsActiveUser::class,
        ]);

        $middleware->alias([
            'role.admin' => IsAdmin::class,
            'role.comelec' => IsComelec::class,
            'role.voter' => IsVoter::class,
            'role.judge' => \App\Http\Middleware\IsJudge::class,
            'active.user' => IsActiveUser::class,
            'rate.login' => RateLimitLogin::class,
            'college.check' => \App\Http\Middleware\CheckCollegeSelection::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->reportable(function (Throwable $e) {
            try {
                \App\Models\SystemLog::record(
                    action: 'system_error',
                    details: $e->getMessage() . "\nIn " . $e->getFile() . ":" . $e->getLine() . "\n" . $e->getTraceAsString(),
                    severity: 'error',
                    request: request()
                );
            } catch (Throwable $ignore) {
                // Prevent infinite loop if logging itself fails
            }
        });

        $exceptions->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($e->getStatusCode() === 419) {
                return back()->with([
                    'status' => 'Your session has expired. Please try again.',
                    'error' => 'Security token expired.'
                ]);
            }
        });

        $exceptions->renderable(function (\Illuminate\Validation\ValidationException $e, $request) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'The given data was invalid.',
                    'errors' => $e->errors(),
                ], $e->status);
            }
        });

        $exceptions->renderable(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthenticated.',
                ], 401);
            }
        });

        $exceptions->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage() ?: 'An error occurred.',
                ], $e->getStatusCode());
            }
        });

        $exceptions->renderable(function (\Exception $e, $request) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => config('app.debug') ? $e->getMessage() : 'Server Error',
                ], 500);
            }
        });
    })->create();