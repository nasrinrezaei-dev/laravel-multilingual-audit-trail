<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Tenant/scope — nullable for single-tenant applications.
            $table->string('tenant_id')->nullable()->index();

            // Actor — who performed the action, regardless of guard/source.
            $table->string('actor_id')->nullable()->index();
            $table->string('actor_label')->nullable();
            $table->string('actor_contact')->nullable();
            $table->string('actor_type')->default('system')->index();

            // What happened.
            $table->string('event')->index();   // insert | update | delete | action
            $table->string('action')->index();  // free-form, app-defined identifier

            // What it happened to.
            $table->string('target_type')->nullable()->index();
            $table->string('target_id')->nullable()->index();
            $table->string('target_label')->nullable();

            // Change data.
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('metadata')->nullable();

            // Request metadata.
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('request_id')->nullable();

            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
