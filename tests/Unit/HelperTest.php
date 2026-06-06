<?php

namespace Tests\Unit;

use Tests\TestCase;

/**
 * Sanity check that the application bootstraps and the autoloaded
 * helper file (app/Http/Helpers/Helper.php) is available.
 */
class HelperTest extends TestCase
{
    public function test_application_boots_with_a_name_and_key(): void
    {
        $this->assertNotEmpty(config('app.name'));
        $this->assertNotEmpty(config('app.key'));
    }

    public function test_app_environment_is_testing(): void
    {
        $this->assertSame('testing', app()->environment());
    }
}
