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

class Service extends Model
{
    use HasFactory,
        HasTranslations,
        HasImageTrait,
        HasSearchableNameAndDescriptionTrait,
        HasActivityStatusTrait;

    public array $translatable = [
        'name',
        'description',
    ];

    protected $fillable = [
        'service_category_id',
        'name',
        'description',
        'image',
        'searchable_name',
        'searchable_description',
        'status',
    ];

    protected function casts(): array
    {
        return [];
    }

    protected $hidden = [
        'searchable_name',
        'searchable_description',
    ];

    public function storeImage(UploadedFile $file): ?string
    {
        if (! $file->isValid()) {
            return null;
        }
        $this->deleteImage();
        $path = $file->store('services/' . $this->id, 'public');
        if ($path) {
            $this->update(['image' => $path]);
            return $path;
        }
        return null;
    }

    public function deleteImage(): void
    {
        $path = $this->getRawOriginal('image');
        if ($path) {
            Storage::disk('public')->delete($path);
            $this->forceFill(['image' => null])->save();
        }
    }

    protected static function booted(): void
    {
        static::saving(function (Service $service) {
            $service->setSearchableNameAndDescription(
                $service->getTranslations('name'),
                $service->getTranslations('description')
            );
        });

        static::deleting(function (Service $service) {
            $mainPath = $service->getRawOriginal('image');
            if ($mainPath) {
                Storage::disk('public')->delete($mainPath);
            }
            $service->images()->delete();
        });
    }

    public function serviceCategory(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ServiceImage::class);
    }

    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'hotel_service', 'service_id', 'hotel_id')->withPivot('price');
    }

    /**
     * Get the service's associated banners.
     */
    public function banners(): MorphMany
    {
        return $this->morphMany(Banner::class, 'bannerable');
    }
}
