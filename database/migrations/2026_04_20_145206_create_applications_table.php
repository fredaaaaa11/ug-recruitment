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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('applicant_profile_id')->constrained('applicant_profiles')->cascadeOnDelete();
        $table->foreignId('posting_id')->constrained('job_postings')->cascadeOnDelete();
        $table->enum('status', [
            'submitted',
            'qualified_for_test',
            'test_scheduled',
            'qualified_for_interview',
            'interview_scheduled',
            'appointed',
            'unsuccessful',
            'rejected',
        ])->default('submitted');
        $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamp('applied_at')->useCurrent();
        $table->unique(['applicant_profile_id', 'posting_id']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
