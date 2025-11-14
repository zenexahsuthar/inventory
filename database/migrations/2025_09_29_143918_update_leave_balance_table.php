<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        //  Schema::table('leave_balances', function (Blueprint $table) {
        //     // $table->dropColumn('end_date');
        //     // $table->date('end_date')->nullable()->after('leave_day');
        //     //  $table->dropColumn('leave_date');
        //     // $table->date('start_date')->nullable()->after('debit');
        //     // $table->dropColumn('apprived_at');
        //     // $table->date('apprived_at')->nullable()->after('approved_by');
        //     $table->json('day_log')->nullable()->after('remark');
        //  });
    }

    public function down(): void
    {
    }
};
