<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateHotelRoomUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var User $user */
        $user = $this->route('hotel_room_user');
        $hotelId = (int) $this->input('hotel_room_id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'confirmed', Password::defaults()],
            'hotel_room_id' => ['required', 'integer', 'exists:hotels,id'],
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'room_number')
                    ->where(fn ($q) => $q->where('hotel_room_id', $hotelId))
                    ->ignore($user->id),
            ],
            'status' => ['nullable', 'in:active,inactive'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('Name'),
            'email' => __('Email'),
            'password' => __('Password'),
            'hotel_room_id' => __('Hotel'),
            'room_number' => __('Room number'),
            'status' => __('Status'),
        ];
    }
}
