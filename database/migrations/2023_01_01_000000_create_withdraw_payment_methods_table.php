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
        Schema::create('withdraw_payment_methods', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->double('min_limit', 8, 2)->nullable();
            $table->double('max_limit', 8, 2)->nullable();
            $table->string('name')->nullable();
            $table->integer('status')->default(1);
            $table->float('fixed_charge')->nullable()->default(0);
            $table->float('percentage_charge')->nullable()->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdraw_payment_methods');
    }
};
