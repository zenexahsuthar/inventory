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
        Schema::create('payroll_salary_details', function (Blueprint $table) {
            $table->id();
            $table->integer('payroll_id')->index();
            $table->integer('emp_id')->index();
            $table->integer('field_id')->default(0);
            $table->integer('field_tpye')->default(0);
            $table->string('field_name',255)->nullable();
            $table->integer('field_value')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_salary_details');
    }
};
