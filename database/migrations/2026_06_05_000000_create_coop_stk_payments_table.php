<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coop_stk_payments', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();        // our MessageReference
            $table->string('provider_reference')->nullable();
            $table->string('payment_for')->default('service'); // service | invoice
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('phone', 20);
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('amount_paid', 12, 2)->nullable();
            $table->string('currency', 8)->default('KES');
            $table->string('receipt_number')->nullable();
            $table->string('status')->default('initiated'); // initiated | pending | completed | failed
            $table->unsignedBigInteger('order_id')->nullable();   // ServiceOrder id
            $table->unsignedBigInteger('invoice_id')->nullable(); // Invoice id (membership)
            $table->string('callback_secret')->nullable();
            $table->longText('context')->nullable();         // serialized order/invoice context for settlement
            $table->longText('request_payload')->nullable();
            $table->longText('response_payload')->nullable();
            $table->longText('error_payload')->nullable();
            $table->timestamp('settled_at')->nullable();     // idempotency guard
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('payment_for');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coop_stk_payments');
    }
};
