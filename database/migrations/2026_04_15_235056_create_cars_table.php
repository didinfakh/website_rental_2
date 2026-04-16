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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand', 100);
            $table->string('model', 100);
            $table->smallInteger('year');
            $table->string('category', 50);
            $table->integer('price_per_day');
            $table->text('description')->nullable();
            $table->string('status', 20)->default('available');
            $table->boolean('is_featured')->default(false);
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status'], 'idx_cars_status')->whereNull('deleted_at');
            $table->index(['category'], 'idx_cars_category')->whereNull('deleted_at');
            $table->index(['brand'], 'idx_cars_brand')->whereNull('deleted_at');
            $table->index(['is_featured'], 'idx_cars_featured')->whereNull('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
