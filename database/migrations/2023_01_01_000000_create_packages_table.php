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
        Schema::create('packages', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->double('price', null, 0)->default(0);
            $table->string('term')->nullable();
            $table->integer('number_of_service_add')->nullable()->default(0);
            $table->integer('number_of_service_featured')->nullable()->default(0);
            $table->integer('number_of_form_add')->nullable()->default(0);
            $table->integer('number_of_service_order')->default(0);
            $table->integer('live_chat_status')->nullable()->default(0);
            $table->integer('qr_builder_status')->nullable()->default(0);
            $table->integer('qr_code_save_limit')->nullable()->default(0);
            $table->longText('custom_features')->nullable();
            $table->integer('is_trial')->nullable();
            $table->integer('recommended')->nullable()->default(0);
            $table->integer('trial_days')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
