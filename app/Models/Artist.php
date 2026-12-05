<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Artist extends Model
{
    protected $fillable = ['name', 'bio', 'photo', 'nationality'];

    public function artworks(): HasMany
    {
        return $this->hasMany(Artwork::class);
    }

    // Dipakai di Blade: {{ $artist->photo_url }}
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }
}
