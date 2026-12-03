<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class)
            ->orderByRaw("
                CASE UPPER(TRIM(size))
                    WHEN 'XS' THEN 1
                    WHEN 'EXTRA SMALL' THEN 1
                    WHEN 'S' THEN 2
                    WHEN 'SMALL' THEN 2
                    WHEN 'M' THEN 3
                    WHEN 'MEDIUM' THEN 3
                    WHEN 'L' THEN 4
                    WHEN 'LARGE' THEN 4
                    WHEN 'XL' THEN 5
                    WHEN 'EXTRA LARGE' THEN 5
                    WHEN 'XXL' THEN 6
                    WHEN '2XL' THEN 6
                    WHEN 'DOUBLE EXTRA LARGE' THEN 6
                    WHEN 'XXXL' THEN 7
                    WHEN '3XL' THEN 7
                    WHEN 'TRIPLE EXTRA LARGE' THEN 7
                    WHEN 'FREE SIZE' THEN 8
                    WHEN 'ONE SIZE' THEN 8
                    ELSE 9
                END
            ")
            ->orderBy('id');
    }
}