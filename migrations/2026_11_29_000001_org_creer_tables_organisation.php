<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('org_profils')) {
            Schema::create('org_profils', function (Blueprint $table): void {
                $table->uuid('id')->primary();
                $table->uuid('organization_id')->unique();
                $table->string('raison_sociale', 150);
                $table->string('numero_identification', 50)->nullable();
                $table->string('adresse', 255)->nullable();
                $table->char('devise', 3)->default('XAF');
                $table->uuid('fichier_logo_id')->nullable();
                $table->timestamp('cree_le')->useCurrent();
                $table->timestamp('modifie_le')->useCurrent()->useCurrentOnUpdate();
            });
        }

        if (!Schema::hasTable('org_sites')) {
            Schema::create('org_sites', function (Blueprint $table): void {
                $table->uuid('id')->primary();
                $table->uuid('organization_id')->index();
                $table->string('nom', 100);
                $table->string('adresse', 255)->nullable();
                $table->boolean('actif')->default(true);
                $table->timestamp('cree_le')->useCurrent();
                $table->timestamp('modifie_le')->useCurrent()->useCurrentOnUpdate();
                $table->unique(['organization_id', 'nom']);
            });
        }

        if (!Schema::hasTable('org_departements')) {
            Schema::create('org_departements', function (Blueprint $table): void {
                $table->uuid('id')->primary();
                $table->uuid('organization_id')->index();
                $table->string('nom', 100);
                $table->timestamp('cree_le')->useCurrent();
                $table->timestamp('modifie_le')->useCurrent()->useCurrentOnUpdate();
                $table->unique(['organization_id', 'nom']);
            });
        }

        if (!Schema::hasTable('org_equipes')) {
            Schema::create('org_equipes', function (Blueprint $table): void {
                $table->uuid('id')->primary();
                $table->uuid('organization_id')->index();
                $table->string('nom', 100);
                $table->timestamp('cree_le')->useCurrent();
                $table->timestamp('modifie_le')->useCurrent()->useCurrentOnUpdate();
                $table->unique(['id', 'organization_id']);
                $table->unique(['organization_id', 'nom']);
            });
        }

        if (!Schema::hasTable('org_membres_equipes')) {
            Schema::create('org_membres_equipes', function (Blueprint $table): void {
                $table->uuid('id')->primary();
                $table->uuid('organization_id');
                $table->uuid('equipe_id');
                $table->uuid('utilisateur_id');
                $table->timestamp('cree_le')->useCurrent();
                $table->unique(['organization_id', 'equipe_id', 'utilisateur_id']);
                $table->index(['organization_id', 'utilisateur_id']);
                $table->foreign(['equipe_id', 'organization_id'])
                    ->references(['id', 'organization_id'])
                    ->on('org_equipes')
                    ->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('org_invitations')) {
            Schema::create('org_invitations', function (Blueprint $table): void {
                $table->uuid('id')->primary();
                $table->uuid('organization_id')->index();
                $table->string('adresse_courriel', 190);
                $table->char('empreinte_jeton', 64)->unique();
                $table->uuid('invite_par_utilisateur_id');
                $table->dateTime('expire_le');
                $table->dateTime('acceptee_le')->nullable();
                $table->dateTime('annulee_le')->nullable();
                $table->timestamp('cree_le')->useCurrent();
                $table->timestamp('modifie_le')->useCurrent()->useCurrentOnUpdate();
                $table->index(['organization_id', 'adresse_courriel']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('org_invitations');
        Schema::dropIfExists('org_membres_equipes');
        Schema::dropIfExists('org_equipes');
        Schema::dropIfExists('org_departements');
        Schema::dropIfExists('org_sites');
        Schema::dropIfExists('org_profils');
    }
};