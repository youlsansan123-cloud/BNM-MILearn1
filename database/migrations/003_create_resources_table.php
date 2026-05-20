<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->enum('type', ['cours', 'td', 'tp', 'examen', 'article', 'livre', 'correction']);
            $table->enum('format', ['pdf', 'doc', 'ppt', 'zip', 'video', 'audio']);
            $table->string('fichier_path');
            $table->integer('taille')->default(0); // en Ko
            $table->foreignId('module_id')->constrained('modules');
            $table->foreignId('auteur_id')->constrained('users');
            $table->enum('statut', ['brouillon', 'en_attente', 'publie', 'rejete'])->default('brouillon');
            $table->boolean('is_offline_available')->default(false);
            $table->integer('downloads_count')->default(0);
            $table->json('tags')->nullable();
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('resources'); }
};