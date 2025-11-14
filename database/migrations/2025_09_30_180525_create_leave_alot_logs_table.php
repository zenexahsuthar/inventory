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
        Schema::dropIfExists('leave_alot_logs');
        Schema::create('leave_alot_logs', function (Blueprint $table) {
            $table->id();
            $table->date("date");
            $table->date("txn_type");
            $table->string("leave_type");
            $table->float("credit");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_alot_logs');
    }
};
