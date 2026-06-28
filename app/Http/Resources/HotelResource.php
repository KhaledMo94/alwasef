<?php

namespace App\Http\Resources;

use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HotelResource extends JsonResource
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
            'id'                => $this->id,
            'name'              => $this->getTranslation('name', $locale),
            'description'       => $this->getTranslation('description', $locale),
            'image'             => $this->image,
            'status'            => $this->status === Hotel::STATUS_ACTIVE ? __('Active') : __('Inactive'),
            'address'           => $this->address,
            'phone'             => $this->phone,
            'email'             => $this->email,
            'products_count' => $this->whenCounted('products'),
            'services_count' => $this->whenCounted('services'),
            'products' => ProductResource::collection($this->whenLoaded('products')),
            'services' => ServiceResource::collection($this->whenLoaded('services')),
        ];
    }
}
