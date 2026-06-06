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
        Schema::create('service_categories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('language_id')->index('service_categories_language_id_foreign');
            $table->string('image');
            $table->string('name');
            $table->string('slug');
            $table->unsignedTinyInteger('status');
            $table->unsignedMediumInteger('serial_number');
            $table->string('is_featured', 5)->default('no');
            $table->integer('add_to_menu')->nullable()->default(0)->comment('1=added, 0 = none');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_categories');
    }
};
