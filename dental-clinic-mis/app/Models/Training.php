<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'instructor',
        'venue',
        'start_date',
        'end_date',
        'participants',
        'cost',
        'certificates',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'participants' => 'array',
        'cost' => 'decimal:2',
        'certificates' => 'array',
    ];

    // Relationships
    public function participantUsers()
    {
        return User::whereIn('id', $this->participants ?? [])->get();
    }

    // Scopes
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>', now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('start_date', '<=', now())
                    ->where('end_date', '>=', now());
    }

    public function scopeCompleted($query)
    {
        return $query->where('end_date', '<', now());
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate]);
    }

    // Accessors
    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getParticipantsCountAttribute()
    {
        return count($this->participants ?? []);
    }

    public function getStatusAttribute()
    {
        $now = now();

        if ($this->end_date->isPast()) {
            return 'completed';
        } elseif ($this->start_date->isFuture()) {
            return 'upcoming';
        } else {
            return 'ongoing';
        }
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'upcoming' => 'راتلونکی',
            'ongoing' => 'جاري',
            'completed' => 'بشپړ شوی',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'upcoming' => 'blue',
            'ongoing' => 'green',
            'completed' => 'gray',
            default => 'gray'
        };
    }

    public function getCostFormattedAttribute()
    {
        return $this->cost ? number_format($this->cost, 2) . ' AFN' : 'نشته';
    }
}