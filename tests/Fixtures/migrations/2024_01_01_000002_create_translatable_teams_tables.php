<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('translatable_teams', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('tenant_id')->nullable();
            $table->timestamps();
        });

        Schema::create('translatable_team_translations', function (Blueprint $table) {
            $table->id();
            $table->uuid('translatable_team_id');
            $table->string('locale');
            $table->string('name');
            $table->unique(['translatable_team_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('translatable_team_translations');
        Schema::dropIfExists('translatable_teams');
    }
};
