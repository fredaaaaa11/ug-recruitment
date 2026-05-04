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
    Schema::create('applicant_profiles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
        $table->enum('title', ['Mr','Mrs','Miss','Dr','Prof'])->default('Mr');
        $table->string('surname');
        $table->string('first_name');
        $table->string('former_name')->nullable();
        $table->text('address');
        $table->string('phone', 20);
        $table->date('date_of_birth');
        $table->string('place_of_birth');
        $table->string('nationality');
        $table->string('hometown');
        $table->enum('marital_status', ['Single','Married','Divorced','Widowed'])->default('Single');
        $table->string('spouse_name')->nullable();
        $table->text('additional_info')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_profiles');
    }
};
