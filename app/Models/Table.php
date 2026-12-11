<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'number',
        'seats',
        'status',
        'location',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Status constants
    const STATUS_AVAILABLE = 'available';
    const STATUS_OCCUPIED = 'occupied';
    const STATUS_RESERVED = 'reserved';
    const STATUS_MAINTENANCE = 'maintenance';

    // Location constants
    const LOCATION_INDOOR = 'Indoor';
    const LOCATION_OUTDOOR = 'Outdoor';
    const LOCATION_WINDOW = 'Window';
    const LOCATION_BAR = 'Bar';
    const LOCATION_PRIVATE = 'Private';

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function scopeByLocation($query, $location)
    {
        return $query->where('location', $location);
    }

    // Helper methods
    public function isAvailable()
    {
        return $this->status === self::STATUS_AVAILABLE;
    }

    public function isOccupied()
    {
        return $this->status === self::STATUS_OCCUPIED;
    }

    public function isReserved()
    {
        return $this->status === self::STATUS_RESERVED;
    }

    public function isUnderMaintenance()
    {
        return $this->status === self::STATUS_MAINTENANCE;
    }

    public function getStatusColor()
    {
        return match($this->status) {
            self::STATUS_AVAILABLE => 'success',
            self::STATUS_OCCUPIED => 'danger',
            self::STATUS_RESERVED => 'warning',
            self::STATUS_MAINTENANCE => 'secondary',
            default => 'info'
        };
    }

    /**
     * Get the reservations for this table.
     */
    public function reservations()
    {
        return $this->hasMany(TableReservation::class);
    }

    /**
     * Get active reservations for this table.
     */
    public function activeReservations()
    {
        return $this->reservations()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('reservation_date', '>=', today());
    }

    /**
     * Check if table has conflicting reservations for a given date and time.
     */
    public function hasConflictingReservation($date, $time)
    {
        return $this->reservations()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('reservation_date', $date)
            ->where('reservation_time', $time)
            ->exists();
    }
}
