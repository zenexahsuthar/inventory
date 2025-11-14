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
        Schema::dropIfExists('leave_balances');
        Schema::create('leave_balances', function (Blueprint $table) {
            $table->id();
            $table->integer("emp_id");
            $table->integer("txn_type")->default(0); // 0 for debit 1 for credit
            $table->tinyInteger("leave_type")->default(0); // 0 : unpaid | 1 earn | 2 casual | 3 sick
            $table->float("credit")->default(0);
            $table->float("debit")->default(0);
            $table->date("start_date")->nullable();
            $table->float("leave_day")->default(0);
            $table->date("end_date")->nullable();
            $table->integer("status");
            $table->integer("approved_by")->default(0);
            $table->date("approved_at")->nullable();
            $table->json('day_log')->nullable()->after('remark');
            $table->string("remark");
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('leave_balances');
    }
};
