<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('image')->nullable();
            $table->integer('weight_gram');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_best_seller')->default(false);
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->integer('rating_count')->default(0);
            
            // Buyer SPK attributes
            $table->integer('serving_size');
            $table->enum('taste_profile', ['gurih', 'manis', 'pedas', 'campuran']);
            $table->enum('sugar_level', ['rendah', 'sedang', 'tinggi']);
            $table->enum('salt_level', ['rendah', 'sedang', 'tinggi']);
            $table->boolean('contains_seafood')->default(false);
            $table->boolean('contains_fish')->default(false);
            $table->integer('shelf_life_days');
            
            // Seller SPK attributes
            $table->decimal('profit_margin', 5, 2);
            $table->enum('production_difficulty', ['mudah', 'sedang', 'sulit']);
            $table->boolean('is_stock_surplus')->default(false);
            $table->boolean('is_material_expensive')->default(false);
            
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
    }
};
