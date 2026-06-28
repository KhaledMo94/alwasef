<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class BannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->name, // Automatically translates based on app locale via Spatie trait
            'description' => $this->description,
            'image' => $this->image ? url(Storage::url($this->image)) : null,
            'bannerable_type' => $this->bannerable_type ? class_basename($this->bannerable_type) : null,
            'bannerable_id' => $this->bannerable_id,
            'bannerable' => $this->whenLoaded('bannerable', function () {
                if ($this->bannerable_type === 'App\Models\Product') {
                    return new ProductResource($this->bannerable);
                } elseif ($this->bannerable_type === 'App\Models\Service') {
                    return new ServiceResource($this->bannerable);
                }
                return null;
            }),
        ];
    }
}
