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
        Schema::table('footer_contents', function (Blueprint $table) {
            $table->foreign(['language_id'], 'footer_texts_language_id_foreign')->references(['id'])->on('languages')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('footer_contents', function (Blueprint $table) {
            $table->dropForeign('footer_texts_language_id_foreign');
        });
    }
};
