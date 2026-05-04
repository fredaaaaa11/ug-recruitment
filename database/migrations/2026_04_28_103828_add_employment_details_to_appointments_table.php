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
        $table->string('department')->nullable()->after('service_record_created');
        $table->string('supervisor')->nullable()->after('department');
        $table->string('salary_scale')->nullable()->after('supervisor');
        $table->string('salary_notch')->nullable()->after('salary_scale');
        $table->boolean('employment_details_set')->default(false)->after('salary_notch');
    });
}

public function down(): void
{
    Schema::table('appointments', function (Blueprint $table) {
        $table->dropColumn([
            'department', 'supervisor',
            'salary_scale', 'salary_notch',
            'employment_details_set'
        ]);
    });
}
};
