<?php

namespace App\Http\Middleware;

use App\Models\Language;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Flushes the cached front-end shared data after any admin write request, so
 * settings/menu/footer/language changes are reflected on the public site
 * immediately (the cache otherwise expires on its own TTL).
 */
class FlushPublicCache
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (! $request->isMethodSafe()) {
            Cache::forget('frontend_shared:default');
            foreach (Language::pluck('code') as $code) {
                Cache::forget('frontend_shared:' . $code);
            }
        }

        return $response;
    }
}
