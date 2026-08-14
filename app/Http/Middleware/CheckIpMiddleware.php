<?php

namespace App\Http\Middleware;

use Closure;

class CheckIpMiddleware
{
    public $whiteIps = ['10.0.0.79'];

    public function handle($request, Closure $next)
    {



        if (!in_array($request->ip(), $this->whiteIps)) {

            /*
                 You can redirect to any error page. 
            */
            return response()->json(['your ip address is not valid.']);
        }

        return $next($request);
    }
}
