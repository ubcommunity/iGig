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
        Schema::create('seos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('language_id')->index('seos_language_id_foreign');
            $table->string('meta_keyword_home')->nullable();
            $table->text('meta_description_home')->nullable();
            $table->string('meta_keyword_services')->nullable();
            $table->text('meta_description_services')->nullable();
            $table->string('meta_keyword_products')->nullable();
            $table->text('meta_description_products')->nullable();
            $table->string('meta_keyword_cart')->nullable();
            $table->text('meta_description_cart')->nullable();
            $table->string('meta_keyword_blog')->nullable();
            $table->text('meta_description_blog')->nullable();
            $table->string('meta_keyword_faq')->nullable();
            $table->text('meta_description_faq')->nullable();
            $table->string('meta_keyword_contact')->nullable();
            $table->text('meta_description_contact')->nullable();
            $table->string('meta_keyword_customer_login')->nullable();
            $table->text('meta_description_customer_login')->nullable();
            $table->string('meta_keyword_customer_signup')->nullable();
            $table->text('meta_description_customer_signup')->nullable();
            $table->string('meta_keyword_customer_forget_password')->nullable();
            $table->text('meta_description_customer_forget_password')->nullable();
            $table->timestamps();
            $table->string('meta_keyword_checkout')->nullable();
            $table->text('meta_description_checkout')->nullable();
            $table->string('meta_keyword_aboutus')->nullable();
            $table->text('meta_description_aboutus')->nullable();
            $table->string('meta_keyword_service_order')->nullable();
            $table->text('meta_description_service_order')->nullable();
            $table->string('meta_keyword_invoice_payment')->nullable();
            $table->text('meta_description_invoice_payment')->nullable();
            $table->text('seller_page_meta_keywords')->nullable();
            $table->text('seller_page_meta_description')->nullable();
            $table->text('meta_keyword_seller_login')->nullable();
            $table->text('meta_description_seller_login')->nullable();
            $table->text('meta_keyword_seller_signup')->nullable();
            $table->text('meta_description_seller_signup')->nullable();
            $table->text('meta_keyword_seller_forget_password')->nullable();
            $table->text('meta_description_seller_forget_password')->nullable();
            $table->text('pricing_page_meta_keywords')->nullable();
            $table->text('pricing_page_meta_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seos');
    }
};
