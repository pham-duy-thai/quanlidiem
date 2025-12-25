<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('X-Api-Token') ?? $request->query('api_token');
        if (! $token) {
            return response()->json(['message' => 'Missing API token.'], 401);
        }

        $user = User::where('api_token', $token)->first();
        if (! $user) {
            return response()->json(['message' => 'Invalid API token.'], 401);
        }

        auth()->setUser($user);

        return $next($request);
    }
}
