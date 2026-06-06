<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Authenticated rendering of the self-service profile screens — confirms the
 * employer/job-seeker profile pages actually render (and auto-provision their
 * profile row) for a logged-in user, not just that guests are redirected.
 */
class ProfileScreensTest extends TestCase
{
    use DatabaseTransactions;

    private function actingUser(): User
    {
        $token = Str::random(8);

        $user = User::create([
            'first_name'    => 'Test',
            'last_name'     => 'User',
            'username'      => 'screen_' . $token,
            'email_address' => 'screen_' . $token . '@example.com',
            'phone_number'  => '+254700000000',
            'password'      => Hash::make('secret-password'),
            'status'        => 1,
        ]);

        return $user;
    }

    public function test_user_can_open_employer_profile_screen(): void
    {
        $this->actingAs($this->actingUser(), 'web')
            ->get(route('user.employer_profile.edit'))
            ->assertOk()
            ->assertSee('Employer / Company Profile');
    }

    public function test_user_can_open_job_seeker_profile_screen(): void
    {
        $this->actingAs($this->actingUser(), 'web')
            ->get(route('user.job_seeker_profile.edit'))
            ->assertOk()
            ->assertSee('Private Resume Profile');
    }
}
