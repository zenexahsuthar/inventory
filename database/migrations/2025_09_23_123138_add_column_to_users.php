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
        Schema::table('users', function (Blueprint $table) {
            $table->date('doj')->nullable()->after('user_type');
            $table->date('dob')->nullable()->after('doj');
            $table->renameColumn('name', 'first_name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('personal_email')->after('dob');
            $table->integer('emg_contact')->after('personal_email');
            $table->string('address')->after('emg_contact');
            $table->string('van_no')->after('address');
            $table->string('bank_name')->after('van_no');
            $table->integer('account_number')->after('bank_name');
            $table->string('ifsc_code')->after('account_number');
            $table->string('account_holder')->after('ifsc_code');
            $table->string('blood_group')->after('account_holder');
            $table->string('designation')->after('blood_group');
            $table->integer('department_id')->after('designation');
            $table->integer('shift_id')->after('department_id');
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
