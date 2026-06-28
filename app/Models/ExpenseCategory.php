<?php

namespace App\Models;

use App\Traits\HasImageTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class ExpenseCategory extends Model
{
    use HasFactory, HasTranslations, HasImageTrait;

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

    /**
     * Delete the image file from public disk (does not update the model).
     */
    public function deleteStoredImageFile(): void
    {
        $path = $this->getRawOriginal('image');
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    protected static function booted(): void
    {
        static::saving(function (ExpenseCategory $expenseCategory) {
            $expenseCategory->searchable_name = $expenseCategory->getTranslation('name','en') . ' ' . $expenseCategory->getTranslation('name','ar');
            $expenseCategory->searchable_description = $expenseCategory->getTranslation('description','en') . ' ' . $expenseCategory->getTranslation('description','ar');
        });

        static::deleting(function (ExpenseCategory $expenseCategory) {
            $path = $expenseCategory->getRawOriginal('image');
            if ($path) {
                Storage::disk('public')->delete($path);
            }
        });
    }

}

