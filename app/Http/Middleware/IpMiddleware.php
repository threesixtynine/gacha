<?php

namespace App\Http\Middleware;

use Closure;

class IpMiddleware
{

    public function handle($request, Closure $next)
    {
        if ($request->ip() != "122.102.50.39") {
        // here instead of checking a single ip address we can do collection of ips
        //address in constant file and check with in_array function
            return;
        }

        return $next($request);
    }

}