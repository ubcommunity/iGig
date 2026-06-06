<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::table('users', function (Blueprint $table) {
      $table->text('profile_modes')->nullable()->after('provider_id');
      $table->string('active_profile_mode', 50)->nullable()->after('profile_modes');
    });
  }

  public function down()
  {
    Schema::table('users', function (Blueprint $table) {
      $table->dropColumn(['profile_modes', 'active_profile_mode']);
    });
  }
};
