<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class local
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $lang=$request->header('lang');
        if($lang && in_array($lang,['en','ar'])){
            app()->setLocale($lang);
        }
        return $next($request);
    }
}
