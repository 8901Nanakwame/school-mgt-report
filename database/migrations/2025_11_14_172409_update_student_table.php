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
        schema::table('students', function (Blueprint $table){
            $table->integer('total_scores')->after('other_name')->nullable();
            $table->string('position')->after('other_name')->nullable();;
        });

        schema::table('scores', function (Blueprint $table){
            $table->integer('total_scores')->after('subjects_id')->nullable();
            $table->string('position')->after('total_scores')->nullable();;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        schema::table('students', function (Blueprint $table){
            $table->dropColumn('total_scores');
            $table->dropColumn('position');
        });

        schema::table('scores', function (Blueprint $table){
            $table->dropColumn('total_scores');
            $table->dropColumn('position');
        });
    }
};
