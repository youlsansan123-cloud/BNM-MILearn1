<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'identifiant')) {
                $table->string('identifiant')->nullable()->unique()->after('role');
            }

            if (! Schema::hasColumn('users', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('specialite');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'matricule')) {
                $table->dropColumn('matricule');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'matricule')) {
                $table->string('matricule')->nullable()->after('identifiant');
            }

            if (Schema::hasColumn('users', 'photo_path')) {
                $table->dropColumn('photo_path');
            }

            if (Schema::hasColumn('users', 'identifiant')) {
                $table->dropUnique(['identifiant']);
                $table->dropColumn('identifiant');
            }
        });
    }
};
