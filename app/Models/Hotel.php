<?php

namespace App\Models;

use App\Traits\HasActivityStatusTrait;
use App\Traits\HasImageTrait;
use App\Traits\HasSearchableNameAndDescriptionTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class Hotel extends Model
{
    use HasActivityStatusTrait, HasFactory, HasImageTrait, HasSearchableNameAndDescriptionTrait, HasTranslations;

    public array $translatable = [
        'name',
        'description',
    ];

    protected $fillable = [
        'name',
        'description',
        'image',
        'searchable_name',
        'searchable_description',
        'status',
        'address',
        'phone',
        'email',
    ];

    protected function casts(): array
    {
        return [];
    }

    protected $hidden = [
        'searchable_name',
        'searchable_description',
    ];

    protected static function booted(): void
    {
        static::saving(function (Hotel $hotel) {
            $hotel->setSearchableNameAndDescription(
                $hotel->getTranslations('name'),
                $hotel->getTranslations('description')
            );
        });
        static::deleting(function (Hotel $hotel) {
            if ($hotel->image && Storage::disk('public')->exists($hotel->image)) {
                Storage::disk('public')->delete($hotel->image);
            }
        });
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'hotel_product', 'hotel_id', 'product_id')->withPivot('price');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'hotel_service', 'hotel_id', 'service_id')->withPivot('price');
    }

    /**
     * Users assigned to deliver orders for this hotel.
     */
    public function deliveryUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'hotel_delivery_user', 'hotel_id', 'user_id')
            ->withTimestamps();
    }
}
