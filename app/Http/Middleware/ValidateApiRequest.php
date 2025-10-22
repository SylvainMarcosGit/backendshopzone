<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class ValidateApiRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Validate Content-Type for POST/PUT requests
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            $contentType = $request->header('Content-Type');
            
            if (str_contains($request->getPathInfo(), '/api/')) {
                if (!$contentType || (!str_contains($contentType, 'application/json') && !str_contains($contentType, 'multipart/form-data'))) {
                    return response()->json([
                        'message' => 'Content-Type invalide. Utilisez application/json ou multipart/form-data.',
                    ], 415);
                }
            }
        }

        // Validate API version header
        if ($request->header('X-API-Version')) {
            $apiVersion = $request->header('X-API-Version');
            if (!in_array($apiVersion, ['1.0', '1.1'])) {
                return response()->json([
                    'message' => 'Version API non supportée. Versions disponibles: 1.0, 1.1',
                ], 400);
            }
        }

        // Validate request size for file uploads
        if ($request->hasFile('images') || $request->hasFile('banner') || $request->hasFile('avatar')) {
            $maxSize = 10 * 1024 * 1024; // 10MB
            $totalSize = 0;

            foreach ($request->allFiles() as $files) {
                if (is_array($files)) {
                    foreach ($files as $file) {
                        $totalSize += $file->getSize();
                    }
                } else {
                    $totalSize += $files->getSize();
                }
            }

            if ($totalSize > $maxSize) {
                return response()->json([
                    'message' => 'La taille totale des fichiers ne doit pas dépasser 10MB.',
                ], 413);
            }
        }

        return $next($request);
    }
}
