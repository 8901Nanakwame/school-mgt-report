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
//                 schema::table('schoolclasses', function (Blueprint $table) {
// $table->string('grade_type')->after('schools_id') ->comment('if a class primary=1   jhs =2 and secondary=3 ')  ->nullable();
//                 });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    //    schema::table('schoolclasses', function (Blueprint $table) {
    //    $table-> dropColumn('grade_type');
    //           });
    }
};
