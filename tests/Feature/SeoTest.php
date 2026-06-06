<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * SEO surfaces: a real XML sitemap, a robots.txt that references it, and
 * social/structured-data tags in the homepage head.
 */
class SeoTest extends TestCase
{
    public function test_sitemap_is_served_as_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $response->assertSee('<urlset', false);
    }

    public function test_robots_txt_references_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap:', false);
    }

    public function test_homepage_head_has_canonical_og_and_json_ld(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('rel="canonical"', false);
        $response->assertSee('og:title', false);
        $response->assertSee('application/ld+json', false);
    }
}
