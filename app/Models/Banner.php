<?php

namespace App\Models;

use App\Traits\HasActivityStatusTrait;
use App\Traits\HasImageTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Banner extends Model
{
    use HasFactory, HasTranslations, HasImageTrait, HasActivityStatusTrait;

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
        'status',
        'bannerable_id',
        'bannerable_type',
    ];

    /**
     * Get the banner's associated model (Product or Service).
     */
    public function bannerable()
    {
        return $this->morphTo();
    }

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

    protected static function booted(): void
    {
        static::deleting(function (Banner $banner) {
            $banner->deleteImage();
        });
    }

    /**
     * Delete stored image file and clear column.
     */
    public function deleteImage(): void
    {
        $path = $this->getRawOriginal('image');
        if ($path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
        }
    }
}
