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
        Schema::create('service_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->bigInteger('seller_id')->nullable();
            $table->string('order_number');
            $table->string('name');
            $table->string('email_address');
            $table->text('informations')->nullable();
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('package_id')->nullable();
            $table->bigInteger('seller_membership_id')->nullable();
            $table->decimal('package_price')->unsigned()->nullable();
            $table->text('addons')->nullable();
            $table->decimal('addon_price')->unsigned()->nullable();
            $table->decimal('grand_total')->unsigned()->nullable();
            $table->float('tax_percentage', null, 0)->nullable()->default(0);
            $table->float('tax', null, 0)->nullable()->default(0);
            $table->string('currency_text')->nullable();
            $table->string('currency_text_position')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->string('currency_symbol_position')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('gateway_type')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('order_status')->nullable();
            $table->string('receipt')->nullable();
            $table->string('invoice')->nullable();
            $table->integer('raise_status')->nullable()->default(0)->comment('0=none, 1 = raised, 2=completed, 3=rejected');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_orders');
    }
};
