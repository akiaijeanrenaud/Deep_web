<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QueryLogMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (config('app.debug')) {
            DB::enableQueryLog();
        }

        $response = $next($request);

        if (config('app.debug')) {
            $queries = DB::getQueryLog();
            $totalTime = 0;
            $slowQueries = [];

            foreach ($queries as $query) {
                $totalTime += $query['time'];
                if ($query['time'] > 100) { // Plus de 100ms
                    $slowQueries[] = $query;
                }
            }

            if (count($queries) > 10 || count($slowQueries) > 0) {
                Log::warning('Performance Alert', [
                    'total_queries' => count($queries),
                    'total_time' => round($totalTime, 2) . 'ms',
                    'slow_queries' => count($slowQueries),
                    'slow_queries_details' => $slowQueries
                ]);
            }

            // Ajouter au debug bar
            $GLOBALS['laravel_queries'] = $queries;
        }

        return $response;
    }
}
