<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Lot L1 (phase 2). Données réelles : OPEN-01 et OPEN-02, à saisir par le propriétaire.
// Les champs légaux restent NULL tant qu'ils ne sont pas fournis (CLAUDE.md : « à confirmer »).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name', 255);
            $table->string('legal_identifier', 64)->nullable();
            $table->string('country', 2)->nullable();
            $table->string('currency', 3)->nullable();
            $table->timestamps();
        });

        Schema::create('sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->string('code', 32);
            $table->string('name', 255);
            $table->timestamps();
            $table->unique(['company_id', 'code']);
        });

        // Droits par société, refus par défaut. Prix, marge, paie, banque, export et approbation
        // sont des droits distincts (CDC §9.2 ; CLAUDE.md « Sécurité et droits »).
        Schema::create('company_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->boolean('can_see_prices')->default(false);
            $table->boolean('can_see_margin')->default(false);
            $table->boolean('can_see_payroll')->default(false);
            $table->boolean('can_see_bank')->default(false);
            $table->boolean('can_export')->default(false);
            $table->boolean('can_approve')->default(false);
            $table->timestamps();
            $table->unique(['user_id', 'company_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_user');
        Schema::dropIfExists('sites');
        Schema::dropIfExists('companies');
    }
};
