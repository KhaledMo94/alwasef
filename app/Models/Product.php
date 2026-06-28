<?php

namespace App\Models;

use App\Traits\HasActivityStatusTrait;
use App\Traits\HasImageTrait;
use App\Traits\HasSearchableNameAndDescriptionTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class Product extends Model
{
    use HasFactory,
        HasTranslations,
        HasImageTrait,
        HasSearchableNameAndDescriptionTrait,
        HasActivityStatusTrait;

    /**
     * The attributes that are translatable.
     *
     * @var array<int, string>
     */
    public array $translatable = [
        'name',
        'description',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'purchase_price',
        'default_price',
        'image',
        'searchable_name',
        'searchable_description',
        'status',
        'alert_quantity',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'default_price' => 'decimal:2',
            'alert_quantity' => 'integer',
        ];
    }

    protected $hidden = [
        'searchable_name',
        'searchable_description',
    ];

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            $product->setSearchableNameAndDescription(
                $product->getTranslations('name'),
                $product->getTranslations('description')
            );
        });

        static::deleting(function (Product $product) {
            $images = $product->images;
            foreach ($images as $image) {
                if(Storage::disk('public')->exists($image->image)) {
                    Storage::disk('public')->delete($image->image);
                }
            }
            $product->images()->delete();
        });
    }


    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'hotel_product', 'product_id', 'hotel_id')->withPivot('price');
    }

    public function banners(): MorphMany
    {
        return $this->morphMany(Banner::class, 'bannerable');
    }
}
