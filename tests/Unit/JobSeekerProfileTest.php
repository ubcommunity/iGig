<?php

namespace Tests\Unit;

use App\Models\JobSeekerProfile;
use Tests\TestCase;

/**
 * Completion-score logic is pure (reads model attributes, no persistence),
 * so it is exercised without touching the database.
 */
class JobSeekerProfileTest extends TestCase
{
    public function test_empty_profile_scores_zero(): void
    {
        $profile = new JobSeekerProfile();

        $profile->recalculateCompletionScore();

        $this->assertSame(0, $profile->completion_score);
    }

    public function test_fully_completed_profile_scores_100(): void
    {
        $profile = new JobSeekerProfile([
            'headline'              => 'Senior Designer',
            'summary'               => 'Summary',
            'desired_job_functions' => 'Design',
            'industries'            => 'Tech',
            'skills'                => 'Figma',
            'experience_level'      => 'Senior',
            'availability'          => 'Immediate',
            'location'              => 'Nairobi',
            'cv_file'               => 'cv.pdf',
            'education'             => 'BSc',
            'work_history'          => '5 years',
        ]);

        $profile->recalculateCompletionScore();

        $this->assertSame(100, $profile->completion_score);
    }

    public function test_partial_profile_scores_between_zero_and_100(): void
    {
        $profile = new JobSeekerProfile([
            'headline' => 'Designer',
            'skills'   => 'Figma',
        ]);

        $profile->recalculateCompletionScore();

        $this->assertGreaterThan(0, $profile->completion_score);
        $this->assertLessThan(100, $profile->completion_score);
    }
}
