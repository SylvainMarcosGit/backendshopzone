<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimiter
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $key = 'api'): Response
    {
        $key = $this->resolveRequestSignature($request, $key);

        if (RateLimiter::tooManyAttempts($key, $this->getMaxAttempts($key))) {
            return $this->buildResponse($key);
        }

        RateLimiter::hit($key, $this->getDecaySeconds($key));

        $response = $next($request);

        return $this->addHeaders(
            $response,
            $this->calculateRemainingAttempts($key)
        );
    }

    /**
     * Resolve request signature.
     */
    protected function resolveRequestSignature(Request $request, string $key): string
    {
        if ($user = $request->user()) {
            return sha1($key . '|' . $user->id);
        }

        return sha1($key . '|' . $request->ip());
    }

    /**
     * Get the maximum number of attempts.
     */
    protected function getMaxAttempts(string $key): int
    {
        return match ($key) {
            'login' => 5,
            'register' => 3,
            'api' => 100,
            default => 60,
        };
    }

    /**
     * Get the number of seconds until the rate limit is reset.
     */
    protected function getDecaySeconds(string $key): int
    {
        return match ($key) {
            'login' => 300, // 5 minutes
            'register' => 600, // 10 minutes
            'api' => 3600, // 1 hour
            default => 60, // 1 minute
        };
    }

    /**
     * Build the response for too many attempts.
     */
    protected function buildResponse(string $key): Response
    {
        $retryAfter = RateLimiter::availableIn($key);

        return response()->json([
            'message' => 'Trop de tentatives. Veuillez réessayer dans ' . $retryAfter . ' secondes.',
            'retry_after' => $retryAfter,
        ], 429);
    }

    /**
     * Add the limit header information to the given response.
     */
    protected function addHeaders(Response $response, int $remainingAttempts): Response
    {
        $response->headers->add([
            'X-RateLimit-Limit' => $this->getMaxAttempts('api'),
            'X-RateLimit-Remaining' => $remainingAttempts,
        ]);

        return $response;
    }

    /**
     * Calculate the number of remaining attempts.
     */
    protected function calculateRemainingAttempts(string $key): int
    {
        return max(0, $this->getMaxAttempts('api') - RateLimiter::attempts($key));
    }
}
