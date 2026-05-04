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
        $table->string('ug_email')->nullable()->after('employment_details_set');
        $table->string('ug_temp_password')->nullable()->after('ug_email');
        $table->timestamp('ug_email_created_at')->nullable()->after('ug_temp_password');
    });
}

public function down(): void
{
    Schema::table('appointments', function (Blueprint $table) {
        $table->dropColumn(['ug_email', 'ug_temp_password', 'ug_email_created_at']);
    });
}
};
