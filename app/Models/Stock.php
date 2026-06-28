<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $fillable = [
        'product_id',
        'hotel_id',
        'quantity',
    ];

    protected $primaryKey = ['product_id', 'hotel_id'];

    public $incrementing = false;

    public $timestamps = false;

    protected $casts = [
        'quantity' => 'integer',
    ];


    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}
