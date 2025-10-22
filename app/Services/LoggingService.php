<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoggingService
{
    /**
     * Log user actions.
     */
    public function logUserAction(string $action, array $data = []): void
    {
        $user = Auth::user();
        $logData = [
            'action' => $action,
            'user_id' => $user?->id,
            'user_email' => $user?->email,
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ];

        Log::info('User Action', $logData);
    }

    /**
     * Log API requests.
     */
    public function logApiRequest(Request $request, $response = null, $duration = null): void
    {
        $logData = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'user_id' => Auth::id(),
            'request_data' => $this->sanitizeRequestData($request->all()),
            'response_status' => $response?->getStatusCode(),
            'duration_ms' => $duration,
            'timestamp' => now()->toISOString(),
        ];

        Log::info('API Request', $logData);
    }

    /**
     * Log errors with context.
     */
    public function logError(\Throwable $exception, array $context = []): void
    {
        $logData = [
            'error' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'user_id' => Auth::id(),
            'context' => $context,
            'timestamp' => now()->toISOString(),
        ];

        Log::error('Application Error', $logData);
    }

    /**
     * Log security events.
     */
    public function logSecurityEvent(string $event, array $data = []): void
    {
        $logData = [
            'event' => $event,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'user_id' => Auth::id(),
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ];

        Log::warning('Security Event', $logData);
    }

    /**
     * Log performance metrics.
     */
    public function logPerformance(string $operation, float $duration, array $metrics = []): void
    {
        $logData = [
            'operation' => $operation,
            'duration_ms' => $duration * 1000,
            'metrics' => $metrics,
            'user_id' => Auth::id(),
            'timestamp' => now()->toISOString(),
        ];

        Log::info('Performance', $logData);
    }

    /**
     * Log business events.
     */
    public function logBusinessEvent(string $event, array $data = []): void
    {
        $logData = [
            'event' => $event,
            'user_id' => Auth::id(),
            'data' => $data,
            'timestamp' => now()->toISOString(),
        ];

        Log::info('Business Event', $logData);
    }

    /**
     * Sanitize request data for logging.
     */
    private function sanitizeRequestData(array $data): array
    {
        $sensitiveFields = ['password', 'password_confirmation', 'token', 'secret'];
        
        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '[REDACTED]';
            }
        }

        return $data;
    }

    /**
     * Get logs for a specific user.
     */
    public function getUserLogs(int $userId, int $limit = 100): array
    {
        // This would typically query a log storage system
        // For now, we'll return a placeholder
        return [
            'message' => 'User logs would be retrieved from log storage',
            'user_id' => $userId,
            'limit' => $limit,
        ];
    }

    /**
     * Get system health metrics.
     */
    public function getSystemHealth(): array
    {
        return [
            'status' => 'healthy',
            'timestamp' => now()->toISOString(),
            'metrics' => [
                'memory_usage' => memory_get_usage(true),
                'peak_memory' => memory_get_peak_usage(true),
                'execution_time' => microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'],
            ],
        ];
    }
}
