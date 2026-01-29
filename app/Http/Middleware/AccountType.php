<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AccountType
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$types): Response
    {
        $user = Auth::user();

        if (!$user || !in_array($user->account_type, $types)) {
            Log::info($user->name . '(' . $user->account_type . ')' . ' is not of allowed types: ' . implode(', ', $types));
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
