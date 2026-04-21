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
        Schema::table('subjects', function (Blueprint $table) {
        // පරණ foreign key එක අයින් කරන්න
        $table->dropForeign(['teacher_id']);

        // අලුත් එක teachers table එකට සම්බන්ධ කරන්න
        $table->foreign('teacher_id')
              ->references('id')
              ->on('teachers')
              ->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
