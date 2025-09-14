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
        Schema::create('project_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('price_book_item_id')->constrained()->onDelete('cascade');
            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2);
            $table->decimal('reference_price', 15, 2); // From price book for comparison
            $table->decimal('variance_percentage', 5, 2)->nullable(); // % difference from reference
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index(['project_id']);
            $table->index(['price_book_item_id']);
            $table->unique(['project_id', 'price_book_item_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_items');
    }
};
