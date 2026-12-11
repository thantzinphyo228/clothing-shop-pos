<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryLayer extends Model
{
    protected $fillable = [
        'product_id',
        'purchase_item_id',
        'original_quantity',
        'remaining_quantity',
        'unit_cost',
        'cost_known',
        'received_date',
    ];

    protected function casts(): array
    {
        return [
            'original_quantity' => 'integer',
            'remaining_quantity' => 'integer',
            'unit_cost' => 'decimal:2',
            'cost_known' => 'boolean',
            'received_date' => 'date',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function purchaseItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseItem::class);
    }

    public function saleItemCostAllocations(): HasMany
    {
        return $this->hasMany(SaleItemCostAllocation::class);
    }
}
