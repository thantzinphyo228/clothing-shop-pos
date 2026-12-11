<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleItemCostAllocation extends Model
{
    protected $fillable = [
        'sale_item_id',
        'inventory_layer_id',
        'quantity',
        'unit_cost',
        'cost_known',
        'total_cost',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_cost' => 'decimal:2',
            'cost_known' => 'boolean',
            'total_cost' => 'decimal:2',
        ];
    }

    public function saleItem(): BelongsTo
    {
        return $this->belongsTo(SaleItem::class);
    }

    public function inventoryLayer(): BelongsTo
    {
        return $this->belongsTo(InventoryLayer::class);
    }
}