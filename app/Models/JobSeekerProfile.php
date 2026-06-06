<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSeekerProfile extends Model
{
  use HasFactory;

  protected $guarded = [];

  protected $casts = [
    'relocation_willingness' => 'boolean',
    'partner_consent_granted' => 'boolean',
    'partner_consent_at' => 'datetime',
    'partner_last_sync_attempt_at' => 'datetime',
  ];

  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function recalculateCompletionScore()
  {
    $fields = [
      'headline',
      'summary',
      'desired_job_functions',
      'industries',
      'skills',
      'experience_level',
      'availability',
      'location',
      'cv_file',
      'education',
      'work_history',
    ];

    $completed = 0;
    foreach ($fields as $field) {
      if (!empty($this->{$field})) {
        $completed++;
      }
    }

    $this->completion_score = (int) round(($completed / count($fields)) * 100);
    return $this;
  }
}
