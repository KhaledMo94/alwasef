<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockAdjustmentItem extends Model
{
    protected $fillable = [
        'stock_adjustment_id',
        'product_id',
        'quantity',
        'by_purchase_price',
        'by_sale_price',
    ];

    protected $table = 'stock_adjustment_items';

    protected $casts = [
        'quantity' => 'integer',
        'by_purchase_price' => 'decimal:2',
        'by_sale_price' => 'decimal:2',
    ];

    public function stockAdjustment(): BelongsTo
    {
        return $this->belongsTo(StockAdjustment::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
