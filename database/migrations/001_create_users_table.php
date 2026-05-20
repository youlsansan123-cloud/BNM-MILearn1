<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'nom')) {
                $table->string('nom');
            }
            if (! Schema::hasColumn('users', 'prenom')) {
                $table->string('prenom');
            }
            if (! Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['etudiant', 'enseignant', 'administrateur'])->default('etudiant');
            }
            if (! Schema::hasColumn('users', 'identifiant')) {
                $table->string('identifiant')->nullable()->unique();
            }
            if (! Schema::hasColumn('users', 'specialite')) {
                $table->string('specialite')->nullable();
            }
            if (! Schema::hasColumn('users', 'photo_path')) {
                $table->string('photo_path')->nullable();
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down()
    {
    }
};
