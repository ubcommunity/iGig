<?php

namespace Tests\Feature;

use App\Http\Requests\User\SignupRequest;
use Tests\TestCase;

/**
 * Terms + privacy consent must be required on every signup mode, not just the
 * employer flow (previously gated with exclude_unless:profile_mode,employer).
 */
class SignupConsentTest extends TestCase
{
    public function test_consent_is_required_for_all_signup_modes(): void
    {
        $rules = (new SignupRequest())->rules();

        $this->assertSame('required|accepted', $rules['terms_accepted']);
        $this->assertSame('required|accepted', $rules['privacy_accepted']);
    }
}
