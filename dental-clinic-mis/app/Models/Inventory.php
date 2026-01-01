<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_name',
        'description',
        'category',
        'subcategory',
        'barcode',
        'qr_code',
        'quantity',
        'reorder_level',
        'unit_price',
        'sale_price',
        'supplier_name',
        'supplier_contact',
        'supplier_email',
        'location',
        'expiry_date',
        'manufacture_date',
        'batch_number',
        'serial_number',
        'minimum_stock',
        'maximum_stock',
        'unit_of_measure',
        'is_active',
        'requires_prescription',
        'storage_conditions',
        'shelf_life_days',
        'notes',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'manufacture_date' => 'date',
        'is_active' => 'boolean',
        'requires_prescription' => 'boolean',
        'unit_price' => 'decimal:2',
    ];

    protected $appends = ['is_low_stock', 'is_expired', 'is_expiring_soon', 'stock_status', 'days_until_expiry'];

    // Relationships
    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function usages(): HasMany
    {
        return $this->hasMany(InventoryUsage::class);
    }

    // Accessors
    public function getIsLowStockAttribute(): bool
    {
        return $this->quantity <= $this->reorder_level;
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        if (!$this->expiry_date) return false;
        return $this->expiry_date->diffInDays(now()) <= 30; // 30 days warning
    }

    public function getDaysUntilExpiryAttribute(): ?int
    {
        return $this->expiry_date ? now()->diffInDays($this->expiry_date, false) : null;
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) return 'out_of_stock';
        if ($this->is_low_stock) return 'low_stock';
        if ($this->quantity > $this->maximum_stock) return 'overstock';
        return 'normal';
    }

    public function getStockValueAttribute(): float
    {
        return $this->quantity * $this->unit_price;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('quantity <= reorder_level');
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now());
    }

    public function scopeExpiringSoon($query, $days = 30)
    {
        return $query->where('expiry_date', '<=', now()->addDays($days))
                    ->where('expiry_date', '>', now());
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeBySupplier($query, $supplier)
    {
        return $query->where('supplier_name', $supplier);
    }

    // Methods
    public function decreaseQuantity(int $amount, string $reason = null, $reference = null): void
    {
        if ($amount > $this->quantity) {
            throw new \Exception('Insufficient stock quantity!');
        }

        $oldQuantity = $this->quantity;
        $this->quantity -= $amount;
        $this->save();

        // Log transaction
        $this->logTransaction('outgoing', $amount, $oldQuantity, $this->quantity, $reason, $reference);
    }

    public function increaseQuantity(int $amount, string $reason = null, $reference = null): void
    {
        $oldQuantity = $this->quantity;
        $this->quantity += $amount;
        $this->save();

        // Log transaction
        $this->logTransaction('incoming', $amount, $oldQuantity, $this->quantity, $reason, $reference);
    }

    public function adjustQuantity(int $adjustment, string $reason = null, $reference = null): void
    {
        if ($adjustment < 0 && abs($adjustment) > $this->quantity) {
            throw new \Exception('Insufficient stock for adjustment!');
        }

        $oldQuantity = $this->quantity;
        $this->quantity += $adjustment;
        $this->save();

        $type = $adjustment > 0 ? 'incoming' : 'outgoing';

        // Log transaction
        $this->logTransaction($type, abs($adjustment), $oldQuantity, $this->quantity, $reason, $reference);
    }

    public function logTransaction(string $type, int $quantity, int $oldStock, int $newStock, string $reason = null, $reference = null): void
    {
        InventoryTransaction::create([
            'inventory_id' => $this->id,
            'type' => $type,
            'quantity' => $quantity,
            'old_stock' => $oldStock,
            'new_stock' => $newStock,
            'reason' => $reason,
            'reference_type' => $reference ? get_class($reference) : null,
            'reference_id' => $reference ? $reference->id : null,
            'user_id' => auth()->id(),
        ]);
    }

    public function generateBarcode(): string
    {
        return 'INV-' . strtoupper(substr(md5($this->id . $this->item_name . time()), 0, 8));
    }

    public function generateQrCode(): string
    {
        // This would generate a QR code containing item information
        // For now, return a simple identifier
        return 'QR-' . $this->id . '-' . time();
    }

    public function recordUsage(int $quantity, $treatment = null, $patient = null, string $notes = null): void
    {
        InventoryUsage::create([
            'inventory_id' => $this->id,
            'quantity_used' => $quantity,
            'treatment_id' => $treatment ? $treatment->id : null,
            'patient_id' => $patient ? $patient->id : null,
            'notes' => $notes,
            'user_id' => auth()->id(),
        ]);

        $this->decreaseQuantity($quantity, 'Treatment usage', $treatment);
    }

    public static function getCategories(): array
    {
        return [
            'medications' => 'Medications',
            'dental_tools' => 'Dental Tools',
            'consumables' => 'Consumables',
            'equipment' => 'Equipment',
            'disposables' => 'Disposables',
            'laboratory' => 'Laboratory Supplies',
            'office_supplies' => 'Office Supplies',
        ];
    }

    public static function getUnitsOfMeasure(): array
    {
        return [
            'pieces' => 'Pieces',
            'boxes' => 'Boxes',
            'bottles' => 'Bottles',
            'tubes' => 'Tubes',
            'packs' => 'Packs',
            'liters' => 'Liters',
            'grams' => 'Grams',
            'kilograms' => 'Kilograms',
        ];
    }
}