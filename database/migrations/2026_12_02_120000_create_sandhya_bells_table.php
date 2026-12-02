<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sandhya_bells', function (Blueprint $table) {
            $table->id();
            $table->string('prayer_name');
            $table->date('kept_on')->nullable();
            $table->string('place_name');
            $table->boolean('lamp_lit')->default(false);
            $table->string('watch');
            $table->unsignedInteger('minutes')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sandhya_bells');
    }
};
