<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('spk_logs', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['buyer', 'seller']);
            $table->json('input_params');
            $table->json('weights_used');
            $table->json('results');
            $table->string('session_id', 100)->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('spk_logs');
    }
};
