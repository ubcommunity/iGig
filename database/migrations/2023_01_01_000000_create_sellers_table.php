<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sellers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('photo')->nullable();
            $table->string('email')->nullable();
            $table->string('recipient_mail')->nullable();
            $table->string('phone')->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->integer('status')->nullable()->default(0);
            $table->double('amount', 8, 2)->nullable()->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('avg_rating')->nullable();
            $table->tinyInteger('show_email_addresss')->nullable()->default(1);
            $table->tinyInteger('show_phone_number')->nullable()->default(1);
            $table->tinyInteger('show_contact_form')->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};
