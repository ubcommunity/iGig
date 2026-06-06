<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Spec: job-seeker profiles are private — accessible only to the owner and
 * admins, never publicly. Guests must be redirected to authentication.
 */
class JobSeekerAccessTest extends TestCase
{
    public function test_guest_cannot_view_own_job_seeker_profile(): void
    {
        $this->get(route('user.job_seeker_profile.edit'))->assertRedirect();
    }

    public function test_guest_cannot_view_admin_job_seeker_profiles(): void
    {
        $this->get(route('admin.job_seeker_profiles.index'))->assertRedirect();
    }

    public function test_guest_cannot_view_own_employer_profile(): void
    {
        $this->get(route('user.employer_profile.edit'))->assertRedirect();
    }

    public function test_guest_cannot_view_admin_employer_profiles(): void
    {
        $this->get(route('admin.employer_profiles.index'))->assertRedirect();
    }

    public function test_guest_cannot_download_a_cv(): void
    {
        $this->get(route('user.job_seeker_profile.cv'))->assertRedirect();
        $this->get(route('admin.job_seeker_profiles.cv', ['id' => 1]))->assertRedirect();
    }
}
