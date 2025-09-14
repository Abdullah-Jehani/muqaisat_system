<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PriceBookItem extends Model
{
    protected $fillable = [
        'category_id',
        'code',
        'name',
        'description',
        'unit',
        'base_price',
        'labor_cost',
        'material_cost',
        'equipment_cost',
        'specifications',
        'regional_multipliers',
        'last_updated',
        'is_active',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'labor_cost' => 'decimal:2',
        'material_cost' => 'decimal:2',
        'equipment_cost' => 'decimal:2',
        'specifications' => 'array',
        'regional_multipliers' => 'array',
        'last_updated' => 'date',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function projectItems(): HasMany
    {
        return $this->hasMany(ProjectItem::class);
    }

    public function getRegionalPriceAttribute(): float
    {
        // This would calculate price based on regional multipliers
        // For MVP, we'll return base price
        return $this->base_price;
    }

    public function getUsageCountAttribute(): int
    {
        return $this->projectItems()->count();
    }
}
