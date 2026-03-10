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
        Schema::table('schools', function (Blueprint $table) {
            $table->string('motto')->nullable()->after('logo');
            $table->string('address')->nullable()->after('motto');
            $table->string('phone')->nullable()->after('address');
            $table->string('email')->nullable()->after('phone');
            $table->string('subject_teaching_type')->nullable()->comment('to know whether the primary runs on subject teaching ')
              ->after('email');
            $table->string('principal_name')->nullable()->after('subject_teaching_type');
            $table->string('principal_email')->nullable()->after('principal_name');
            $table->string('principal_phone')->nullable()->after('principal_email');
            $table->string('founded_year')->nullable()->after('principal_phone');
            $table->text('description')->nullable()->after('founded_year');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schools', function (Blueprint $table) {
            $table->dropColumn([
                'motto',
                'address',
                'phone',
                'email',
                'subject_teaching_type',
                'principal_name',
                'principal_email',
                'principal_phone',
                'founded_year',
                'description'
            ]);
        });
    }
};
