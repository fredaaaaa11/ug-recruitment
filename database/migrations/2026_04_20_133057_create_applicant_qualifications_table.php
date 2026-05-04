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
    Schema::create('applicant_qualifications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('applicant_profile_id')->constrained('applicant_profiles')->cascadeOnDelete();
        $table->string('qualification');
        $table->date('date_obtained');
        $table->string('awarding_institution')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_qualifications');
    }
};
