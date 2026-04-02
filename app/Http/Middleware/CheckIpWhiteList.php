<?php

namespace App\Http\Middleware;

use App\Models\IpWhitelist;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\IpUtils;
use Symfony\Component\HttpFoundation\Response;

class CheckIpWhiteList
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ip = $request->ip();

        // Always allow localhost
        if (in_array($ip, ['127.0.0.1', '::1'])) {
            return $next($request);
        }

        // ? Check if IP is exactly listed or falls in range
        $allowed = IpWhitelist::where(function ($query) use ($ip) {
            $query->where('ip_start', '<=', $ip)
                ->where(function ($sub) use ($ip) {
                    $sub->where('ip_end', '>=', $ip)
                        ->orWhereNull('ip_end');
                });
        })
            ->orWhere('ip_start', '=', $ip) // Optional: direct single-IP match
            ->exists();

        if ($allowed) {
            return $next($request);
        }

        abort(403, 'Access Denied. Your IP (' . $ip . ') is not whitelisted.');
    }
}
