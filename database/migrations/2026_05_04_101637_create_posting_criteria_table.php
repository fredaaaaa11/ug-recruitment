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
    Schema::create('posting_criteria', function (Blueprint $table) {
        $table->id();
        $table->foreignId('posting_id')->constrained('job_postings')->cascadeOnDelete();
        $table->string('field');
        $table->string('operator', 10)->default('=');
        $table->string('value');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('posting_criteria');
}
};
