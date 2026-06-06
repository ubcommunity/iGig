<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->string('verification_status', 20)->default('unverified')->after('status');
            $table->string('verification_id_type', 50)->nullable()->after('verification_status');
            $table->string('verification_document')->nullable()->after('verification_id_type');
            $table->text('verification_note')->nullable()->after('verification_document');
            $table->timestamp('verification_submitted_at')->nullable()->after('verification_note');
            $table->timestamp('verified_at')->nullable()->after('verification_submitted_at');
            $table->index('verification_status');
        });
    }

    public function down(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropIndex(['verification_status']);
            $table->dropColumn([
                'verification_status',
                'verification_id_type',
                'verification_document',
                'verification_note',
                'verification_submitted_at',
                'verified_at',
            ]);
        });
    }
};
