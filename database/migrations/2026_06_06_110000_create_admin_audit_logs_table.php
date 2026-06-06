<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::create('admin_audit_logs', function (Blueprint $table) {
      $table->id();
      // Nullable + username snapshot so the trail survives the admin being deleted.
      $table->unsignedBigInteger('admin_id')->nullable()->index();
      $table->string('admin_username')->nullable();
      $table->string('action')->nullable();        // route name, when available
      $table->string('method', 10)->nullable();
      $table->string('url', 2048)->nullable();
      $table->unsignedSmallInteger('status_code')->nullable();
      $table->string('ip_address', 45)->nullable();
      $table->string('user_agent', 512)->nullable();
      $table->timestamp('created_at')->nullable()->index();
    });
  }

  public function down()
  {
    Schema::dropIfExists('admin_audit_logs');
  }
};
