<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'artwork_id', 'artwork_title', 'unit_price', 'quantity', 'line_total',
    ];

    protected function casts(): array
    {
        return ['unit_price' => 'decimal:2', 'line_total' => 'decimal:2'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Bisa null jika artwork sudah dihapus admin (data snapshot tetap ada)
    public function artwork(): BelongsTo
    {
        return $this->belongsTo(Artwork::class);
    }
}
