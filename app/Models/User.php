<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Traits\HasActivityStatusTrait;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasActivityStatusTrait, HasApiTokens, HasFactory, HasRoles, Notifiable, TwoFactorAuthenticatable;

    /** Spatie role name (see RolesSeeder). */
    public const ROLE_DELIVERY = 'delivery';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'hotel_moderator_id',
        'hotel_room_id',
        'room_number',
        'status',
        'is_online',
        'fcm_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
        'fcm_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_online' => 'boolean',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function ModeratedHotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_moderator_id');
    }

    public function RoomOfHotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_room_id');
    }

    /**
     * Hotels this user is assigned to as a delivery person.
     */
    public function deliveryHotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class, 'hotel_delivery_user', 'user_id', 'hotel_id')
            ->withTimestamps();
    }

    public function scopeHotelModerator(Builder $query): Builder
    {
        return $query->whereNotNull('hotel_moderator_id');
    }

    public function scopeHotelRoom(Builder $query): Builder
    {
        return $query->whereNotNull('hotel_room_id');
    }

    /** Users with the Spatie `delivery` role. */
    public function scopeDeliveryStaff(Builder $query): Builder
    {
        return $query->role(self::ROLE_DELIVERY);
    }

    /**
     * Users assigned to at least one hotel via `hotel_delivery_user` (may overlap with {@see scopeDeliveryStaff}).
     */
    public function scopeDeliveryDrivers(Builder $query): Builder
    {
        return $query->whereHas('deliveryHotels');
    }

    public function scopeOnline(Builder $query): Builder
    {
        return $query->where('is_online', true);
    }
}
