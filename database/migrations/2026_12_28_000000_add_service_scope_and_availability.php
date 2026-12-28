<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Service scope on employer requests, and current country / availability on CVs. */
    public function up(): void
    {
        Schema::table('manpower_requests', function (Blueprint $table) {
            $table->json('service_scope')->nullable()->after('industry');
        });
        Schema::table('cv_submissions', function (Blueprint $table) {
            $table->string('availability', 120)->nullable()->after('preferred_country');
        });
    }

    public function down(): void
    {
        Schema::table('manpower_requests', fn (Blueprint $table) => $table->dropColumn('service_scope'));
        Schema::table('cv_submissions', fn (Blueprint $table) => $table->dropColumn('availability'));
    }
};
