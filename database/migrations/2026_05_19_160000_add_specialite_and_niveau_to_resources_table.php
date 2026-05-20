<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            if (! Schema::hasColumn('resources', 'specialite')) {
                $table->string('specialite')->nullable()->after('type');
            }

            if (! Schema::hasColumn('resources', 'niveau')) {
                $table->enum('niveau', ['L1', 'L2', 'L3', 'M1', 'M2'])->nullable()->after('specialite');
            }
        });
    }

    public function down(): void
    {
        Schema::table('resources', function (Blueprint $table) {
            if (Schema::hasColumn('resources', 'niveau')) {
                $table->dropColumn('niveau');
            }

            if (Schema::hasColumn('resources', 'specialite')) {
                $table->dropColumn('specialite');
            }
        });
    }
};
