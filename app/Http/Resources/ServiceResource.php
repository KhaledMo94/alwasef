<?php

namespace App\Http\Resources;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ServiceResource extends JsonResource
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
            'category' => new CategoryResource($this->whenLoaded('serviceCategory')),
            'name' => $this->getTranslation('name', $locale),
            'description' => $this->getTranslation('description', $locale),
            'price' => $this->whenPivotLoaded('hotel_service', function () {
                return $this->pivot->price;
            }),
            'image' => $this->image ? url(Storage::url($this->image)) : null,
            'images' => ImagesResource::collection($this->whenLoaded('images')),
            'status' => $this->status === Service::STATUS_ACTIVE ? __('Active') : __('Inactive'),
        ];
    }
}
