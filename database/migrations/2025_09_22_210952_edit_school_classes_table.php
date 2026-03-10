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
        //

        schema::table('schoolclasses', function (Blueprint $table) {
            $table->foreignIdFor(\App\Models\teachers::class)->nullable()->after('schools_id')->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\grade_type::class)->after('teachers_id')->nullable()->constrained()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schoolclasses', function (Blueprint $table) {
            $table->dropForeign(['teachers_id']);
            $table->dropColumn('teachers_id');
            $table->dropForeign(['grade_type_id']);
            $table->dropColumn(['grade_type_id']);
        });
    }
};
