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
        Schema::create('payroll_details', function (Blueprint $table) {
            $table->id();
            $table->integer('payroll_id')->index();
            $table->integer('emp_id')->index();
            $table->string('month',7);
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('working_day');
            $table->integer('paid_day');
            $table->integer('unpaid_day');
            $table->integer('off_day');
            $table->decimal('earning',10,2)->default(0);
            $table->decimal('deduction',10,2)->default(0);
            $table->decimal('netpay',10,2)->default(0);
            $table->integer('status')->default(0)->comment('0=pending,1=approved,2=paid')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_details');
    }
};
