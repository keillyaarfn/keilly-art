<?php

namespace App\Support;

use Illuminate\Support\Str;

class Slug
{
    /**
     * Membuat slug unik, contoh: "Golden Horizon" -> golden-horizon
     * Jika sudah dipakai: golden-horizon-2, golden-horizon-3, dst.
     * $ignoreId dipakai saat update agar slug milik data itu sendiri tidak dianggap bentrok.
     */
    public static function unique(string $modelClass, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $i = 2;

        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
