<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'admin' => AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // $exceptions->render(function (Throwable $e, $request) {
        //     // Generate incident ID for this error
        //     $incidentId = \App\Helpers\IncidentIdHelper::getOrGenerate();

        //     // Log the error with incident ID
        //     \Illuminate\Support\Facades\Log::error('Application Error', [
        //         'incident_id' => $incidentId,
        //         'message' => $e->getMessage(),
        //         'exception' => get_class($e),
        //         'file' => $e->getFile(),
        //         'line' => $e->getLine(),
        //     ]);

        //     // For API requests, return JSON error response
        //     if ($request->expectsJson()) {
        //         return response()->json([
        //             'message' => 'An error occurred processing your request.',
        //             'incident_id' => $incidentId,
        //         ], 500);
        //     }

        //     // For Inertia requests, render the error page with incident ID
        //     if ($request->inertia()) {
        //         return \Inertia\Inertia::render('Error', [
        //             'statusCode' => 500,
        //             'statusText' => 'Server Error',
        //             'message' => 'Something went wrong on our end.',
        //             'incident_id' => $incidentId,
        //             'show_shell' => true,
        //         ]);
        //     }

        //     // For other requests, fall back to default behavior
        //     return null;
        // });
    })
    ->withBindings([
        \Illuminate\Contracts\Debug\ExceptionHandler::class => \App\Exceptions\Handler::class,
    ])
    ->create();
