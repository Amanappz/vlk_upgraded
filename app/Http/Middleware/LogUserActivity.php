<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Process the request first - ensure normal functionality continues
        $response = $next($request);

        // Wrap logging in try-catch to prevent any logging errors from breaking the app
        try {
            // Only log if user is authenticated
            if (auth()->check()) {
                $user = auth()->user();
                $role = $user->role ?? 'unknown';

                // Determine which log channel to use
                $channel = ($role === 'teacher' || $role === 'Teacher') ? 'teacher' :
                           (($role === 'student' || $role === 'Student') ? 'student' : null);

                if ($channel) {
                    // Only log actual page visits (not assets, AJAX, or API calls)
                    if (!$this->shouldSkipLogging($request)) {
                        $logData = [
                            'user_id' => $user->id,
                            'name' => ($user->first_name ?? '') . ' ' . ($user->last_name ?? ''),
                            'email' => $user->email ?? '',
                            'role' => $role,
                            'url' => $request->fullUrl(),
                            'method' => $request->method(),
                            'ip' => $request->ip(),
                            'user_agent' => $request->header('User-Agent'),
                            'timestamp' => now()->toDateTimeString(),
                        ];

                        Log::channel($channel)->info('User Activity', $logData);
                    }
                }
            }
        } catch (\Exception $e) {
            // Silently fail - don't break the application if logging fails
        }

        return $response;
    }

    /**
     * Determine if the request should skip logging.
     */
    protected function shouldSkipLogging(Request $request): bool
    {
        $excludedPaths = [
            'assets/*',
            'css/*',
            'js/*',
            'images/*',
            'fonts/*',
            '*.jpg',
            '*.png',
            '*.gif',
            '*.svg',
            '*.css',
            '*.js',
            '*.woff',
            '*.woff2',
            '*.ttf',
        ];

        foreach ($excludedPaths as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }

        return false;
    }
}
