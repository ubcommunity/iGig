<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_orders', function (Blueprint $table) {
            $table->text('dispute_reason')->nullable()->after('raise_status');
            $table->text('dispute_resolution')->nullable()->after('dispute_reason');
        });
    }

    public function down(): void
    {
        Schema::table('service_orders', function (Blueprint $table) {
            $table->dropColumn(['dispute_reason', 'dispute_resolution']);
        });
    }
};
