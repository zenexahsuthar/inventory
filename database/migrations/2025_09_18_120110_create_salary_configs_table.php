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
        Schema::dropIfExists('salary_configs');
        Schema::create('salary_configs', function (Blueprint $table) {
            $table->id();
            $table->string("field_name");
            $table->tinyInteger("field_type");
            $table->tinyInteger("value_type");
            $table->float("value");
            $table->tinyInteger("is_affected");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_configs');
    }
};
