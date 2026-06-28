<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait HasImageTrait
{
    public function getImageAttribute($value)
    {
        return $value ? asset('storage/' . $value) : null;
    }

    public function deleteImage(): void
    {
        $path = $this->getRawOriginal('image');
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
