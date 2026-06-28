<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const UNASSIGNED_ORDER='unassigned'; //key to use in delivery_name column as

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELED  = 'canceled';
    public const STATUS_REFUNDED  = 'refunded';

    public const TYPE_PRODUCT = 'product';
    public const TYPE_SERVICE = 'service';

    public const TYPES = [
        self::TYPE_PRODUCT,
        self::TYPE_SERVICE,
    ];

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PROCESSING,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELED,
        self::STATUS_REFUNDED,
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Staff user assigned to deliver (FK: delivery_id). */
    public function deliveryUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delivery_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
