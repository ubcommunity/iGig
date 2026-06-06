<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Job-seeker CVs are PII and must never live in the public web root. They are
 * stored on the private 'local' disk (storage/app) and served only through the
 * authorized download route to the owner (or an admin).
 */
class CvPrivacyTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser(): User
    {
        $token = Str::random(8);

        return User::create([
            'first_name'    => 'Test',
            'last_name'     => 'User',
            'username'      => 'cv_' . $token,
            'email_address' => 'cv_' . $token . '@example.com',
            'phone_number'  => '+254700000000',
            'password'      => Hash::make('secret-password'),
            'status'        => 1,
        ]);
    }

    public function test_uploaded_cv_is_stored_privately_and_downloadable_by_owner(): void
    {
        Storage::fake('local');
        $user = $this->makeUser();

        $this->actingAs($user, 'web')
            ->post(route('user.job_seeker_profile.update'), [
                'cv_file' => UploadedFile::fake()->create('resume.pdf', 200, 'application/pdf'),
            ])
            ->assertRedirect();

        $profile = $user->jobSeekerProfile()->first();
        $this->assertNotEmpty($profile->cv_file, 'CV filename should be saved on the profile');

        // Stored on the private disk, under storage/app — not the public web root.
        Storage::disk('local')->assertExists('job-seeker-cvs/' . $profile->cv_file);

        // Owner can retrieve it through the authorized route.
        $this->actingAs($user, 'web')
            ->get(route('user.job_seeker_profile.cv'))
            ->assertOk();
    }
}
