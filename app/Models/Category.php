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
use App\Traits\HasActivityStatusTrait;

class Category extends Model
{
    use HasFactory, HasTranslations, HasImageTrait, HasSearchableNameAndDescriptionTrait, HasActivityStatusTrait;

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
        'name',
        'description',
        'image',
        'searchable_name',
        'searchable_description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
        ];
    }

    protected $hidden = [
        'searchable_name',
        'searchable_description',
    ];

    /**
     * Store uploaded image and set path on model.
     */
    public function storeImage(UploadedFile $file): ?string
    {
        if (! $file->isValid()) {
            return null;
        }
        $this->deleteImage();
        $path = $file->store('categories/' . $this->id, 'public');
        if ($path) {
            $this->update(['image' => $path]);
            return $path;
        }
        return null;
    }

    /**
     * Delete stored image file and clear column.
     */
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
        static::saving(function (Category $category) {
            $category->setSearchableNameAndDescription(
                $category->getTranslations('name'),
                $category->getTranslations('description')
            );
        });
        static::deleting(function (Category $category) {
            $path = $category->getRawOriginal('image');
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        });
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
