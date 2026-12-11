<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TableReservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'table_id',
        'name',
        'email',
        'phone',
        'guests',
        'reservation_date',
        'reservation_time',
        'special_requests',
        'table_type',
        'status',
        'admin_notes',
        'confirmed_at',
        'cancelled_at'
    ];

    protected $casts = [
        'reservation_date' => 'date',
        'reservation_time' => 'datetime:H:i',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_COMPLETED = 'completed';

    // Table type constants
    const TYPE_INDOOR = 'indoor';
    const TYPE_OUTDOOR = 'outdoor';
    const TYPE_WINDOW = 'window';
    const TYPE_BAR = 'bar';
    const TYPE_PRIVATE = 'private';

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', self::STATUS_CONFIRMED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', self::STATUS_CANCELLED);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('reservation_date', today());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('reservation_date', '>=', today());
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('reservation_date', $date);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByTable($query, $tableId)
    {
        return $query->where('table_id', $tableId);
    }

    // Helper methods
    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_CONFIRMED]);
    }

    public function getStatusColor(): string
    {
        return match($this->status) {
            self::STATUS_PENDING => 'warning',
            self::STATUS_CONFIRMED => 'success',
            self::STATUS_CANCELLED => 'danger',
            self::STATUS_COMPLETED => 'info',
            default => 'secondary'
        };
    }

    public function getFormattedDateTime(): string
    {
        return $this->reservation_date->format('M d, Y') . ' at ' . $this->reservation_time->format('g:i A');
    }

    public function getFormattedTime(): string
    {
        return $this->reservation_time->format('g:i A');
    }

    public function getFormattedDate(): string
    {
        return $this->reservation_date->format('M d, Y');
    }

    // Business logic methods
    public function confirm(): bool
    {
        if ($this->isPending()) {
            $this->update([
                'status' => self::STATUS_CONFIRMED,
                'confirmed_at' => now()
            ]);
            return true;
        }
        return false;
    }

    public function cancel(): bool
    {
        if ($this->canBeCancelled()) {
            $this->update([
                'status' => self::STATUS_CANCELLED,
                'cancelled_at' => now()
            ]);
            return true;
        }
        return false;
    }

    public function complete(): bool
    {
        if ($this->isConfirmed()) {
            $this->update(['status' => self::STATUS_COMPLETED]);
            return true;
        }
        return false;
    }
}
