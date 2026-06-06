<?php

namespace Tests\Feature;

use App\Models\EmployerProfile;
use App\Models\JobSeekerProfile;
use App\Models\Seller;
use App\Models\SellerInfo;
use App\Models\SellerUserLink;
use App\Models\User;
use App\Services\ProfileModeService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Covers the spec's signup/provisioning Test Plan at the service layer
 * (the HTTP signup endpoint depends on live DNS validation + reCAPTCHA + mail
 * templates, so the canonical mode-provisioning logic is tested directly).
 *
 * Uses DatabaseTransactions: the app installs via SQL dump (no full migration
 * set for RefreshDatabase), so each test runs in a transaction that rolls back.
 */
class ProfileModeServiceTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(): User
    {
        $token = Str::random(8);

        return User::create([
            'first_name'    => 'Test',
            'last_name'     => 'User',
            'username'      => 'test_' . $token,
            'email_address' => 'test_' . $token . '@example.com',
            'phone_number'  => '+254700000000',
            'password'      => Hash::make('secret-password'),
            'status'        => 1,
        ]);
    }

    public function test_job_seeker_only_creates_profile_and_no_seller(): void
    {
        $user = $this->makeUser();

        (new ProfileModeService())->enableModes($user, ProfileModeService::JOB_SEEKER);

        $this->assertTrue(
            JobSeekerProfile::where('user_id', $user->id)->exists(),
            'Job seeker profile should be created'
        );
        $this->assertFalse(
            SellerUserLink::where('user_id', $user->id)->exists(),
            'Job-seeker-only signup must NOT provision a seller'
        );
    }

    public function test_gig_freelancer_provisions_seller_link_and_info(): void
    {
        $user = $this->makeUser();

        (new ProfileModeService())->enableModes($user, ProfileModeService::GIG_FREELANCER, 'secret-password');

        $link = SellerUserLink::where('user_id', $user->id)->first();
        $this->assertNotNull($link, 'Gig freelancer signup must create a seller_user_link');
        $this->assertTrue(Seller::whereKey($link->seller_id)->exists(), 'Linked seller record should exist');
        $this->assertTrue(
            SellerInfo::where('seller_id', $link->seller_id)->exists(),
            'Seller info rows should be seeded'
        );
        $this->assertFalse(
            JobSeekerProfile::where('user_id', $user->id)->exists(),
            'Gig-only signup must NOT create a job seeker profile'
        );
    }

    public function test_both_creates_all_linked_records_once(): void
    {
        $user = $this->makeUser();

        (new ProfileModeService())->enableModes($user, 'both', 'secret-password');

        $this->assertTrue(JobSeekerProfile::where('user_id', $user->id)->exists());
        $this->assertSame(1, SellerUserLink::where('user_id', $user->id)->count());

        $modes = $user->fresh()->profile_modes;
        $this->assertContains(ProfileModeService::JOB_SEEKER, $modes);
        $this->assertContains(ProfileModeService::GIG_FREELANCER, $modes);
    }

    public function test_employer_mode_creates_employer_profile_only(): void
    {
        $user = $this->makeUser();

        (new ProfileModeService())->enableModes($user, ProfileModeService::EMPLOYER);

        $this->assertTrue(
            EmployerProfile::where('user_id', $user->id)->exists(),
            'Employer mode should create an employer profile'
        );
        $this->assertFalse(SellerUserLink::where('user_id', $user->id)->exists());
        $this->assertFalse(JobSeekerProfile::where('user_id', $user->id)->exists());
    }

    public function test_re_enabling_gig_does_not_duplicate_seller(): void
    {
        $user = $this->makeUser();
        $service = new ProfileModeService();

        $service->enableModes($user, ProfileModeService::GIG_FREELANCER, 'secret-password');
        $service->enableModes($user->fresh(), ProfileModeService::GIG_FREELANCER, 'secret-password');

        $this->assertSame(
            1,
            SellerUserLink::where('user_id', $user->id)->count(),
            'Re-enabling gig mode must not create a second seller link'
        );
    }
}
