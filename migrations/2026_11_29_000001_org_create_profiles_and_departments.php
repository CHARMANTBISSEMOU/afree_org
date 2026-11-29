<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('org_profiles', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('organization_id')->unique();
            $table->string('legal_name', 150);
            $table->string('legal_identifier', 50)->nullable();
            $table->string('address', 255)->nullable();
            $table->char('currency', 3)->default('XAF');
            $table->uuid('logo_file_id')->nullable();
            $table->timestamps();

            // organization_id and logo_file_id reference afree_base records.
            // Cross-module foreign keys are intentionally not created.
        });

        Schema::create('org_departments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('organization_id')->index();
            $table->string('name', 100);
            $table->timestamps();
            $table->unique(['organization_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('org_departments');
        Schema::dropIfExists('org_profiles');
    }
};
