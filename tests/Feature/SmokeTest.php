<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Route-level smoke tests covering the public, auth and admin entry points
 * exercised in the manual QA review. These hit the configured database
 * (read-only GET requests) and guard against regressions from dependency
 * upgrades and seed-script changes.
 */
class SmokeTest extends TestCase
{
    /** Public pages that should render successfully (HTTP 200). */
    public static function publicPages(): array
    {
        return [
            'home'                  => ['/'],
            'services'              => ['/services'],
            'talents'               => ['/talents'],
            'blog'                  => ['/blog'],
            'about'                 => ['/about'],
            'pricing'               => ['/pricing'],
        ];
    }

    /** Multi-mode signup forms live under /user/signup/{mode}. */
    public static function signupModes(): array
    {
        return [
            'job-seeker'     => ['job-seeker'],
            'gig-freelancer' => ['gig-freelancer'],
            'both'           => ['both'],
            'employer'       => ['employer'],
        ];
    }

    /** Auth / panel entry points that should render their login or signup screen. */
    public static function authPages(): array
    {
        return [
            'admin login'  => ['/admin'],
            'user login'   => ['/user/login'],
            'user signup'  => ['/user/signup'],
            'seller login' => ['/seller/login'],
        ];
    }

    /**
     * @dataProvider publicPages
     */
    public function test_public_page_renders(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    /**
     * @dataProvider authPages
     */
    public function test_auth_page_renders(string $uri): void
    {
        $response = $this->get($uri);
        $this->assertContains(
            $response->getStatusCode(),
            [200, 302],
            "Expected {$uri} to render (200) or redirect (302), got {$response->getStatusCode()}"
        );
    }

    /**
     * The signup form for each mode must render its real content (not the empty
     * fallback response that a wrong path like /signup/{mode} returns).
     *
     * @dataProvider signupModes
     */
    public function test_signup_form_renders(string $mode): void
    {
        $response = $this->get("/user/signup/{$mode}");
        $response->assertOk();
        $this->assertStringContainsString(
            'terms_accepted',
            $response->getContent(),
            "Signup form for {$mode} did not render its consent field (empty/fallback response?)."
        );
    }

    public function test_unknown_route_returns_404(): void
    {
        $this->get('/this-route-should-not-exist-' . uniqid())->assertNotFound();
    }

    public function test_legacy_sellers_redirects_to_talents(): void
    {
        $this->get('/sellers')->assertRedirect('/talents');
    }
}
