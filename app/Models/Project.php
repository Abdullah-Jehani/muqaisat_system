<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'project_code',
        'category_id',
        'status',
        'location',
        'region',
        'latitude',
        'longitude',
        'budget',
        'actual_cost',
        'progress_percentage',
        'start_date',
        'planned_end_date',
        'actual_end_date',
        'contractor',
        'consultant',
        'ministry',
        'notes',
        'attachments',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'budget' => 'decimal:2',
        'actual_cost' => 'decimal:2',
        'progress_percentage' => 'integer',
        'start_date' => 'date',
        'planned_end_date' => 'date',
        'actual_end_date' => 'date',
        'attachments' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function projectItems(): HasMany
    {
        return $this->hasMany(ProjectItem::class);
    }

    public function getTotalBudgetVarianceAttribute(): float
    {
        if ($this->budget > 0) {
            return (($this->actual_cost - $this->budget) / $this->budget) * 100;
        }
        return 0;
    }

    public function getCalculatedTotalAttribute(): float
    {
        return $this->projectItems()->sum('total_price');
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'planning' => 'blue',
            'active' => 'green',
            'completed' => 'gray',
            'on_hold' => 'yellow',
            'cancelled' => 'red',
            default => 'gray',
        };
    }
}
