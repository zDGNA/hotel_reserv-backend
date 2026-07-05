<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'image_url',
        'gallery',
        'rating',
        'review_count',
        'facilities',
        'capacity',
        'bed_count',
        'size',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price'        => 'decimal:2',
            'rating'       => 'decimal:1',
            'size'         => 'decimal:1',
            'is_available' => 'boolean',
            'facilities'   => 'array',
            'gallery'      => 'array',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Cek apakah kamar tersedia untuk rentang tanggal tertentu.
     * Overlap terjadi jika check_in baru < check_out existing DAN check_out baru > check_in existing.
     */
    public function isAvailableForDates(string $checkIn, string $checkOut): bool
    {
        if (! $this->is_available) {
            return false;
        }

        return ! $this->bookings()
            ->whereNotIn('status', ['cancelled'])
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->exists();
    }
}
