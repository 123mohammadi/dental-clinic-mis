<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketingCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'type',
        'start_date',
        'end_date',
        'budget',
        'actual_cost',
        'target_audience',
        'reach',
        'responses',
        'conversions',
        'results',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'actual_cost' => 'decimal:2',
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }

    public function scopeCompleted($query)
    {
        return $query->where('end_date', '<', now());
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate]);
    }

    // Accessors
    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'sms' => 'SMS',
            'social_media' => 'ټولنیزې رسنۍ',
            'flyer' => 'فلاير',
            'email' => 'ایمیل',
            'event' => 'پیښه',
            'other' => 'بل',
            default => ucfirst(str_replace('_', ' ', $this->type))
        };
    }

    public function getStatusAttribute()
    {
        $now = now();

        if ($this->end_date->isPast()) {
            return 'completed';
        } elseif ($this->start_date->isFuture()) {
            return 'upcoming';
        } else {
            return 'active';
        }
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'upcoming' => 'راتلونکی',
            'active' => 'فعال',
            'completed' => 'بشپړ شوی',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'upcoming' => 'blue',
            'active' => 'green',
            'completed' => 'gray',
            default => 'gray'
        };
    }

    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getBudgetUtilizationAttribute()
    {
        if (!$this->budget || !$this->actual_cost) return null;
        return round(($this->actual_cost / $this->budget) * 100, 2);
    }

    public function getConversionRateAttribute()
    {
        if (!$this->reach || !$this->conversions) return 0;
        return round(($this->conversions / $this->reach) * 100, 2);
    }

    public function getResponseRateAttribute()
    {
        if (!$this->reach || !$this->responses) return 0;
        return round(($this->responses / $this->reach) * 100, 2);
    }

    public function getRoiAttribute()
    {
        // This would need to be calculated based on revenue generated from conversions
        // For now, return null as we don't have that data linked
        return null;
    }

    public function getBudgetFormattedAttribute()
    {
        return $this->budget ? number_format($this->budget, 2) . ' AFN' : 'نشته';
    }

    public function getActualCostFormattedAttribute()
    {
        return $this->actual_cost ? number_format($this->actual_cost, 2) . ' AFN' : 'نشته';
    }
}