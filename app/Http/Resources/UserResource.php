<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'hotel_moderator' => $this->whenLoaded('ModeratedHotel', fn () => new HotelResource($this->ModeratedHotel)),
            'hotel_room' => $this->whenLoaded('RoomOfHotel', fn () => new HotelResource($this->RoomOfHotel)),
            'room_number' => $this->room_number,
            'status' => $this->status,
            'is_online' => (bool) $this->is_online,
            'created_at' => $this->created_at?->toISOString(),
            // 'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
