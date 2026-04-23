<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'room_number',
        'room_type',
        'price_per_night',
        'capacity',
        'description',
        'is_available',
        'amenities',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_available' => 'boolean',
        'price_per_night' => 'decimal:2',
        'amenities' => 'array',
    ];

    /**
     * Room type options.
     */
    public const TYPES = [
        'single'  => 'Single Room',
        'double'  => 'Double Room',
        'deluxe'  => 'Deluxe Room',
        'suite'   => 'Suite Room',
    ];

    /**
     * Get all bookings for this room.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get the human-readable room type label.
     */
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->room_type] ?? ucfirst($this->room_type);
    }
}
