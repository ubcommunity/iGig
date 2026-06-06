<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::create('job_seeker_profiles', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('user_id');
      $table->string('headline')->nullable();
      $table->longText('summary')->nullable();
      $table->text('desired_job_functions')->nullable();
      $table->text('industries')->nullable();
      $table->text('skills')->nullable();
      $table->string('experience_level')->nullable();
      $table->string('availability')->nullable();
      $table->string('salary_expectation')->nullable();
      $table->boolean('relocation_willingness')->default(false);
      $table->string('location')->nullable();
      $table->string('cv_file')->nullable();
      $table->longText('education')->nullable();
      $table->longText('work_history')->nullable();
      $table->longText('certifications')->nullable();
      $table->longText('portfolio_links')->nullable();
      $table->unsignedTinyInteger('completion_score')->default(0);
      $table->string('visibility_status', 50)->default('private');
      $table->string('review_status', 50)->default('draft');
      $table->boolean('partner_consent_granted')->default(false);
      $table->timestamp('partner_consent_at')->nullable();
      $table->string('partner_sync_status', 50)->default('not_ready');
      $table->timestamp('partner_last_sync_attempt_at')->nullable();
      $table->string('partner_external_reference')->nullable();
      $table->timestamps();

      $table->unique('user_id');
      $table->index(['review_status', 'partner_consent_granted']);
      $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
    });
  }

  public function down()
  {
    Schema::dropIfExists('job_seeker_profiles');
  }
};
