<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $validToken = env('API_TOKEN', 'secreto123');
        $authHeader = $request->header('Authorization');

        if (!$authHeader || $authHeader !== 'Bearer ' . $validToken) {
            return response()->json([
                'error' => 'Unauthorized',
                'message' => 'Missing or invalid API token',
            ], 401);
        }

        return $next($request);
    }
}
