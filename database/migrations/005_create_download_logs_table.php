<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('download_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('resource_id')->constrained('resources');
            $table->timestamp('downloaded_at');
            $table->string('ip_address')->nullable();
            $table->boolean('was_offline')->default(false);
        });
    }
    public function down() { Schema::dropIfExists('download_logs'); }
};