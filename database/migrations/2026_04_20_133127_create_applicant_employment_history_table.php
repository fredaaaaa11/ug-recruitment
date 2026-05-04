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
    Schema::create('applicant_employment_history', function (Blueprint $table) {
        $table->id();
        $table->foreignId('applicant_profile_id')->constrained('applicant_profiles')->cascadeOnDelete();
        $table->date('from_date');
        $table->date('to_date')->nullable();
        $table->string('employer_name');
        $table->text('employer_address')->nullable();
        $table->string('position');
        $table->decimal('salary', 12, 2)->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_employment_history');
    }
};
