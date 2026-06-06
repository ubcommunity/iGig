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
        Schema::create('service_contents', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('language_id');
            $table->unsignedBigInteger('service_category_id');
            $table->unsignedBigInteger('service_subcategory_id')->nullable();
            $table->unsignedBigInteger('service_id');
            $table->bigInteger('form_id')->nullable();
            $table->string('title');
            $table->string('slug');
            $table->longText('description');
            $table->string('tags')->nullable();
            $table->text('skills')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_contents');
    }
};
