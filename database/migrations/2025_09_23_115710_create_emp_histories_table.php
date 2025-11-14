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
        Schema::create('emp_histories', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger("type")->default(0); // 0 for education 1 for experience
            $table->string("org_name");
            $table->date("start");
            $table->date("end");
             $table->string("position");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emp_histories');
    }
};
