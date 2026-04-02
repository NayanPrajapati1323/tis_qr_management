<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('app.demo_mode')) {
            if ($request->ajax()) {
                return response()->json(['message' => 'This function is disabled in demo mode.'], 403);
            }
            return redirect()->back()->with('error', 'This function is disabled in demo mode.');
        }

        return $next($request);
    }
}
