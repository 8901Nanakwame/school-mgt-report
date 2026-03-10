<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
 $table->foreignIdFor(\App\Models\User::class);
            $table->string('location');
            $table->string('logo')->nullable();
            $table->string('type');
            $table->timestamp('updated_at');
            $table->timestamp('created_at');
        });

        Schema::create('schoolClasses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignIdFor(\App\Models\schools::class)->nullable()->constrained()->cascadeOnDelete();

            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('other_name')->nullable();
            $table->string('gender');
            $table->foreignIdFor(\App\Models\schools::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\schoolclasses::class)->constrained()->cascadeOnDelete();
   

            $table->timestamp('updated_at');
            $table->timestamp('created_at');
        });

               Schema::create('grade_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignIdFor(\App\Models\schoolclasses::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(\App\Models\schools::class)->nullable()->constrained()->cascadeOnDelete();
  $table-> foreignIdFor(\App\Models\grade_type::class)->nullable()->constrained()->cascadeOnDelete();
            $table->timestamp('updated_at');
            $table->timestamp('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('grade_types');
        Schema::dropIfExists('students');
        Schema::dropIfExists('schoolClasses');
        Schema::dropIfExists('schools');
    }
};
