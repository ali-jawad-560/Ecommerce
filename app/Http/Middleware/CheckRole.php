<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        // Check if user exists and their userType matches allowed roles
        if (!$user || !in_array($user->userType, $roles)) {
            return response()->json([
                'message' => 'Unauthorized: You do not have permission to perform this action.'
            ], 403);
        }

        return $next($request);
    }
}