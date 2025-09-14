<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('price_book_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('unit');
            $table->decimal('base_price', 15, 2);
            $table->decimal('labor_cost', 15, 2)->nullable();
            $table->decimal('material_cost', 15, 2)->nullable();
            $table->decimal('equipment_cost', 15, 2)->nullable();
            $table->json('specifications')->nullable(); // For detailed specs
            $table->json('regional_multipliers')->nullable(); // For location-based adjustments
            $table->date('last_updated');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['category_id', 'is_active']);
            $table->index(['code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_book_items');
    }
};
