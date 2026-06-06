<?php

namespace Tests\Feature;

use App\Http\Middleware\FlushPublicCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * The front-end shared view data (settings/menu/footer/etc.) is cached per
 * locale to cut per-request DB load, and flushed on admin writes.
 */
class PerfCacheTest extends TestCase
{
    public function test_homepage_caches_shared_data_and_renders_warm(): void
    {
        $code = \App\Models\Language::where('is_default', 1)->value('code');
        Cache::forget('frontend_shared:default');
        Cache::forget('frontend_shared:' . $code);

        $this->get('/')->assertOk();

        // The locale key is either ':default' (no locale set) or ':<default code>'
        // (change.lang sets the default locale). Either proves the composer cached.
        $this->assertTrue(
            Cache::has('frontend_shared:default') || Cache::has('frontend_shared:' . $code),
            'shared data should be cached after first render'
        );

        // Warm-cache path must still render correctly.
        $this->get('/')->assertOk();
    }

    public function test_flush_middleware_clears_cache_on_write(): void
    {
        Cache::put('frontend_shared:default', ['cached' => true], now()->addMinutes(10));

        $middleware = new FlushPublicCache();
        $middleware->handle(Request::create('/admin/anything', 'POST'), fn ($req) => response('ok'));

        $this->assertFalse(Cache::has('frontend_shared:default'), 'admin write should flush the shared cache');
    }

    public function test_safe_requests_do_not_flush_cache(): void
    {
        Cache::put('frontend_shared:default', ['cached' => true], now()->addMinutes(10));

        $middleware = new FlushPublicCache();
        $middleware->handle(Request::create('/admin/anything', 'GET'), fn ($req) => response('ok'));

        $this->assertTrue(Cache::has('frontend_shared:default'), 'a GET must not flush the cache');
    }
}
