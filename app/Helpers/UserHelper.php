<?php

namespace App\Helpers;

use App\Models\User;

class UserHelper
{
    public const TYPE_DELIVERY = 'delivery';
    public const TYPE_HOTEL_MODERATOR = 'moderator';
    public const TYPE_HOTEL_ROOM = 'hotel_room';

    public static function getUserType(User $user): ?string
    {
        if ($user->hotel_moderator_id) {
            return self::TYPE_HOTEL_MODERATOR;
        }

        if ($user->hotel_room_id) {
            return self::TYPE_HOTEL_ROOM;
        }

        if ($user->roles->contains('name', self::TYPE_DELIVERY)) {
            return self::TYPE_DELIVERY;
        }

        return null;
    }
}
