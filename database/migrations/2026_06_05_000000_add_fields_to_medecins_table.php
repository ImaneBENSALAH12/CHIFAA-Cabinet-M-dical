<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medecins', function (Blueprint $table) {
            if (!Schema::hasColumn('medecins', 'nom')) {
                $table->string('nom')->nullable();
            }
            if (!Schema::hasColumn('medecins', 'prenom')) {
                $table->string('prenom')->nullable();
            }
            if (!Schema::hasColumn('medecins', 'specialite')) {
                $table->string('specialite')->nullable();
            }
            if (!Schema::hasColumn('medecins', 'telephone')) {
                $table->string('telephone')->nullable();
            }
            if (!Schema::hasColumn('medecins', 'email')) {
                $table->string('email')->nullable()->unique();
            }
        });
    }

    public function down(): void
    {
        Schema::table('medecins', function (Blueprint $table) {
            if (Schema::hasColumn('medecins', 'email')) {
                $table->dropUnique(['email']);
                $table->dropColumn('email');
            }
            if (Schema::hasColumn('medecins', 'telephone')) {
                $table->dropColumn('telephone');
            }
            if (Schema::hasColumn('medecins', 'specialite')) {
                $table->dropColumn('specialite');
            }
            if (Schema::hasColumn('medecins', 'prenom')) {
                $table->dropColumn('prenom');
            }
            if (Schema::hasColumn('medecins', 'nom')) {
                $table->dropColumn('nom');
            }
        });
    }
};
