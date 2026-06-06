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
        Schema::create('sections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->tinyInteger('service_category_section_status')->default(1);
            $table->unsignedTinyInteger('about_section_status')->default(1);
            $table->unsignedTinyInteger('features_section_status')->default(1);
            $table->unsignedTinyInteger('featured_services_section_status')->default(1);
            $table->unsignedTinyInteger('testimonials_section_status')->default(1);
            $table->unsignedTinyInteger('blog_section_status')->default(1);
            $table->unsignedTinyInteger('partners_section_status')->default(1);
            $table->unsignedTinyInteger('featured_products_section_status')->default(1);
            $table->unsignedTinyInteger('newsletter_section_status')->default(1);
            $table->unsignedTinyInteger('footer_section_status')->default(1);
            $table->integer('cta_section_status')->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
