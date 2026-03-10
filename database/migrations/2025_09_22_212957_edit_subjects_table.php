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
                schema::table('subjects', function (Blueprint $table) {
  $table-> foreignIdFor(\App\Models\teachers::class)->after('schools_id')->nullable()->constrained()->cascadeOnDelete();

        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
            Schema::table('subjects', function (Blueprint $table) {
                $table->dropForeign(['teachers_id']);
                $table->dropColumn('teachers_id');
            });
    }
};
