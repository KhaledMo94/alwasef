<?php

namespace App\Models;

use App\Traits\HasImageTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ServiceImage extends Model
{
    use HasImageTrait;

    protected $fillable = [
        'service_id',
        'image',
    ];

    protected static function booted(): void
    {
        static::deleting(function (ServiceImage $serviceImage) {
            $path = $serviceImage->getRawOriginal('image');
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
