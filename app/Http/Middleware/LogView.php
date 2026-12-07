<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\View;

class LogView
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('get') && $request->routeIs('article.show')) {
            View::create([
                'url' => $request->fullUrl(),
            ]);
        }

        return $next($request);
    }
}
