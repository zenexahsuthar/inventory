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
        Schema::dropIfExists('salary_structures');
        Schema::create('salary_structures', function (Blueprint $table) {
            $table->id();
            $table->integer("emp_id");
            $table->integer("field_id");
            $table->tinyInteger("field_type");
            $table->tinyInteger("amount_type");
            $table->float("percentage");
            $table->float("amount");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_structures');
    }
};
