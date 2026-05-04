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
    Schema::table('appointments', function (Blueprint $table) {
        $table->string('assumption_letter_path')->nullable()->after('medical_requested_at');
        $table->timestamp('assumption_uploaded_at')->nullable()->after('assumption_letter_path');
    });
}

public function down(): void
{
    Schema::table('appointments', function (Blueprint $table) {
        $table->dropColumn(['assumption_letter_path', 'assumption_uploaded_at']);
    });
}
};
