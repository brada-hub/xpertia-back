<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequests
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        $response = $next($request);

        $duration = number_format((microtime(true) - $startTime) * 1000, 2);
        $method = $request->method();
        $url = $request->fullUrl();
        $status = $response->getStatusCode();

        // Log to laravel.log (so it shows in terminal if tailing or using certain tools)
        // But more importantly, we can try to output to stdout for artisan serve
        $logMessage = "[$status] $method $url - {$duration}ms";

        Log::info($logMessage);
        error_log($logMessage);

        return $response;
    }
}
