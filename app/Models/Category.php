<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function artworks(): HasMany
    {
        return $this->hasMany(Artwork::class);
    }

    // URL kategori memakai slug, bukan id
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
