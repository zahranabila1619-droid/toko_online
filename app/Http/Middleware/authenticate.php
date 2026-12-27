<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class authenticate extends Middleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {


        // Check if the request URI contains 'backend' or 'frontend' 
    if ($request-> routels('backend/*')) { 
        return redirect()->route('backend.login'); 
    } elseif ($request->routels('frontend/*')) { /* akan digunakan jika frontend telah tersedia */ 
        return redirect()->route('frontend.login'); /* akan digunakan jika frontend telah tersedia */ 
    } 
    // Default redirect if none of the above match 
    return route('backend.login'); /* ganti ke frontend jika telah tersedia  */
        return $next($request);
    }
}
