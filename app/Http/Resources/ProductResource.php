<?php

namespace App\Http\Resources;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = app()->getLocale();

        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'name' => $this->getTranslation('name', $locale),
            'description' => $this->getTranslation('description', $locale),
            'price' => $this->whenPivotLoaded('hotel_product', function () {
                return $this->pivot->price;
            }, $this->default_price),
            'image' => $this->image ? url(Storage::url($this->image)) : null,
            'images' => ImagesResource::collection($this->whenLoaded('images')),
            'status' => $this->status === Product::STATUS_ACTIVE ? __('Active') : __('Inactive'),
        ];
    }
}
