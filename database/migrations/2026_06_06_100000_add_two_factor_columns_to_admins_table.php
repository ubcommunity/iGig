<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::table('admins', function (Blueprint $table) {
      // Encrypted at the application layer (see Admin model casts).
      $table->text('two_factor_secret')->nullable()->after('password');
      $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
      // Null until the admin confirms a first code; doubles as the enabled flag.
      $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
    });
  }

  public function down()
  {
    Schema::table('admins', function (Blueprint $table) {
      $table->dropColumn(['two_factor_secret', 'two_factor_recovery_codes', 'two_factor_confirmed_at']);
    });
  }
};
