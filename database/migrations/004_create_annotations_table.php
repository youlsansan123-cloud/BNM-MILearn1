<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('annotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('resource_id')->constrained('resources');
            $table->integer('page')->nullable();
            $table->text('contenu');
            $table->json('position')->nullable(); // coordonnées sur le PDF
            $table->enum('type', ['note', 'surlignage', 'marqueur']);
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('annotations'); }
};