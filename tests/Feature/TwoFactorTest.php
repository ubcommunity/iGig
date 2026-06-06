<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Services\TwoFactor\TotpService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Admin two-factor authentication: the TOTP primitive, the login challenge, and
 * the payout step-up gate. Uses DatabaseTransactions since it creates an admin.
 */
class TwoFactorTest extends TestCase
{
    use DatabaseTransactions;

    private function currentCode(TotpService $totp, string $secret): string
    {
        // Derive the code for the active counter via the same private routine,
        // so the test exercises verify() without depending on wall-clock timing.
        $ref = new \ReflectionClass($totp);
        $decode = $ref->getMethod('base32Decode');
        $codeFor = $ref->getMethod('codeForCounter');

        $key = $decode->invoke($totp, $secret);

        return $codeFor->invoke($totp, $key, (int) floor(time() / 30));
    }

    private function makeTwoFactorAdmin(string $secret, array $recovery = []): Admin
    {
        return Admin::create([
            'role_id' => null, // super admin (bypasses permission middleware)
            'first_name' => 'Two',
            'last_name' => 'Factor',
            'username' => 'qa_2fa_'.uniqid(),
            'email' => 'qa_2fa_'.uniqid().'@example.test',
            'password' => Hash::make('Password123'),
            'status' => 1,
            // Raw values — the model's encrypted casts handle encryption on save.
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => $recovery,
            'two_factor_confirmed_at' => now(),
        ]);
    }

    public function test_totp_accepts_current_code_and_rejects_stale_one(): void
    {
        $totp = new TotpService();
        $secret = $totp->generateSecret();

        $this->assertTrue($totp->verify($secret, $this->currentCode($totp, $secret)));

        // A code from 10 periods away is outside the +/-1 window.
        $ref = new \ReflectionClass($totp);
        $decode = $ref->getMethod('base32Decode');
        $codeFor = $ref->getMethod('codeForCounter');
        $stale = $codeFor->invoke($totp, $decode->invoke($totp, $secret), (int) floor(time() / 30) + 10);

        $this->assertFalse($totp->verify($secret, $stale));
    }

    public function test_login_with_2fa_requires_the_second_factor(): void
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();
        $admin = $this->makeTwoFactorAdmin($secret);

        // Correct password alone does not authenticate — it routes to the challenge.
        $this->post(route('admin.auth'), [
            'username' => $admin->username,
            'password' => 'Password123',
        ])->assertRedirect(route('admin.2fa.challenge'));
        $this->assertGuest('admin');

        // A wrong code keeps them out.
        $this->post(route('admin.2fa.verify'), ['code' => '000001'])
            ->assertRedirect(route('admin.2fa.challenge'));
        $this->assertGuest('admin');

        // The current code completes the login.
        $this->post(route('admin.2fa.verify'), ['code' => $this->currentCode($totp, $secret)])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated('admin');
    }

    public function test_recovery_code_is_single_use(): void
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();
        $admin = $this->makeTwoFactorAdmin($secret, ['ABCD1234-EFGH5678']);

        $this->post(route('admin.auth'), [
            'username' => $admin->username,
            'password' => 'Password123',
        ]);

        $this->post(route('admin.2fa.verify'), ['code' => 'abcd1234-efgh5678'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated('admin');

        $this->assertEmpty($admin->fresh()->two_factor_recovery_codes);
    }

    public function test_payout_approval_demands_a_step_up_for_2fa_admin(): void
    {
        $totp = app(TotpService::class);
        $secret = $totp->generateSecret();
        $admin = $this->makeTwoFactorAdmin($secret);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.witdraw.approve_withdraw', ['id' => 1]))
            ->assertRedirect(route('admin.2fa.step_up'));
    }
}
