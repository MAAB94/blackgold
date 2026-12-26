<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Leads from the Rig Hub: rig owners listing idle rigs, and operators asking for a rig. */
    public function up(): void
    {
        Schema::create('rig_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10); // owner | charter
            $table->string('rig_ref', 30)->nullable(); // listing the operator asked about
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email');
            $table->string('whatsapp', 30);
            $table->string('country', 60);
            $table->string('location')->nullable();
            $table->string('rig_type', 60);
            $table->string('hp_rating', 30)->nullable();
            $table->string('depth_rating', 60)->nullable();
            $table->string('rig_status', 40)->nullable();
            $table->date('mobilization_date')->nullable();
            $table->string('spud_window', 120)->nullable();
            $table->string('contract_duration', 120)->nullable();
            $table->json('services')->nullable();
            $table->string('spec_path')->nullable();
            $table->text('message')->nullable();
            $table->boolean('consent')->default(false);
            $table->timestamp('consent_at')->nullable();
            $table->string('consent_ip', 45)->nullable();
            $table->string('consent_version', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rig_inquiries');
    }
};
