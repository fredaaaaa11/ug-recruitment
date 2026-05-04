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
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('application_id')->unique()->constrained('applications')->cascadeOnDelete();
        $table->string('generated_staff_id', 20)->unique();
        $table->foreignId('appointed_by')->constrained('users')->cascadeOnDelete();
        $table->timestamp('appointed_at')->useCurrent();
        $table->timestamp('accepted_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
