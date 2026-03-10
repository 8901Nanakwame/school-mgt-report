<?php

use App\Models\grade_type;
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
        Schema::create('grade_marks', function (Blueprint $table) {
            $table->id();
            $table->string('max');
            $table->json('scores_marks');
            $table->json('remarks');
       
      
                        $table->foreignIdFor(\App\Models\schools::class)->nullable()->constrained()->cascadeOnDelete();
                        $table->foreignIdFor(\App\Models\grade_type::class)->nullable()->constrained()->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /** 
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grade_marks');
    }
};
