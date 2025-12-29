<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'type', // incoming, outgoing, adjustment
        'quantity',
        'old_stock',
        'new_stock',
        'reason',
        'reference_type', // Treatment, Purchase, etc.
        'reference_id',
        'user_id',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'old_stock' => 'integer',
        'new_stock' => 'integer',
    ];

    // Relationships
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reference()
    {
        if ($this->reference_type && $this->reference_id) {
            return $this->reference_type::find($this->reference_id);
        }
        return null;
    }

    // Scopes
    public function scopeIncoming($query)
    {
        return $query->where('type', 'incoming');
    }

    public function scopeOutgoing($query)
    {
        return $query->where('type', 'outgoing');
    }

    public function scopeAdjustments($query)
    {
        return $query->where('type', 'adjustment');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'incoming' => 'Incoming Stock',
            'outgoing' => 'Outgoing Stock',
            'adjustment' => 'Stock Adjustment',
            default => ucfirst($this->type)
        };
    }

    public function getQuantityChangeAttribute(): int
    {
        return match($this->type) {
            'incoming' => $this->quantity,
            'outgoing' => -$this->quantity,
            'adjustment' => $this->new_stock - $this->old_stock,
            default => 0
        };
    }
}
