<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ErrorAlertNotification;
use App\Models\ErrorEvent;

class Handler extends ExceptionHandler
{
    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        // keep default behavior
    }

    public function report(Throwable $e)
    {
        if ($this->shouldReport($e)) {
            $this->recordException($e);
        }

        parent::report($e);
    }

    protected function recordException(Throwable $e): void
    {
        try {
            $request = request();
            $start = defined('LARAVEL_START') ? LARAVEL_START : microtime(true);

            $payload = [];
            if ($request) {
                try {
                    $payload = $request->all();
                } catch (Throwable $ex) {
                    $payload = ['_payload_error' => $ex->getMessage()];
                }
            }

            $user = null;
            try {
                if ($request && Auth::check()) {
                    $u = Auth::user();
                    $user = [
                        'id' => $u->id ?? null,
                        'email' => $u->email ?? null,
                        'name' => $u->name ?? null,
                    ];
                }
            } catch (Throwable $ex) {
                $user = ['_user_error' => $ex->getMessage()];
            }

            $context = [
                'url' => $request?->fullUrl(),
                'method' => $request?->method(),
                'payload' => $payload,
                'user' => $user,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'response_time_ms' => round((microtime(true) - $start) * 1000, 2),
                'status' => 500,
            ];

            Log::error('HTTP 5xx error detected', $context);

            ErrorEvent::create([
                'fingerprint' => md5($context['exception'] . '|' . $context['message'] . '|' . $context['file'] . '|' . $context['line']),
                'exception' => $context['exception'],
                'message' => $context['message'],
                'file' => $context['file'],
                'line' => $context['line'],
                'url' => $context['url'],
                'method' => $context['method'],
                'payload' => $context['payload'],
                'user' => $context['user'],
                'response_time_ms' => $context['response_time_ms'],
                'status' => $context['status'],
            ]);

            $threshold = config('errors.alert_threshold', 5);
            $window = config('errors.alert_window_minutes', 60);
            $key = 'error_fingerprint:' . md5($context['exception'] . '|' . $context['message'] . '|' . $context['file'] . '|' . $context['line']);

            $count = Cache::get($key, 0) + 1;
            Cache::put($key, $count, $window * 60);

            if ($count >= $threshold) {
                try {
                    $recipient = config('errors.alert_recipient');
                    if ($recipient) {
                        Notification::route('mail', $recipient)->notify(new ErrorAlertNotification($context, $count));
                    }
                    Log::warning("Error threshold reached for {$key}", ['fingerprint' => $key, 'count' => $count]);
                } catch (Throwable $alertEx) {
                    Log::error('Error while sending alert notification: ' . $alertEx->getMessage());
                }

                Cache::put($key, 0, $window * 60);
            }
        } catch (Throwable $outer) {
            Log::error('Error in exception monitor: ' . $outer->getMessage());
        }
    }

    public function render($request, Throwable $e)
    {
        return parent::render($request, $e);
    }
}
