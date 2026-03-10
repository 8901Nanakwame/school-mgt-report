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

        schema::table('students', function (Blueprint $table) {
            $table->string('attendance')->after('schoolclasses_id')->nullable();
            $table->string('conduct')->after('attendance')->nullable();
            $table->string('attitude')->after('conduct')->nullable();
            $table->string('interest')->after('attitude')->nullable();
            $table->string('teacher_remarks')->after('interest')->nullable();
            $table->string('promoted')->after('teacher_remarks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        schema::table('students', function (Blueprint $table) {
            $table->dropColumn('attendance');
            $table->dropColumn('conduct');
            $table->dropColumn('attitude');
            $table->dropColumn('interest');
            $table->dropColumn('teacher_remarks');
            $table->dropColumn('promoted');

        });
    }
};
