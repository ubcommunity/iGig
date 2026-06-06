<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::create('employer_profiles', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('user_id');
      $table->string('representative_position')->nullable();
      $table->boolean('hr_articles_opt_in')->default(false);
      $table->string('company_name');
      $table->string('industry')->nullable();
      $table->string('employee_count')->nullable();
      $table->string('employer_type')->nullable();
      $table->string('website')->nullable();
      $table->string('hear_about')->nullable();
      $table->string('contact_person')->nullable();
      $table->string('notification_email')->nullable();
      $table->string('country_code')->nullable();
      $table->string('company_phone')->nullable();
      $table->string('country')->nullable();
      $table->text('address')->nullable();
      $table->string('review_status', 50)->default('draft');
      $table->timestamps();

      $table->unique('user_id');
      $table->index(['industry', 'employer_type']);
      $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
    });
  }

  public function down()
  {
    Schema::dropIfExists('employer_profiles');
  }
};
