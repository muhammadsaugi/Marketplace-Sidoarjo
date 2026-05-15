<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('store_name');
            $table->string('store_tagline')->nullable();
            $table->text('store_description')->nullable();
            $table->text('store_address');
            $table->string('store_phone', 20);
            $table->string('store_email')->nullable();
            $table->text('google_maps_embed')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('midtrans_client_key')->nullable();
            $table->string('midtrans_server_key')->nullable();
            $table->boolean('midtrans_is_production')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('store_settings');
    }
};
