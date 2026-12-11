<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_layers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('purchase_item_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->integer('original_quantity');
            $table->integer('remaining_quantity');

            $table->decimal('unit_cost', 12, 2)->nullable();

            $table->boolean('cost_known')->default(true);

            $table->date('received_date');

            $table->timestamps();

            $table->index(['product_id', 'received_date', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_layers');
    }
};
