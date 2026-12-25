<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * GDPR: keep a record of each person's consent (when, from where, and which wording they agreed to).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cv_submissions', function (Blueprint $table) {
            $table->boolean('consent_share')->default(false)->after('consent');
            $table->timestamp('consent_at')->nullable()->after('consent_share');
            $table->string('consent_ip', 45)->nullable()->after('consent_at');
            $table->string('consent_version', 20)->nullable()->after('consent_ip');
        });

        Schema::table('manpower_requests', function (Blueprint $table) {
            $table->boolean('consent')->default(false)->after('message');
            $table->timestamp('consent_at')->nullable()->after('consent');
            $table->string('consent_ip', 45)->nullable()->after('consent_at');
            $table->string('consent_version', 20)->nullable()->after('consent_ip');
        });
    }

    public function down(): void
    {
        Schema::table('cv_submissions', function (Blueprint $table) {
            $table->dropColumn(['consent_share', 'consent_at', 'consent_ip', 'consent_version']);
        });

        Schema::table('manpower_requests', function (Blueprint $table) {
            $table->dropColumn(['consent', 'consent_at', 'consent_ip', 'consent_version']);
        });
    }
};
