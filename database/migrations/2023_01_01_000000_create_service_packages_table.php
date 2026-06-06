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
        Schema::create('service_packages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('language_id');
            $table->unsignedBigInteger('service_id');
            $table->string('name');
            $table->decimal('current_price')->unsigned();
            $table->decimal('previous_price')->unsigned()->nullable();
            $table->unsignedInteger('delivery_time')->nullable();
            $table->unsignedInteger('number_of_revision')->nullable();
            $table->text('features');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};
