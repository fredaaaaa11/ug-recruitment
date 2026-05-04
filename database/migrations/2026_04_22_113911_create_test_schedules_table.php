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
    Schema::create('test_schedules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('posting_id')->unique()->constrained('job_postings')->cascadeOnDelete();
        $table->date('test_date');
        $table->time('test_time');
        $table->string('venue')->nullable();
        $table->string('platform')->nullable();
        $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_schedules');
    }
};
