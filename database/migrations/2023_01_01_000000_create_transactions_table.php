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
        Schema::create('transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('transcation_id')->nullable();
            $table->bigInteger('order_id')->nullable();
            $table->integer('transcation_type')->nullable()->comment('1=service order, 2=Withdraw, 3= balance add, 4 = balance subtract, 5 = pacakge purchase');
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('seller_id')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('payment_method')->nullable();
            $table->double('grand_total', 8, 2)->nullable();
            $table->float('tax')->nullable()->default(0);
            $table->double('pre_balance', 8, 2)->nullable();
            $table->double('after_balance', 8, 2)->nullable();
            $table->string('gateway_type')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->string('currency_symbol_position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
