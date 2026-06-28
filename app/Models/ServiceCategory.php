<?php

namespace App\Models;

use App\Traits\HasImageTrait;
use App\Traits\HasSearchableNameAndDescriptionTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class ServiceCategory extends Model
{
    use HasFactory, HasTranslations, HasImageTrait, HasSearchableNameAndDescriptionTrait;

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
    ];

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
        $path = $file->store('service-categories/' . $this->id, 'public');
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
        static::saving(function (ServiceCategory $serviceCategory) {
            $serviceCategory->setSearchableNameAndDescription(
                $serviceCategory->getTranslations('name'),
                $serviceCategory->getTranslations('description')
            );
        });
        static::deleting(function (ServiceCategory $serviceCategory) {
            $path = $serviceCategory->getRawOriginal('image');
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        });
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
