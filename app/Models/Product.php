<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'pack_quantity',
        'sizes',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'sizes' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'integer',
        'stock' => 'integer',
        'pack_quantity' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function characteristicValues(): BelongsToMany
    {
        return $this->belongsToMany(
            CharacteristicValue::class,
            'product_characteristic_values'
        );
    }

    public function getCoverImageAttribute(): ?string
    {
        $image = $this->images->first();
        return $image ? $image->path : null;
    }

    public function getPriceFormattedAttribute(): string
    {
        return number_format($this->price / 100, 2) . ' UAH';
    }
}
