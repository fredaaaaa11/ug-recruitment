<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->boolean('biographical_activated')->default(false)->after('assumption_uploaded_at');
            $table->boolean('service_record_created')->default(false)->after('biographical_activated');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['biographical_activated', 'service_record_created']);
        });
    }
};