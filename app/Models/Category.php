<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function priceBookItems(): HasMany
    {
        return $this->hasMany(PriceBookItem::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function getActivePriceBookItemsCountAttribute(): int
    {
        return $this->priceBookItems()->where('is_active', true)->count();
    }

    public function getActiveProjectsCountAttribute(): int
    {
        return $this->projects()->whereIn('status', ['planning', 'active'])->count();
    }
}
