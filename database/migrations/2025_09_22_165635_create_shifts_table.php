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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string("shift_name");
            $table->string("start_time");
            $table->string("end_time");
            $table->string("is_multiday")->default(0);
            $table->string("break1_start");
            $table->string("break1_end");
            $table->string("break2_start");
            $table->string("break2_end");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
