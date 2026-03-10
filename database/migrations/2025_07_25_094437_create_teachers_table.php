<?php

use App\Models\Subjects;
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

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(\App\Models\schools::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\User::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });


 

        Schema::create('teachers_class', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignIdFor(\App\Models\schoolclasses::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });



        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->string('exams_score')->nullable();
            $table->string('class_score')->nullable();
             $table-> foreignIdFor(\App\Models\grade_type::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(App\Models\students::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(subjects::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }



    public function down(): void
    {
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('teachers_class');
        Schema::dropIfExists('scores');
    }
};
