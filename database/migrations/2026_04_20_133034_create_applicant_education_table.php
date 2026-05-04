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
    Schema::create('applicant_education', function (Blueprint $table) {
        $table->id();
        $table->foreignId('applicant_profile_id')->constrained('applicant_profiles')->cascadeOnDelete();
        $table->string('institution');
        $table->enum('level', ['Primary','Secondary','Tertiary','Other'])->default('Secondary');
        $table->date('from_date');
        $table->date('to_date')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_education');
    }
};
