<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
  {
    Schema::create('seller_user_links', function (Blueprint $table) {
      $table->id();
      $table->unsignedBigInteger('user_id');
      $table->unsignedBigInteger('seller_id');
      $table->string('status', 50)->default('active');
      $table->timestamp('auto_provisioned_at')->nullable();
      $table->timestamps();

      $table->unique('user_id');
      $table->unique('seller_id');
      $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
      $table->foreign('seller_id')->references('id')->on('sellers')->cascadeOnDelete();
    });
  }

  public function down()
  {
    Schema::dropIfExists('seller_user_links');
  }
};
