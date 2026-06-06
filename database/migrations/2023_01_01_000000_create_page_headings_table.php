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
        Schema::create('page_headings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('language_id')->index('page_headings_language_id_foreign');
            $table->string('blog_page_title');
            $table->string('post_details_page_title');
            $table->string('contact_page_title');
            $table->string('error_page_title');
            $table->string('faq_page_title');
            $table->string('forget_password_page_title');
            $table->string('login_page_title');
            $table->string('signup_page_title');
            $table->string('services_page_title');
            $table->string('service_details_page_title');
            $table->timestamps();
            $table->string('about_us_page_title')->nullable();
            $table->string('seller_page_title')->nullable();
            $table->string('seller_login_page_title')->nullable();
            $table->string('seller_signup_page_title')->nullable();
            $table->string('seller_forget_password_page_title')->nullable();
            $table->string('pricing_page_title')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_headings');
    }
};
