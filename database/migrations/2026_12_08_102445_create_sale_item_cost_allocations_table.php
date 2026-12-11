<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_item_cost_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sale_item_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('inventory_layer_id')
                ->constrained()
                ->restrictOnDelete();

            $table->integer('quantity');

            $table->decimal('unit_cost', 12, 2)->nullable();

            $table->boolean('cost_known')->default(true);

            $table->decimal('total_cost', 12, 2)->nullable();

            $table->timestamps();

            $table->index(['sale_item_id', 'inventory_layer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_item_cost_allocations');
    }
};