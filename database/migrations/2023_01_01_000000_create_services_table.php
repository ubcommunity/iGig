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
        Schema::create('services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('seller_id')->nullable()->default(0);
            $table->string('thumbnail_image');
            $table->text('slider_images');
            $table->string('video_preview_link')->nullable();
            $table->string('live_demo_link')->nullable();
            $table->unsignedTinyInteger('quote_btn_status')->nullable();
            $table->unsignedTinyInteger('service_status');
            $table->string('is_featured', 5)->default('no');
            $table->decimal('average_rating', 4)->unsigned()->default(0);
            $table->decimal('package_lowest_price')->unsigned()->nullable();
            $table->text('skills')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
