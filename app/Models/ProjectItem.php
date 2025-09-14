<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectItem extends Model
{
    protected $fillable = [
        'project_id',
        'price_book_item_id',
        'quantity',
        'unit_price',
        'total_price',
        'reference_price',
        'variance_percentage',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'reference_price' => 'decimal:2',
        'variance_percentage' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            // Calculate total price
            $model->total_price = $model->quantity * $model->unit_price;
            
            // Calculate variance percentage
            if ($model->reference_price > 0) {
                $model->variance_percentage = (($model->unit_price - $model->reference_price) / $model->reference_price) * 100;
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function priceBookItem(): BelongsTo
    {
        return $this->belongsTo(PriceBookItem::class);
    }

    public function getVarianceStatusAttribute(): string
    {
        if ($this->variance_percentage > 10) {
            return 'over_budget';
        } elseif ($this->variance_percentage < -10) {
            return 'under_budget';
        }
        return 'on_budget';
    }
}
