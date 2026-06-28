<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpenStockItem extends Model
{
    protected $fillable = [
        'open_stock_id',
        'product_id',
        'quantity',
    ];

    protected $table = 'open_stock_items';

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function openStock()
    {
        return $this->belongsTo(OpenStock::class, 'open_stock_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
