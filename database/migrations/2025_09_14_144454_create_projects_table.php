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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('project_code')->unique();
            $table->foreignId('category_id')->constrained();
            $table->string('status')->default('planning'); // planning, active, completed, on_hold, cancelled
            $table->string('location');
            $table->string('region')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->decimal('budget', 15, 2);
            $table->decimal('actual_cost', 15, 2)->default(0);
            $table->integer('progress_percentage')->default(0);
            $table->date('start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->date('actual_end_date')->nullable();
            $table->string('contractor')->nullable();
            $table->string('consultant')->nullable();
            $table->string('ministry')->nullable();
            $table->text('notes')->nullable();
            $table->json('attachments')->nullable(); // For storing file paths
            $table->timestamps();
            
            $table->index(['category_id', 'status']);
            $table->index(['status']);
            $table->index(['region']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
