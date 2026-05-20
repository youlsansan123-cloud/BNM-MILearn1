<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // ex: MAT101
            $table->string('intitule');
            $table->text('description')->nullable();
            $table->enum('niveau', ['L1', 'L2', 'L3', 'M1', 'M2']);
            $table->foreignId('responsable_id')->constrained('users');
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('modules'); }
};