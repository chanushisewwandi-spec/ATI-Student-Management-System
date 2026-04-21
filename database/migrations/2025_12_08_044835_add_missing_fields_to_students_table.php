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
        Schema::table('students', function (Blueprint $table) {
            $table->string('contact_no', 15)->nullable()->after('email');
            $table->string('address', 255)->after('contact_no');
            $table->date('dob')->after('address');
            $table->enum('gender', ['Male', 'Female'])->after('dob');
            $table->date('enrollment_date')->after('gender');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['contact_no', 'address', 'dob', 'gender', 'enrollment_date']);
        });
    }
};
