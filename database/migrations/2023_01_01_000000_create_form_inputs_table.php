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
        Schema::create('form_inputs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('form_id')->nullable();
            $table->unsignedTinyInteger('type')->comment('1 - Text Field, 2 - Number Field, 3 - Select, 4 - Checkbox, 5 - Textarea Field, 6 - Datepicker, 7 - Timepicker, 8 - File');
            $table->string('label');
            $table->string('placeholder')->nullable();
            $table->string('name');
            $table->unsignedTinyInteger('is_required')->comment('0 - not required, 1 - required');
            $table->text('options')->nullable();
            $table->decimal('file_size', 11)->unsigned()->nullable();
            $table->unsignedInteger('order_no')->default(0)->comment('default value 0 means, this input field has created just now and it has not sorted yet.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_inputs');
    }
};
