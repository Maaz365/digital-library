<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->status === 'inactive') {

            // Allow viewing pages, but block POST/PUT/DELETE actions
            if ($request->isMethod('get')) {
                return $next($request);
            }

            return redirect()->back()
                ->with('error', 'Your account is inactive. You cannot perform this action.');
        }

        return $next($request);
    }
}
