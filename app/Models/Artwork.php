<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artwork extends Model
{
    public const TYPE_PHYSICAL = 'physical';
    public const TYPE_DIGITAL = 'digital';
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'artist_id', 'category_id', 'title', 'slug', 'description', 'image',
        'product_type', 'medium', 'year', 'price', 'stock', 'status',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'year'  => 'integer',
        ];
    }

    public function artist(): BelongsTo
    {
        return $this->belongsTo(Artist::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // URL detail karya memakai slug
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    // ----- Query scope: dipakai seperti Artwork::published()->search('x')->get() -----
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $keyword
            ? $query->where('title', 'like', '%' . $keyword . '%')
            : $query;
    }

    // ----- Helper aturan bisnis -----
    public function isPhysical(): bool
    {
        return $this->product_type === self::TYPE_PHYSICAL;
    }

    public function isDigital(): bool
    {
        return $this->product_type === self::TYPE_DIGITAL;
    }

    // Hanya karya published DAN stok > 0 yang boleh dibeli
    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_PUBLISHED && $this->stock > 0;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/placeholder.svg');
    }
}
